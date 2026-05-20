from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from datetime import datetime, date
from sqlalchemy import func
from app.extensions import db
from app.models.employee import Employee
from app.models.payroll import PayrollRun, PayrollRecord
from app.models.attendance import Attendance
from app.models.leave import Leave
from app.models.reimbursement import Reimbursement
from app.utils import get_jwt_identity_dict

dashboard_bp = Blueprint('dashboard', __name__)


@dashboard_bp.route('/stats', methods=['GET'])
@jwt_required()
def get_dashboard_stats():
    identity = get_jwt_identity_dict()
    company_id = request.args.get('company_id', 1, type=int)
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
        today = date.today()
        today_attendance = Attendance.query.filter(
            Attendance.employee_id == employee_id,
            Attendance.attendance_date == today
        ).count()
        pending_leaves = Leave.query.filter_by(employee_id=employee_id, status='pending').count()
        pending_reimbursements = Reimbursement.query.filter_by(employee_id=employee_id, status='pending').count()
        return jsonify({
            'total_employees': 0,
            'monthly_payroll': None,
            'today_attendance': today_attendance,
            'pending_leaves': pending_leaves,
            'pending_reimbursements': pending_reimbursements,
            'department_stats': []
        }), 200
    
    total_employees = Employee.query.filter_by(company_id=company_id, status='active').count()
    
    current_month = datetime.now().month
    current_year = datetime.now().year
    
    payroll_run = PayrollRun.query.filter_by(
        company_id=company_id,
        month=current_month,
        year=current_year
    ).first()
    
    monthly_payroll = None
    if payroll_run:
        monthly_payroll = {
            'status': payroll_run.status,
            'total_net': float(payroll_run.total_net_pay or 0),
            'total_earnings': float(payroll_run.total_earnings or 0),
            'total_deductions': float(payroll_run.total_deductions or 0),
            'employees_processed': payroll_run.total_employees
        }
    
    today = date.today()
    today_attendance = Attendance.query.filter(
        Attendance.attendance_date == today
    ).join(Employee).filter(Employee.company_id == company_id).count()
    
    pending_leaves = Leave.query.join(Employee).filter(
        Employee.company_id == company_id,
        Leave.status == 'pending'
    ).count()
    
    pending_reimbursements = Reimbursement.query.join(Employee).filter(
        Employee.company_id == company_id,
        Reimbursement.status == 'pending'
    ).count()
    
    department_stats = db.session.query(
        Employee.department_id,
        func.count(Employee.id).label('count')
    ).filter_by(company_id=company_id, status='active').group_by(Employee.department_id).all()
    
    return jsonify({
        'total_employees': total_employees,
        'monthly_payroll': monthly_payroll,
        'today_attendance': today_attendance,
        'pending_leaves': pending_leaves,
        'pending_reimbursements': pending_reimbursements,
        'department_stats': [{'dept_id': d[0], 'count': d[1]} for d in department_stats]
    }), 200


@dashboard_bp.route('/recent-activity', methods=['GET'])
@jwt_required()
def recent_activity():
    identity = get_jwt_identity_dict()
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
        
        recent_leaves = Leave.query.filter_by(employee_id=employee_id).order_by(
            Leave.applied_at.desc()
        ).limit(5).all()
        
        recent_reimbursements = Reimbursement.query.filter_by(employee_id=employee_id).order_by(
            Reimbursement.applied_at.desc()
        ).limit(5).all()
        
        return jsonify({
            'recent_leaves': [l.to_dict() for l in recent_leaves],
            'recent_reimbursements': [r.to_dict() for r in recent_reimbursements]
        }), 200
    
    company_id = request.args.get('company_id', 1, type=int)
    
    recent_employees = Employee.query.filter_by(company_id=company_id).order_by(
        Employee.created_at.desc()
    ).limit(5).all()
    
    recent_leaves = Leave.query.join(Employee).filter(
        Employee.company_id == company_id
    ).order_by(Leave.applied_at.desc()).limit(5).all()
    
    recent_reimbursements = Reimbursement.query.join(Employee).filter(
        Employee.company_id == company_id
    ).order_by(Reimbursement.applied_at.desc()).limit(5).all()
    
    return jsonify({
        'recent_employees': [e.to_dict() for e in recent_employees],
        'recent_leaves': [l.to_dict() for l in recent_leaves],
        'recent_reimbursements': [r.to_dict() for r in recent_reimbursements]
    }), 200


@dashboard_bp.route('/charts/payroll-trend', methods=['GET'])
@jwt_required()
def payroll_trend():
    identity = get_jwt_identity_dict()
    company_id = request.args.get('company_id', 1, type=int)
    
    runs = PayrollRun.query.filter_by(
        company_id=company_id,
        status='completed'
    ).order_by(PayrollRun.year, PayrollRun.month).limit(12).all()
    
    trend = []
    for run in runs:
        trend.append({
            'month': run.month,
            'year': run.year,
            'label': f"{run.month}/{run.year}",
            'total_net': float(run.total_net_pay or 0),
            'total_earnings': float(run.total_earnings or 0),
            'total_deductions': float(run.total_deductions or 0)
        })
    
    return jsonify({'trend': trend}), 200
