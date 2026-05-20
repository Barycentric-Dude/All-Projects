from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from datetime import datetime, date
from app.extensions import db
from app.models.leave import LeaveType, LeaveAllocation, Leave
from app.models.employee import Employee
from app.services.auth_service import audit_log
from app.utils import get_jwt_identity_dict

leave_bp = Blueprint('leaves', __name__)


@leave_bp.route('/types', methods=['GET'])
@jwt_required()
def get_leave_types():
    company_id = request.args.get('company_id', 1, type=int)
    all_types = request.args.get('all', type=bool)
    if all_types:
        leave_types = LeaveType.query.filter_by(company_id=company_id).order_by(LeaveType.name).all()
    else:
        leave_types = LeaveType.query.filter_by(company_id=company_id, is_active=True).order_by(LeaveType.name).all()
    return jsonify({'leave_types': [lt.to_dict() for lt in leave_types]}), 200


@leave_bp.route('/types', methods=['POST'])
@jwt_required()
def create_leave_type():
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body required'}), 400
    
    required = ['name', 'code', 'max_days_per_year']
    for field in required:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    existing = LeaveType.query.filter_by(code=data['code'].upper()).first()
    if existing:
        return jsonify({'error': 'Leave type with this code already exists'}), 400
    
    lt = LeaveType(
        company_id=data.get('company_id', 1),
        name=data['name'],
        code=data['code'].upper(),
        description=data.get('description', ''),
        max_days_per_year=int(data['max_days_per_year']),
        carry_forward_allowed=bool(data.get('carry_forward_allowed', False)),
        max_carry_forward_days=int(data.get('max_carry_forward_days', 0)),
        is_paid=bool(data.get('is_paid', True)),
        requires_approval=bool(data.get('requires_approval', True))
    )
    db.session.add(lt)
    db.session.commit()
    
    audit_log('create_leave_type', 'leave_type', lt.id, new_values=data)
    return jsonify({'message': 'Leave type created', 'leave_type': lt.to_dict()}), 201


@leave_bp.route('/types/<int:type_id>', methods=['PUT'])
@jwt_required()
def update_leave_type(type_id):
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    lt = LeaveType.query.get(type_id)
    if not lt:
        return jsonify({'error': 'Leave type not found'}), 404
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body required'}), 400
    
    if 'name' in data:
        lt.name = data['name']
    if 'description' in data:
        lt.description = data['description']
    if 'max_days_per_year' in data:
        lt.max_days_per_year = int(data['max_days_per_year'])
    if 'carry_forward_allowed' in data:
        lt.carry_forward_allowed = bool(data['carry_forward_allowed'])
    if 'max_carry_forward_days' in data:
        lt.max_carry_forward_days = int(data['max_carry_forward_days'])
    if 'is_paid' in data:
        lt.is_paid = bool(data['is_paid'])
    if 'requires_approval' in data:
        lt.requires_approval = bool(data['requires_approval'])
    
    db.session.commit()
    audit_log('update_leave_type', 'leave_type', lt.id, new_values=data)
    return jsonify({'message': 'Leave type updated', 'leave_type': lt.to_dict()}), 200


@leave_bp.route('/types/<int:type_id>', methods=['DELETE'])
@jwt_required()
def deactivate_leave_type(type_id):
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    lt = LeaveType.query.get(type_id)
    if not lt:
        return jsonify({'error': 'Leave type not found'}), 404
    
    lt.is_active = False
    db.session.commit()
    audit_log('deactivate_leave_type', 'leave_type', lt.id)
    return jsonify({'message': 'Leave type deactivated'}), 200


@leave_bp.route('/balance', methods=['GET'])
@jwt_required()
def get_leave_balance():
    identity = get_jwt_identity_dict()
    employee_id = request.args.get('employee_id', type=int)
    year = request.args.get('year', datetime.now().year, type=int)
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
    
    if not employee_id:
        return jsonify({'error': 'employee_id is required'}), 400
    
    allocations = LeaveAllocation.query.filter_by(
        employee_id=employee_id,
        year=year
    ).all()
    
    balances = []
    for alloc in allocations:
        balances.append(alloc.to_dict())
    
    return jsonify({'balances': balances}), 200


@leave_bp.route('', methods=['GET'])
@jwt_required()
def get_leaves():
    identity = get_jwt_identity_dict()
    
    page = request.args.get('page', 1, type=int)
    per_page = request.args.get('per_page', 20, type=int)
    employee_id = request.args.get('employee_id', type=int)
    status = request.args.get('status')
    leave_type_id = request.args.get('leave_type_id', type=int)
    
    query = Leave.query
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
    
    if employee_id:
        query = query.filter(Leave.employee_id == employee_id)
    if status:
        query = query.filter(Leave.status == status)
    if leave_type_id:
        query = query.filter(Leave.leave_type_id == leave_type_id)
    
    query = query.order_by(Leave.applied_at.desc())
    pagination = query.paginate(page=page, per_page=per_page, error_out=False)
    
    return jsonify({
        'leaves': [l.to_dict() for l in pagination.items],
        'total': pagination.total,
        'page': page,
        'per_page': per_page
    }), 200


