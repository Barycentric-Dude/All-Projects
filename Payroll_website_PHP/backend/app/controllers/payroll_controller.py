from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from datetime import datetime, date
from app.extensions import db
from app.models.payroll import PayrollRun, PayrollRecord, PayrollComponentValue
from app.models.employee import Employee
from app.models.attendance import Attendance
from app.models.salary_component import SalaryComponent
from app.services.formula_engine import formula_engine
from app.services.payslip_service import PayslipService
from app.utils import get_jwt_identity_dict
from app.services.auth_service import audit_log

payroll_bp = Blueprint('payroll', __name__)
payslip_service = PayslipService()


@payroll_bp.route('/runs', methods=['GET'])
@jwt_required()
def get_payroll_runs():
    company_id = request.args.get('company_id', 1, type=int)
    year = request.args.get('year', type=int)
    status = request.args.get('status')
    
    query = PayrollRun.query.filter_by(company_id=company_id)
    
    if year:
        query = query.filter_by(year=year)
    if status:
        query = query.filter_by(status=status)
    
    runs = query.order_by(PayrollRun.year.desc(), PayrollRun.month.desc()).all()
    
    return jsonify({
        'payroll_runs': [r.to_dict() for r in runs]
    }), 200


@payroll_bp.route('/runs', methods=['POST'])
@jwt_required()
def create_payroll_run():
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json()
    
    if not data or not data.get('month') or not data.get('year'):
        return jsonify({'error': 'Month and year are required'}), 400
    
    company_id = data.get('company_id', 1)
    
    existing = PayrollRun.query.filter_by(
        company_id=company_id,
        month=data['month'],
        year=data['year']
    ).first()
    
    if existing:
        return jsonify({'error': 'Payroll run already exists for this month'}), 400
    
    payroll_run = PayrollRun(
        company_id=company_id,
        month=data['month'],
        year=data['year'],
        status='draft'
    )
    
    db.session.add(payroll_run)
    db.session.commit()
    
    return jsonify({
        'message': 'Payroll run created',
        'payroll_run': payroll_run.to_dict()
    }), 201


