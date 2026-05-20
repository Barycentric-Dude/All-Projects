from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from datetime import datetime
from app.extensions import db
from app.models.reimbursement import ReimbursementType, Reimbursement
from app.services.auth_service import audit_log
from app.utils import get_jwt_identity_dict

reimbursement_bp = Blueprint('reimbursements', __name__)


@reimbursement_bp.route('/types', methods=['GET'])
@jwt_required()
def get_reimbursement_types():
    company_id = request.args.get('company_id', 1, type=int)
    types = ReimbursementType.query.filter_by(company_id=company_id, is_active=True).all()
    return jsonify({'types': [t.to_dict() for t in types]}), 200


@reimbursement_bp.route('', methods=['GET'])
@jwt_required()
def get_reimbursements():
    identity = get_jwt_identity_dict()
    
    page = request.args.get('page', 1, type=int)
    per_page = request.args.get('per_page', 20, type=int)
    employee_id = request.args.get('employee_id', type=int)
    status = request.args.get('status')
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
    
    query = Reimbursement.query
    
    if employee_id:
        query = query.filter(Reimbursement.employee_id == employee_id)
    if status:
        query = query.filter(Reimbursement.status == status)
    
    query = query.order_by(Reimbursement.applied_at.desc())
    pagination = query.paginate(page=page, per_page=per_page, error_out=False)
    
    return jsonify({
        'reimbursements': [r.to_dict() for r in pagination.items],
        'total': pagination.total,
        'page': page,
        'per_page': per_page
    }), 200


@reimbursement_bp.route('/claim', methods=['POST'])
@jwt_required()
def submit_claim():
    identity = get_jwt_identity_dict()
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    required = ['employee_id', 'reimbursement_type_id', 'amount', 'expense_date', 'description']
    for field in required:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    reimb_type = ReimbursementType.query.get(data['reimbursement_type_id'])
    if not reimb_type:
        return jsonify({'error': 'Reimbursement type not found'}), 404
    
    if reimb_type.max_amount and float(data['amount']) > float(reimb_type.max_amount):
        return jsonify({'error': f'Amount exceeds maximum limit of {reimb_type.max_amount}'}), 400
    
    expense_date = datetime.strptime(data['expense_date'], '%Y-%m-%d').date()
    
    reimbursement = Reimbursement(
        employee_id=data['employee_id'],
        reimbursement_type_id=data['reimbursement_type_id'],
        amount=data['amount'],
        expense_date=expense_date,
        description=data['description'],
        bill_file=data.get('bill_file'),
        status='pending',
        applied_by=identity['user_id'],
        applied_at=datetime.utcnow()
    )
    
    db.session.add(reimbursement)
    db.session.commit()
    
    audit_log('REIMBURSEMENT_CLAIM', 'reimbursement', reimbursement.id, new_values=reimbursement.to_dict())
    
    return jsonify({
        'message': 'Claim submitted successfully',
        'reimbursement': reimbursement.to_dict()
    }), 201


@reimbursement_bp.route('/<int:reimb_id>/approve', methods=['POST'])
@jwt_required()
def approve_reimbursement(reimb_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    reimbursement = Reimbursement.query.get(reimb_id)
    if not reimbursement:
        return jsonify({'error': 'Reimbursement not found'}), 404
    
    if reimbursement.status != 'pending':
        return jsonify({'error': f'Reimbursement is already {reimbursement.status}'}), 400
    
    reimbursement.status = 'approved'
    reimbursement.approved_by = identity['user_id']
    reimbursement.approved_at = datetime.utcnow()
    
    db.session.commit()
    
    audit_log('REIMBURSEMENT_APPROVE', 'reimbursement', reimb_id)
    
    return jsonify({
        'message': 'Reimbursement approved',
        'reimbursement': reimbursement.to_dict()
    }), 200


@reimbursement_bp.route('/<int:reimb_id>/reject', methods=['POST'])
@jwt_required()
def reject_reimbursement(reimb_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json() or {}
    
    reimbursement = Reimbursement.query.get(reimb_id)
    if not reimbursement:
        return jsonify({'error': 'Reimbursement not found'}), 404
    
    if reimbursement.status != 'pending':
        return jsonify({'error': f'Reimbursement is already {reimbursement.status}'}), 400
    
    reimbursement.status = 'rejected'
    reimbursement.approved_by = identity['user_id']
    reimbursement.approved_at = datetime.utcnow()
    reimbursement.rejection_reason = data.get('reason', 'No reason provided')
    
    db.session.commit()
    
    return jsonify({
        'message': 'Reimbursement rejected',
        'reimbursement': reimbursement.to_dict()
    }), 200