@leave_bp.route('/apply', methods=['POST'])
@jwt_required()
def apply_leave():
    identity = get_jwt_identity_dict()
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    required = ['employee_id', 'leave_type_id', 'start_date', 'end_date', 'reason']
    for field in required:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    start_date = datetime.strptime(data['start_date'], '%Y-%m-%d').date()
    end_date = datetime.strptime(data['end_date'], '%Y-%m-%d').date()
    
    if start_date > end_date:
        return jsonify({'error': 'Start date cannot be after end date'}), 400
    
    total_days = (end_date - start_date).days + 1
    
    leave_type = LeaveType.query.get(data['leave_type_id'])
    if not leave_type:
        return jsonify({'error': 'Leave type not found'}), 400
    
    allocation = LeaveAllocation.query.filter_by(
        employee_id=data['employee_id'],
        leave_type_id=data['leave_type_id'],
        year=start_date.year
    ).first()
    
    if allocation:
        if float(allocation.balance_days or 0) < total_days:
            return jsonify({
                'error': f'Insufficient leave balance. Available: {allocation.balance_days}'
            }), 400
    else:
        return jsonify({'error': 'No leave allocation found for this year'}), 400
    
    leave = Leave(
        employee_id=data['employee_id'],
        leave_type_id=data['leave_type_id'],
        start_date=start_date,
        end_date=end_date,
        total_days=total_days,
        reason=data['reason'],
        status='pending' if leave_type.requires_approval else 'approved',
        applied_by=identity['user_id'],
        applied_at=datetime.utcnow()
    )
    
    if leave.status == 'approved':
        allocation.used_days = (allocation.used_days or 0) + total_days
        leave.approved_by = identity['user_id']
        leave.approved_at = datetime.utcnow()
    
    db.session.add(leave)
    db.session.commit()
    
    audit_log('LEAVE_APPLY', 'leave', leave.id, new_values=leave.to_dict())
    
    return jsonify({
        'message': 'Leave application submitted successfully',
        'leave': leave.to_dict()
    }), 201


@leave_bp.route('/<int:leave_id>/approve', methods=['POST'])
@jwt_required()
def approve_leave(leave_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json() or {}
    
    leave = Leave.query.get(leave_id)
    if not leave:
        return jsonify({'error': 'Leave not found'}), 404
    
    if leave.status != 'pending':
        return jsonify({'error': f'Leave is already {leave.status}'}), 400
    
    leave.status = 'approved'
    leave.approved_by = identity['user_id']
    leave.approved_at = datetime.utcnow()
    
    allocation = LeaveAllocation.query.filter_by(
        employee_id=leave.employee_id,
        leave_type_id=leave.leave_type_id,
        year=leave.start_date.year
    ).first()
    
    if allocation:
        allocation.used_days = (allocation.used_days or 0) + float(leave.total_days)
    
    db.session.commit()
    
    audit_log('LEAVE_APPROVE', 'leave', leave_id)
    
    return jsonify({
        'message': 'Leave approved successfully',
        'leave': leave.to_dict()
    }), 200


@leave_bp.route('/<int:leave_id>/reject', methods=['POST'])
@jwt_required()
def reject_leave(leave_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json()
    
    leave = Leave.query.get(leave_id)
    if not leave:
        return jsonify({'error': 'Leave not found'}), 404
    
    if leave.status != 'pending':
        return jsonify({'error': f'Leave is already {leave.status}'}), 400
    
    leave.status = 'rejected'
    leave.approved_by = identity['user_id']
    leave.approved_at = datetime.utcnow()
    leave.rejection_reason = data.get('reason', 'No reason provided')
    
    db.session.commit()
    
    audit_log('LEAVE_REJECT', 'leave', leave_id)
    
    return jsonify({
        'message': 'Leave rejected',
        'leave': leave.to_dict()
    }), 200


@leave_bp.route('/allocations', methods=['POST'])
@jwt_required()
def allocate_leaves():
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json()
    
    if not data or not data.get('employee_ids') or not data.get('leave_type_id') or not data.get('year'):
        return jsonify({'error': 'employee_ids, leave_type_id, and year are required'}), 400
    
    leave_type = LeaveType.query.get(data['leave_type_id'])
    if not leave_type:
        return jsonify({'error': 'Leave type not found'}), 404
    
    allocated = []
    for emp_id in data['employee_ids']:
        existing = LeaveAllocation.query.filter_by(
            employee_id=emp_id,
            leave_type_id=data['leave_type_id'],
            year=data['year']
        ).first()
        
        if existing:
            existing.allocated_days = data.get('days', leave_type.max_days_per_year)
            allocated.append(emp_id)
        else:
            allocation = LeaveAllocation(
                employee_id=emp_id,
                leave_type_id=data['leave_type_id'],
                year=data['year'],
                allocated_days=data.get('days', leave_type.max_days_per_year),
                used_days=0
            )
            db.session.add(allocation)
            allocated.append(emp_id)
    
    db.session.commit()
    
    return jsonify({
        'message': f'Leave allocated to {len(allocated)} employees',
        'allocated_count': len(allocated)
    }), 200