@payroll_bp.route('/run/<int:run_id>/process', methods=['POST'])
@jwt_required()
def process_payroll(run_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    payroll_run = PayrollRun.query.get(run_id)
    if not payroll_run:
        return jsonify({'error': 'Payroll run not found'}), 404
    
    if payroll_run.status in ['completed', 'locked']:
        return jsonify({'error': f'Payroll run is already {payroll_run.status}'}), 400
    
    payroll_run.status = 'processing'
    db.session.commit()
    
    employees = Employee.query.filter_by(
        company_id=payroll_run.company_id,
        status='active'
    ).all()
    
    state = 'Maharashtra'
    if employees:
        loc = employees[0].location
        if loc:
            state = loc.state or state
    
    total_earnings = 0
    total_deductions = 0
    total_net = 0
    processed_count = 0
    errors = []
    
    for emp in employees:
        try:
            attendance_records = Attendance.query.filter(
                Attendance.employee_id == emp.id,
                Attendance.attendance_date >= date(payroll_run.year, payroll_run.month, 1),
                Attendance.attendance_date < (date(payroll_run.year, payroll_run.month + 1, 1) if payroll_run.month < 12 else date(payroll_run.year + 1, 1, 1))
            ).all()
            
            days_present = sum(1 for a in attendance_records if a.status in ['present', 'late'])
            days_absent = sum(1 for a in attendance_records if a.status == 'absent')
            days_leave = sum(1 for a in attendance_records if a.status == 'on_leave')
            days_worked = days_present + days_leave
            
            existing_record = PayrollRecord.query.filter_by(
                payroll_run_id=run_id,
                employee_id=emp.id
            ).first()
            
            if existing_record:
                PayrollComponentValue.query.filter_by(payroll_record_id=existing_record.id).delete()
                db.session.delete(existing_record)
                db.session.flush()
            
            result = formula_engine.calculate_payroll(
                company_id=payroll_run.company_id,
                employee_id=emp.id,
                ctc=float(emp.ctc or 0),
                month=payroll_run.month,
                year=payroll_run.year,
                state=state
            )
            
            record = PayrollRecord(
                payroll_run_id=run_id,
                employee_id=emp.id,
                gross_salary=result['gross_salary'],
                total_earnings=result['total_earnings'],
                total_deductions=result['total_deductions'],
                net_salary=result['net_salary'],
                days_worked=days_worked,
                days_present=days_present,
                days_absent=days_absent,
                days_leave=days_leave,
                status='processed'
            )
            
            db.session.add(record)
            db.session.flush()
            
            for comp_code, value in result['earnings'].items():
                comp = SalaryComponent.query.filter_by(
                    company_id=payroll_run.company_id,
                    code=comp_code
                ).first()
                
                if comp:
                    component_value = PayrollComponentValue(
                        payroll_record_id=record.id,
                        component_id=comp.id,
                        value=value,
                        formula_used=result['formulas_used'].get(comp_code)
                    )
                    db.session.add(component_value)
            
            for comp_code, value in result['deductions'].items():
                comp = SalaryComponent.query.filter_by(
                    company_id=payroll_run.company_id,
                    code=comp_code
                ).first()
                
                if comp:
                    component_value = PayrollComponentValue(
                        payroll_record_id=record.id,
                        component_id=comp.id,
                        value=value,
                        formula_used=result['formulas_used'].get(comp_code)
                    )
                    db.session.add(component_value)
            
            total_earnings += result['total_earnings']
            total_deductions += result['total_deductions']
            total_net += result['net_salary']
            processed_count += 1
            
        except Exception as e:
            errors.append({
                'employee_id': emp.id,
                'employee_code': emp.employee_code,
                'error': str(e)
            })
    
    payroll_run.status = 'completed'
    payroll_run.total_employees = processed_count
    payroll_run.total_earnings = total_earnings
    payroll_run.total_deductions = total_deductions
    payroll_run.total_net_pay = total_net
    payroll_run.processed_by = identity['user_id']
    payroll_run.processed_at = datetime.utcnow()
    
    db.session.commit()
    
    audit_log('PAYROLL_PROCESS', 'payroll_run', run_id)
    
    return jsonify({
        'message': f'Payroll processed for {processed_count} employees',
        'payroll_run': payroll_run.to_dict(),
        'errors': errors
    }), 200


@payroll_bp.route('/run/<int:run_id>/records', methods=['GET'])
@jwt_required()
def get_payroll_records(run_id):
    page = request.args.get('page', 1, type=int)
    per_page = request.args.get('per_page', 50, type=int)
    
    query = PayrollRecord.query.filter_by(payroll_run_id=run_id)
    pagination = query.paginate(page=page, per_page=per_page, error_out=False)
    
    return jsonify({
        'records': [r.to_dict() for r in pagination.items],
        'total': pagination.total,
        'page': page,
        'per_page': per_page
    }), 200


@payroll_bp.route('/records/<int:record_id>', methods=['GET'])
@jwt_required()
def get_payroll_record(record_id):
    record = PayrollRecord.query.get(record_id)
    if not record:
        return jsonify({'error': 'Record not found'}), 404
    
    return jsonify({'record': record.to_dict()}), 200


@payroll_bp.route('/run/<int:run_id>/lock', methods=['POST'])
@jwt_required()
def lock_payroll(run_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] != 'admin':
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    payroll_run = PayrollRun.query.get(run_id)
    if not payroll_run:
        return jsonify({'error': 'Payroll run not found'}), 404
    
    if payroll_run.status != 'completed':
        return jsonify({'error': 'Payroll must be completed before locking'}), 400
    
    payroll_run.status = 'locked'
    payroll_run.locked_by = identity['user_id']
    payroll_run.locked_at = datetime.utcnow()
    
    db.session.commit()
    
    audit_log('PAYROLL_LOCK', 'payroll_run', run_id)
    
    return jsonify({'message': 'Payroll run locked', 'payroll_run': payroll_run.to_dict()}), 200


@payroll_bp.route('/run/<int:run_id>', methods=['DELETE'])
@jwt_required()
def delete_payroll_run(run_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    payroll_run = PayrollRun.query.get(run_id)
    if not payroll_run:
        return jsonify({'error': 'Payroll run not found'}), 404
    
    if payroll_run.status != 'draft':
        return jsonify({'error': 'Only draft payroll runs can be deleted'}), 400
    
    PayrollRecord.query.filter_by(payroll_run_id=run_id).delete()
    db.session.delete(payroll_run)
    db.session.commit()
    
    audit_log('PAYROLL_DELETE', 'payroll_run', run_id)
    
    return jsonify({'message': 'Payroll run deleted successfully'}), 200


@payroll_bp.route('/run/<int:run_id>/generate-payslips', methods=['POST'])
@jwt_required()
def generate_payslips(run_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    payroll_run = PayrollRun.query.get(run_id)
    if not payroll_run:
        return jsonify({'error': 'Payroll run not found'}), 404
    
    records = PayrollRecord.query.filter_by(payroll_run_id=run_id).all()
    
    generated = []
    errors = []
    
    for record in records:
        try:
            result = payslip_service.generate_payslip(record.id)
            generated.append(result)
        except Exception as e:
            errors.append({
                'record_id': record.id,
                'employee_id': record.employee_id,
                'error': str(e)
            })
    
    return jsonify({
        'message': f'Generated {len(generated)} payslips',
        'generated': generated,
        'errors': errors
    }), 200


@payroll_bp.route('/payslip', methods=['POST'])
@jwt_required()
def generate_single_payslip():
    data = request.get_json()
    
    if not data or not data.get('employee_id') or not data.get('month') or not data.get('year'):
        return jsonify({'error': 'employee_id, month, and year are required'}), 400
    
    payroll_run = PayrollRun.query.filter_by(
        company_id=data.get('company_id', 1),
        month=data['month'],
        year=data['year']
    ).first()
    
    if not payroll_run:
        return jsonify({'error': 'Payroll run not found for the specified month'}), 404
    
    record = PayrollRecord.query.filter_by(
        payroll_run_id=payroll_run.id,
        employee_id=data['employee_id']
    ).first()
    
    if not record:
        return jsonify({'error': 'Payroll record not found'}), 404
    
    result = payslip_service.generate_payslip(record.id)
    
    return jsonify({'payslip': result}), 200
