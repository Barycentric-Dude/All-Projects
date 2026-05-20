from flask import Blueprint, request, jsonify, send_file
from flask_jwt_extended import jwt_required
from app.models.payroll import Payslip, PayrollRecord
from app.models.employee import Employee
from app.utils import get_jwt_identity_dict

payslip_bp = Blueprint('payslips', __name__)


@payslip_bp.route('', methods=['GET'])
@jwt_required()
def get_payslips():
    identity = get_jwt_identity_dict()
    
    page = request.args.get('page', 1, type=int)
    per_page = request.args.get('per_page', 20, type=int)
    employee_id = request.args.get('employee_id', type=int)
    year = request.args.get('year', type=int)
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
    
    query = Payslip.query
    
    if employee_id:
        query = query.filter(Payslip.employee_id == employee_id)
    if year:
        query = query.filter(Payslip.year == year)
    
    query = query.order_by(Payslip.year.desc(), Payslip.month.desc())
    pagination = query.paginate(page=page, per_page=per_page, error_out=False)
    
    return jsonify({
        'payslips': [p.to_dict() for p in pagination.items],
        'total': pagination.total,
        'page': page,
        'per_page': per_page
    }), 200


@payslip_bp.route('/<int:payslip_id>', methods=['GET'])
@jwt_required()
def get_payslip(payslip_id):
    identity = get_jwt_identity_dict()
    
    payslip = Payslip.query.get(payslip_id)
    if not payslip:
        return jsonify({'error': 'Payslip not found'}), 404
    
    if identity['role'] == 'employee' and payslip.employee_id != identity.get('employee_id'):
        return jsonify({'error': 'Access denied'}), 403
    
    record = PayrollRecord.query.get(payslip.payroll_record_id)
    
    return jsonify({
        'payslip': payslip.to_dict(),
        'record': record.to_dict() if record else None
    }), 200


@payslip_bp.route('/<int:payslip_id>/download', methods=['GET'])
@jwt_required()
def download_payslip(payslip_id):
    identity = get_jwt_identity_dict()
    
    payslip = Payslip.query.get(payslip_id)
    if not payslip or not payslip.file_path:
        return jsonify({'error': 'Payslip not found'}), 404
    
    if identity['role'] == 'employee' and payslip.employee_id != identity.get('employee_id'):
        return jsonify({'error': 'Access denied'}), 403
    
    try:
        return send_file(
            payslip.file_path,
            mimetype='application/pdf',
            as_attachment=True,
            download_name=f"payslip_{payslip.month}_{payslip.year}.pdf"
        )
    except Exception:
        return jsonify({'error': 'Failed to download payslip'}), 500
