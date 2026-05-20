import json
from datetime import datetime, timedelta
from flask import request
from flask_jwt_extended import create_access_token, create_refresh_token, jwt_required, get_jwt_identity
from app.extensions import db
from app.models.user import User
from app.models.employee import Employee
from app.models.audit import AuditLog


def get_identity():
    """Get JWT identity as a dictionary (compatible with string-based JWT identities)"""
    identity = get_jwt_identity()
    if isinstance(identity, str):
        return json.loads(identity)
    return identity


class AuthService:
    MAX_LOGIN_ATTEMPTS = 5
    LOCKOUT_DURATION_MINUTES = 30
    
    @staticmethod
    def signup(username, email, password, role='employee', employee_id=None):
        if User.query.filter_by(username=username).first():
            return None, "Username already exists"
        
        if User.query.filter_by(email=email).first():
            return None, "Email already exists"
        
        user = User(
            username=username,
            email=email,
            role=role,
            employee_id=employee_id,
            is_active=True
        )
        user.set_password(password)
        
        db.session.add(user)
        db.session.commit()
        
        return user.to_dict(), None
    
    @staticmethod
    def signin(username, password):
        user = User.query.filter(
            (User.username == username) | (User.email == username)
        ).first()
        
        if not user:
            return None, None, None, "Invalid credentials"
        
        if not user.is_active:
            return None, None, None, "Account is deactivated"
        
        if user.locked_until and user.locked_until > datetime.utcnow():
            return None, None, None, f"Account locked. Try again after {user.locked_until.strftime('%H:%M')}"
        
        if not user.check_password(password):
            user.failed_login_attempts += 1
            
            if user.failed_login_attempts >= AuthService.MAX_LOGIN_ATTEMPTS:
                user.locked_until = datetime.utcnow() + timedelta(minutes=AuthService.LOCKOUT_DURATION_MINUTES)
                db.session.commit()
                return None, None, None, "Too many failed attempts. Account locked for 30 minutes"
            
            db.session.commit()
            return None, None, None, "Invalid credentials"
        
        user.failed_login_attempts = 0
        user.locked_until = None
        user.last_login = datetime.utcnow()
        db.session.commit()
        
        identity_data = json.dumps({
            'user_id': user.id,
            'role': user.role,
            'username': user.username,
            'employee_id': user.employee_id
        })
        access_token = create_access_token(identity=identity_data)
        refresh_token = create_refresh_token(identity=identity_data)
        
        employee = None
        if user.employee_id:
            emp = Employee.query.get(user.employee_id)
            if emp:
                employee = emp.to_dict()
        
        return user.to_dict(), access_token, refresh_token, None
    
    @staticmethod
    def refresh_token():
        identity = get_jwt_identity()
        if isinstance(identity, str):
            identity = json.loads(identity)
        access_token = create_access_token(identity=identity)
        return access_token
    
    @staticmethod
    def change_password(user_id, old_password, new_password):
        user = User.query.get(user_id)
        if not user:
            return False, "User not found"
        
        if not user.check_password(old_password):
            return False, "Current password is incorrect"
        
        user.set_password(new_password)
        db.session.commit()
        return True, None
    
    @staticmethod
    def get_current_user(user_id):
        user = User.query.get(user_id)
        if not user:
            return None
        
        result = user.to_dict()
        if user.employee_id:
            emp = Employee.query.get(user.employee_id)
            if emp:
                result['employee'] = emp.to_dict()
        
        return result


def audit_log(action, entity_type, entity_id=None, old_values=None, new_values=None):
    user_id = None
    try:
        from flask_jwt_extended import get_jwt_identity
        identity = get_jwt_identity()
        user_id = identity.get('user_id') if identity else None
    except:
        pass
    
    log = AuditLog(
        user_id=user_id,
        action=action,
        entity_type=entity_type,
        entity_id=entity_id,
        old_values=old_values,
        new_values=new_values,
        ip_address=request.remote_addr if request else None,
        user_agent=request.headers.get('User-Agent') if request else None
    )
    db.session.add(log)
    db.session.commit()
