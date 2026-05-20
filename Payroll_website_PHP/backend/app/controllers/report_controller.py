from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required, get_jwt_identity
from datetime import datetime, date
from sqlalchemy import func
from app.extensions import db
from app.models.employee import Employee
from app.models.payroll import PayrollRun, PayrollRecord, PayrollComponentValue
from app.models.attendance import Attendance
from app.models.leave import Leave
from app.models.tax import TaxDeclaration
from app.models.salary_component import SalaryComponent

report_bp = Blueprint('reports', __name__)


@report_bp.route('/payroll-summary', methods=['GET'])
@jwt_required()
def payroll_summary():
    company_id = request.args.get('company_id', 1, type=int)
    month = request.args.get('month', type=int)
    year = request.args.get('year', type=int)
    
    query = PayrollRun.query.filter_by(company_id=company_id)
    if month:
        query = query.filter_by(month=month)
    if year:
        query = query.filter_by(year=year)
    
    runs = query.order_by(PayrollRun.year.desc(), PayrollRun.month.desc()).all()
    
    return jsonify({
        'summary': [r.to_dict() for r in runs]
    }), 200


@report_bp.route('/department-cost', methods=['GET'])
@jwt_required()
def department_cost():
    company_id = request.args.get('company_id', 1, type=int)
    month = request.args.get('month', type=int)
    year = request.args.get('year', type=int)
    
    if not month or not year:
        month = datetime.now().month
        year = datetime.now().year
    
    payroll_run = PayrollRun.query.filter_by(
        company_id=company_id,
        month=month,
        year=year
    ).first()
    
    if not payroll_run:
        return jsonify({'error': 'No payroll data for the specified period'}), 404
    
    records = PayrollRecord.query.filter_by(payroll_run_id=payroll_run.id).all()
    
    dept_costs = {}
    for record in records:
        emp = Employee.query.get(record.employee_id)
        if emp:
            dept_name = emp.department.name if emp.department else 'Unassigned'
            if dept_name not in dept_costs:
                dept_costs[dept_name] = {
                    'department': dept_name,
                    'employee_count': 0,
                    'total_earnings': 0,
                    'total_deductions': 0,
                    'total_net': 0
                }
            dept_costs[dept_name]['employee_count'] += 1
            dept_costs[dept_name]['total_earnings'] += float(record.total_earnings or 0)
            dept_costs[dept_name]['total_deductions'] += float(record.total_deductions or 0)
            dept_costs[dept_name]['total_net'] += float(record.net_salary or 0)
    
    return jsonify({
        'month': month,
        'year': year,
        'departments': list(dept_costs.values())
    }), 200


@report_bp.route('/tax-summary', methods=['GET'])
@jwt_required()
def tax_summary():
    company_id = request.args.get('company_id', 1, type=int)
    financial_year = request.args.get('financial_year', type=int)
    
    if not financial_year:
        financial_year = datetime.now().year
    
    declarations = TaxDeclaration.query.join(Employee).filter(
        Employee.company_id == company_id,
        TaxDeclaration.financial_year == financial_year
    ).all()
    
    summary = {
        'total_employees': len(declarations),
        'old_regime': sum(1 for d in declarations if d.regime == 'old'),
        'new_regime': sum(1 for d in declarations if d.regime == 'new'),
        'total_80c': sum(float(d.section_80c or 0) for d in declarations),
        'total_80d': sum(float(d.section_80d or 0) for d in declarations),
        'total_hra': sum(float(d.hra_actual or 0) for d in declarations),
    }
    
    return jsonify({'tax_summary': summary}), 200


@report_bp.route('/attendance-summary', methods=['GET'])
@jwt_required()
def attendance_summary_report():
    company_id = request.args.get('company_id', 1, type=int)
    month = request.args.get('month', type=int)
    year = request.args.get('year', type=int)
    
    if not month or not year:
        month = datetime.now().month
        year = datetime.now().year
    
    start_date = date(year, month, 1)
    end_date = date(year, month + 1, 1) if month < 12 else date(year + 1, 1, 1)
    
    employees = Employee.query.filter_by(company_id=company_id, status='active').all()
    
    summary = []
    for emp in employees:
        records = Attendance.query.filter(
            Attendance.employee_id == emp.id,
            Attendance.attendance_date >= start_date,
            Attendance.attendance_date < end_date
        ).all()
        
        stats = {
            'employee_code': emp.employee_code,
            'employee_name': f"{emp.first_name} {emp.last_name or ''}",
            'department': emp.department.name if emp.department else 'N/A',
            'present': 0, 'absent': 0, 'late': 0, 'on_leave': 0,
            'total_working_hours': 0
        }
        
        for r in records:
            stats[r.status] = stats.get(r.status, 0) + 1
            stats['total_working_hours'] += float(r.working_hours or 0)
        
        stats['total_days'] = len(records)
        summary.append(stats)
    
    return jsonify({
        'month': month,
        'year': year,
        'summary': summary
    }), 200


