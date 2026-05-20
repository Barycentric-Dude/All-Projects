from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from app.extensions import db
from app.models.employee import Employee, Department, Designation
from app.models.company import Company, Location
from app.services.auth_service import audit_log
from app.utils import get_jwt_identity_dict

employee_bp = Blueprint('employees', __name__)


def require_role(allowed_roles):
    def decorator(f):
        from functools import wraps
        @wraps(f)
        def decorated(*args, **kwargs):
            identity = get_jwt_identity_dict()
            if identity['role'] not in allowed_roles:
                return jsonify({'error': 'Insufficient permissions'}), 403
            return f(*args, **kwargs)
        return decorated
    return decorator


@employee_bp.route('', methods=['GET'])
@jwt_required()
def get_employees():
    identity = get_jwt_identity_dict()
    role = identity['role']
    
    page = request.args.get('page', 1, type=int)
    per_page = request.args.get('per_page', 20, type=int)
    status = request.args.get('status')
    department_id = request.args.get('department_id', type=int)
    search = request.args.get('search')
    
    query = Employee.query
    
    if role == 'employee':
        query = query.filter(Employee.id == identity.get('employee_id'))
    
    if status:
        query = query.filter(Employee.status == status)
    if department_id:
        query = query.filter(Employee.department_id == department_id)
    if search:
        search_term = f"%{search}%"
        query = query.filter(
            db.or_(
                Employee.first_name.ilike(search_term),
                Employee.last_name.ilike(search_term),
                Employee.employee_code.ilike(search_term),
                Employee.email.ilike(search_term)
            )
        )
    
    query = query.order_by(Employee.employee_code)
    pagination = query.paginate(page=page, per_page=per_page, error_out=False)
    
    include_sensitive = role in ['admin', 'hr_manager']
    employees = [e.to_dict(include_sensitive=include_sensitive) for e in pagination.items]
    
    return jsonify({
        'employees': employees,
        'total': pagination.total,
        'page': page,
        'per_page': per_page,
        'pages': pagination.pages
    }), 200


@employee_bp.route('/<int:employee_id>', methods=['GET'])
@jwt_required()
def get_employee(employee_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] == 'employee' and identity.get('employee_id') != employee_id:
        return jsonify({'error': 'Access denied'}), 403
    
    employee = Employee.query.get(employee_id)
    if not employee:
        return jsonify({'error': 'Employee not found'}), 404
    
    include_sensitive = identity['role'] in ['admin', 'hr_manager'] or identity.get('employee_id') == employee_id
    return jsonify({'employee': employee.to_dict(include_sensitive=include_sensitive)}), 200


@employee_bp.route('', methods=['POST'])
@jwt_required()
@require_role(['admin', 'hr_manager'])
def create_employee():
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    required = ['employee_code', 'first_name', 'email', 'date_of_joining', 'ctc']
    for field in required:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    if Employee.query.filter_by(employee_code=data['employee_code']).first():
        return jsonify({'error': 'Employee code already exists'}), 400
    
    if Employee.query.filter_by(email=data['email']).first():
        return jsonify({'error': 'Email already exists'}), 400
    
    identity = get_jwt_identity_dict()
    
    employee = Employee(
        company_id=data.get('company_id', 1),
        location_id=data.get('location_id'),
        department_id=data.get('department_id'),
        designation_id=data.get('designation_id'),
        employee_code=data['employee_code'],
        first_name=data['first_name'],
        last_name=data.get('last_name'),
        email=data['email'],
        phone=data.get('phone'),
        date_of_birth=data.get('date_of_birth'),
        gender=data.get('gender'),
        marital_status=data.get('marital_status'),
        pan=data.get('pan'),
        aadhaar=data.get('aadhaar'),
        uan=data.get('uan'),
        esi_number=data.get('esi_number'),
        bank_name=data.get('bank_name'),
        account_number=data.get('account_number'),
        ifsc_code=data.get('ifsc_code'),
        branch_name=data.get('branch_name'),
        date_of_joining=data['date_of_joining'],
        employment_type=data.get('employment_type', 'permanent'),
        status=data.get('status', 'active'),
        current_address=data.get('current_address'),
        current_city=data.get('current_city'),
        current_state=data.get('current_state'),
        current_pincode=data.get('current_pincode'),
        permanent_address=data.get('permanent_address'),
        permanent_city=data.get('permanent_city'),
        permanent_state=data.get('permanent_state'),
        permanent_pincode=data.get('permanent_pincode'),
        emergency_contact_name=data.get('emergency_contact_name'),
        emergency_contact_phone=data.get('emergency_contact_phone'),
        emergency_contact_relation=data.get('emergency_contact_relation'),
        ctc=data.get('ctc', 0),
        created_by=identity['user_id']
    )
    
    db.session.add(employee)
    db.session.commit()
    
    audit_log('EMPLOYEE_CREATE', 'employee', employee.id, new_values=employee.to_dict())
    
    return jsonify({
        'message': 'Employee created successfully',
        'employee': employee.to_dict(include_sensitive=True)
    }), 201


