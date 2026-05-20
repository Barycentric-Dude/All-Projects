from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from app.extensions import db
from app.models.user import User
from app.models.employee import Employee
from app.services.auth_service import AuthService, audit_log
from app.utils import get_jwt_identity_dict

auth_bp = Blueprint('auth', __name__)


@auth_bp.route('/signup', methods=['POST'])
def signup():
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    required_fields = ['username', 'email', 'password']
    for field in required_fields:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    user, error = AuthService.signup(
        username=data['username'],
        email=data['email'],
        password=data['password'],
        role=data.get('role', 'employee'),
        employee_id=data.get('employee_id')
    )
    
    if error:
        return jsonify({'error': error}), 400
    
    audit_log('USER_SIGNUP', 'user', user['id'], new_values=user)
    
    return jsonify({
        'message': 'User registered successfully',
        'user': user
    }), 201


@auth_bp.route('/signin', methods=['POST'])
def signin():
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    if not data.get('username') or not data.get('password'):
        return jsonify({'error': 'Username and password are required'}), 400
    
    user, access_token, refresh_token, error = AuthService.signin(
        username=data['username'],
        password=data['password']
    )
    
    if error:
        return jsonify({'error': error}), 401
    
    audit_log('USER_SIGNIN', 'user', user['id'])
    
    return jsonify({
        'message': 'Login successful',
        'user': user,
        'access_token': access_token,
        'refresh_token': refresh_token
    }), 200


@auth_bp.route('/refresh', methods=['POST'])
@jwt_required(refresh=True)
def refresh():
    access_token = AuthService.refresh_token()
    return jsonify({'access_token': access_token}), 200


@auth_bp.route('/me', methods=['GET'])
@jwt_required()
def get_current_user():
    identity = get_jwt_identity_dict()
    user = AuthService.get_current_user(identity['user_id'])
    
    if not user:
        return jsonify({'error': 'User not found'}), 404
    
    return jsonify({'user': user}), 200


@auth_bp.route('/change-password', methods=['POST'])
@jwt_required()
def change_password():
    identity = get_jwt_identity_dict()
    data = request.get_json()
    
    if not data or not data.get('old_password') or not data.get('new_password'):
        return jsonify({'error': 'Old and new passwords are required'}), 400
    
    success, error = AuthService.change_password(
        user_id=identity['user_id'],
        old_password=data['old_password'],
        new_password=data['new_password']
    )
    
    if error:
        return jsonify({'error': error}), 400
    
    audit_log('PASSWORD_CHANGE', 'user', identity['user_id'])
    
    return jsonify({'message': 'Password changed successfully'}), 200


@auth_bp.route('/users', methods=['GET'])
@jwt_required()
def get_users():
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    users = User.query.order_by(User.username).all()
    result = []
    for u in users:
        d = u.to_dict()
        if u.employee_id:
            emp = Employee.query.get(u.employee_id)
            d['employee_name'] = f"{emp.first_name} {emp.last_name or ''}" if emp else ''
            d['employee_code'] = emp.employee_code if emp else ''
        else:
            d['employee_name'] = ''
            d['employee_code'] = ''
        result.append(d)
    
    return jsonify({'users': result}), 200


@auth_bp.route('/users', methods=['POST'])
@jwt_required()
def create_user():
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body required'}), 400
    
    required = ['username', 'email', 'password']
    for field in required:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    existing = User.query.filter((User.username == data['username']) | (User.email == data['email'])).first()
    if existing:
        return jsonify({'error': 'Username or email already exists'}), 400
    
    user = User(
        username=data['username'],
        email=data['email'],
        role=data.get('role', 'employee'),
        employee_id=data.get('employee_id'),
        is_active=True
    )
    user.set_password(data['password'])
    db.session.add(user)
    db.session.commit()
    
    audit_log('CREATE_USER', 'user', user.id, new_values={'username': user.username, 'role': user.role})
    return jsonify({'message': 'User created', 'user': user.to_dict()}), 201


@auth_bp.route('/users/<int:user_id>', methods=['PUT'])
@jwt_required()
def update_user(user_id):
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    user = User.query.get(user_id)
    if not user:
        return jsonify({'error': 'User not found'}), 404
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body required'}), 400
    
    if 'username' in data:
        user.username = data['username']
    if 'email' in data:
        user.email = data['email']
    if 'role' in data:
        user.role = data['role']
    if 'employee_id' in data:
        user.employee_id = data['employee_id']
    if 'password' in data and data['password']:
        user.set_password(data['password'])
    
    db.session.commit()
    audit_log('UPDATE_USER', 'user', user.id, new_values={'username': user.username, 'role': user.role})
    return jsonify({'message': 'User updated', 'user': user.to_dict()}), 200


@auth_bp.route('/users/<int:user_id>/toggle-active', methods=['PUT'])
@jwt_required()
def toggle_user_active(user_id):
    identity = get_jwt_identity_dict()
    if identity['role'] not in ('admin', 'hr_manager'):
        return jsonify({'error': 'Access denied'}), 403
    
    user = User.query.get(user_id)
    if not user:
        return jsonify({'error': 'User not found'}), 404
    
    if user.id == identity['user_id']:
        return jsonify({'error': 'Cannot deactivate yourself'}), 400
    
    user.is_active = not user.is_active
    db.session.commit()
    status = 'activated' if user.is_active else 'deactivated'
    audit_log('TOGGLE_USER', 'user', user.id, new_values={'is_active': user.is_active})
    return jsonify({'message': f'User {status}', 'is_active': user.is_active}), 200