@report_bp.route('/salary-register', methods=['GET'])
@jwt_required()
def salary_register():
    company_id = request.args.get('company_id', 1, type=int)
    year = request.args.get('year', type=int)
    
    if not year:
        year = datetime.now().year
    
    payroll_runs = PayrollRun.query.filter_by(
        company_id=company_id,
        year=year
    ).all()
    
    register = []
    for run in payroll_runs:
        records = PayrollRecord.query.filter_by(payroll_run_id=run.id).all()
        
        for record in records:
            emp = Employee.query.get(record.employee_id)
            if emp:
                register.append({
                    'employee_code': emp.employee_code,
                    'employee_name': f"{emp.first_name} {emp.last_name or ''}",
                    'department': emp.department.name if emp.department else 'N/A',
                    'month': run.month,
                    'year': run.year,
                    'gross_salary': float(record.gross_salary or 0),
                    'total_earnings': float(record.total_earnings or 0),
                    'total_deductions': float(record.total_deductions or 0),
                    'net_salary': float(record.net_salary or 0)
                })
    
    return jsonify({
        'year': year,
        'register': register,
        'total_records': len(register)
    }), 200


@report_bp.route('/salary-register-detailed', methods=['GET'])
@jwt_required()
def salary_register_detailed():
    company_id = request.args.get('company_id', 1, type=int)
    month = request.args.get('month', type=int)
    year = request.args.get('year', type=int)
    
    if not month or not year:
        now = datetime.now()
        month = now.month
        year = now.year
    
    payroll_run = PayrollRun.query.filter_by(
        company_id=company_id,
        month=month,
        year=year
    ).first()
    
    if not payroll_run:
        return jsonify({'error': 'No payroll data for this period', 'register': []}), 404
    
    records = PayrollRecord.query.filter_by(payroll_run_id=payroll_run.id).all()
    
    components = SalaryComponent.query.filter_by(company_id=company_id, is_active=True).order_by(SalaryComponent.sequence_order).all()
    earning_components = [c for c in components if c.type == 'earning']
    deduction_components = [c for c in components if c.type == 'deduction']
    
    register = []
    for idx, record in enumerate(records, 1):
        emp = Employee.query.get(record.employee_id)
        if not emp:
            continue
        
        component_values = PayrollComponentValue.query.filter_by(payroll_record_id=record.id).all()
        cv_map = {cv.component_id: float(cv.value or 0) for cv in component_values}
        
        earnings = {}
        for c in earning_components:
            earnings[c.code] = cv_map.get(c.id, 0)
        
        deductions = {}
        for c in deduction_components:
            deductions[c.code] = cv_map.get(c.id, 0)
        
        register.append({
            'sr_no': idx,
            'employee_code': emp.employee_code,
            'employee_name': f"{emp.first_name} {emp.last_name or ''}",
            'department': emp.department.name if emp.department else 'N/A',
            'designation': emp.designation.name if emp.designation else '',
            'uan': emp.uan or '',
            'bank_name': emp.bank_name or '',
            'bank_account': emp.account_number or '',
            'pan': emp.pan or '',
            'ctc': float(record.gross_salary or 0),
            'earnings': earnings,
            'total_earnings': float(record.total_earnings or 0),
            'deductions': deductions,
            'total_deductions': float(record.total_deductions or 0),
            'net_salary': float(record.net_salary or 0)
        })
    
    return jsonify({
        'month': month,
        'year': year,
        'earning_components': [{'code': c.code, 'name': c.name} for c in earning_components],
        'deduction_components': [{'code': c.code, 'name': c.name} for c in deduction_components],
        'register': register,
        'total_records': len(register)
    }), 200


@report_bp.route('/component-breakdown', methods=['GET'])
@jwt_required()
def component_breakdown():
    run_id = request.args.get('run_id', type=int)
    
    if not run_id:
        return jsonify({'error': 'run_id is required'}), 400
    
    records = PayrollRecord.query.filter_by(payroll_run_id=run_id).all()
    
    component_totals = {}
    
    for record in records:
        values = PayrollComponentValue.query.filter_by(payroll_record_id=record.id).all()
        
        for cv in values:
            if cv.component:
                code = cv.component.code
                if code not in component_totals:
                    component_totals[code] = {
                        'code': code,
                        'name': cv.component.name,
                        'type': cv.component.type,
                        'total': 0,
                        'count': 0,
                        'average': 0
                    }
                component_totals[code]['total'] += float(cv.value or 0)
                component_totals[code]['count'] += 1
    
    for comp in component_totals.values():
        if comp['count'] > 0:
            comp['average'] = round(comp['total'] / comp['count'], 2)
    
    return jsonify({
        'components': list(component_totals.values())
    }), 200


@report_bp.route('/leave-summary', methods=['GET'])
@jwt_required()
def leave_summary_report():
    company_id = request.args.get('company_id', 1, type=int)
    year = request.args.get('year', type=int)
    
    if not year:
        year = datetime.now().year
    
    start_date = date(year, 1, 1)
    end_date = date(year, 12, 31)
    
    leaves = Leave.query.join(Employee).filter(
        Employee.company_id == company_id,
        Leave.start_date >= start_date,
        Leave.start_date <= end_date
    ).all()
    
    summary = {}
    for leave in leaves:
        type_name = leave.leave_type.name if leave.leave_type else 'Unknown'
        if type_name not in summary:
            summary[type_name] = {
                'leave_type': type_name,
                'applied': 0,
                'approved': 0,
                'rejected': 0,
                'total_days': 0
            }
        summary[type_name]['applied'] += 1
        if leave.status == 'approved':
            summary[type_name]['approved'] += 1
            summary[type_name]['total_days'] += float(leave.total_days or 0)
        elif leave.status == 'rejected':
            summary[type_name]['rejected'] += 1
    
    return jsonify({
        'year': year,
        'summary': list(summary.values())
    }), 200