@employee_bp.route('/<int:employee_id>', methods=['PUT'])
@jwt_required()
@require_role(['admin', 'hr_manager'])
def update_employee(employee_id):
    employee = Employee.query.get(employee_id)
    if not employee:
        return jsonify({'error': 'Employee not found'}), 404
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    old_values = employee.to_dict(include_sensitive=True)
    
    updatable_fields = [
        'location_id', 'department_id', 'designation_id', 'last_name',
        'phone', 'date_of_birth', 'gender', 'marital_status', 'pan',
        'aadhaar', 'uan', 'esi_number', 'bank_name', 'account_number',
        'ifsc_code', 'branch_name', 'date_of_joining', 'date_of_exit',
        'employment_type', 'status', 'current_address', 'current_city',
        'current_state', 'current_pincode', 'permanent_address', 'permanent_city',
        'permanent_state', 'permanent_pincode', 'emergency_contact_name',
        'emergency_contact_phone', 'emergency_contact_relation', 'ctc'
    ]
    
    for field in updatable_fields:
        if field in data:
            setattr(employee, field, data[field])
    
    db.session.commit()
    
    audit_log('EMPLOYEE_UPDATE', 'employee', employee.id, old_values=old_values, new_values=employee.to_dict())
    
    return jsonify({
        'message': 'Employee updated successfully',
        'employee': employee.to_dict(include_sensitive=True)
    }), 200


@employee_bp.route('/<int:employee_id>', methods=['DELETE'])
@jwt_required()
@require_role(['admin'])
def delete_employee(employee_id):
    employee = Employee.query.get(employee_id)
    if not employee:
        return jsonify({'error': 'Employee not found'}), 404
    
    employee.status = 'terminated'
    db.session.commit()
    
    audit_log('EMPLOYEE_DELETE', 'employee', employee_id)
    
    return jsonify({'message': 'Employee marked as terminated'}), 200


@employee_bp.route('/departments', methods=['GET'])
@jwt_required()
def get_departments():
    company_id = request.args.get('company_id', 1, type=int)
    departments = Department.query.filter_by(company_id=company_id, is_active=True).all()
    return jsonify({'departments': [d.to_dict() for d in departments]}), 200


@employee_bp.route('/designations', methods=['GET'])
@jwt_required()
def get_designations():
    company_id = request.args.get('company_id', 1, type=int)
    designations = Designation.query.filter_by(company_id=company_id, is_active=True).all()
    return jsonify({'designations': [d.to_dict() for d in designations]}), 200


@employee_bp.route('/locations', methods=['GET'])
@jwt_required()
def get_locations():
    company_id = request.args.get('company_id', 1, type=int)
    locations = Location.query.filter_by(company_id=company_id, is_active=True).all()
    return jsonify({'locations': [l.to_dict() for l in locations]}), 200


@employee_bp.route('/bulk', methods=['POST'])
@jwt_required()
@require_role(['admin', 'hr_manager'])
def bulk_upload_employees():
    data = request.get_json()
    
    if not data or 'employees' not in data:
        return jsonify({'error': 'Array of employees is required'}), 400
    
    created = []
    errors = []
    
    for emp_data in data['employees']:
        try:
            if Employee.query.filter_by(employee_code=emp_data.get('employee_code')).first():
                errors.append({'employee_code': emp_data.get('employee_code'), 'error': 'Already exists'})
                continue
            
            employee = Employee(
                company_id=emp_data.get('company_id', 1),
                employee_code=emp_data['employee_code'],
                first_name=emp_data['first_name'],
                email=emp_data['email'],
                date_of_joining=emp_data['date_of_joining'],
                ctc=emp_data.get('ctc', 0),
                department_id=emp_data.get('department_id'),
                designation_id=emp_data.get('designation_id'),
                phone=emp_data.get('phone'),
                gender=emp_data.get('gender'),
                pan=emp_data.get('pan'),
                status='active'
            )
            db.session.add(employee)
            created.append(employee.to_dict())
        except Exception as e:
            errors.append({'employee_code': emp_data.get('employee_code'), 'error': str(e)})
    
    db.session.commit()
    
    return jsonify({
        'message': f'Created {len(created)} employees',
        'created': created,
        'errors': errors
    }), 201
