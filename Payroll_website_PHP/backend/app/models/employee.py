from datetime import datetime
from app.extensions import db


class Department(db.Model):
    __tablename__ = 'departments'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    name = db.Column(db.String(100), nullable=False)
    code = db.Column(db.String(20), unique=True, nullable=False)
    description = db.Column(db.Text)
    head_id = db.Column(db.Integer, nullable=True)
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'name': self.name,
            'code': self.code,
            'description': self.description,
            'is_active': self.is_active
        }


class Designation(db.Model):
    __tablename__ = 'designations'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    name = db.Column(db.String(100), nullable=False)
    code = db.Column(db.String(20), unique=True, nullable=False)
    level = db.Column(db.Integer, default=1)
    description = db.Column(db.Text)
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'name': self.name,
            'code': self.code,
            'level': self.level,
            'description': self.description,
            'is_active': self.is_active
        }


class Employee(db.Model):
    __tablename__ = 'employees'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id'), nullable=False)
    location_id = db.Column(db.Integer, db.ForeignKey('locations.id'))
    department_id = db.Column(db.Integer, db.ForeignKey('departments.id'))
    designation_id = db.Column(db.Integer, db.ForeignKey('designations.id'))
    employee_code = db.Column(db.String(50), unique=True, nullable=False)
    first_name = db.Column(db.String(100), nullable=False)
    last_name = db.Column(db.String(100))
    email = db.Column(db.String(255), unique=True, nullable=False)
    phone = db.Column(db.String(20))
    date_of_birth = db.Column(db.Date)
    gender = db.Column(db.Enum('male', 'female', 'other'))
    blood_group = db.Column(db.String(5))
    marital_status = db.Column(db.Enum('single', 'married', 'divorced', 'widowed'))
    
    pan = db.Column(db.String(10))
    aadhaar = db.Column(db.String(14))
    uan = db.Column(db.String(12))
    esi_number = db.Column(db.String(20))
    
    bank_name = db.Column(db.String(100))
    account_number = db.Column(db.String(50))
    ifsc_code = db.Column(db.String(11))
    branch_name = db.Column(db.String(100))
    
    date_of_joining = db.Column(db.Date, nullable=False)
    date_of_exit = db.Column(db.Date)
    employment_type = db.Column(db.Enum('permanent', 'contract', 'intern', 'part-time'), default='permanent')
    status = db.Column(db.Enum('active', 'inactive', 'terminated', 'resigned', 'on_leave'), default='active')
    
    current_address = db.Column(db.Text)
    current_city = db.Column(db.String(100))
    current_state = db.Column(db.String(100))
    current_pincode = db.Column(db.String(10))
    permanent_address = db.Column(db.Text)
    permanent_city = db.Column(db.String(100))
    permanent_state = db.Column(db.String(100))
    permanent_pincode = db.Column(db.String(10))
    
    emergency_contact_name = db.Column(db.String(200))
    emergency_contact_phone = db.Column(db.String(20))
    emergency_contact_relation = db.Column(db.String(50))
    
    ctc = db.Column(db.Numeric(12, 2), default=0.00)
    profile_photo = db.Column(db.String(500))
    created_by = db.Column(db.Integer)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    department = db.relationship('Department', backref='employees')
    designation = db.relationship('Designation', backref='employees')
    location = db.relationship('Location', backref='employees')
    
    def to_dict(self, include_sensitive=False):
        data = {
            'id': self.id,
            'company_id': self.company_id,
            'location_id': self.location_id,
            'department_id': self.department_id,
            'designation_id': self.designation_id,
            'employee_code': self.employee_code,
            'first_name': self.first_name,
            'last_name': self.last_name,
            'full_name': f"{self.first_name} {self.last_name or ''}".strip(),
            'email': self.email,
            'phone': self.phone,
            'date_of_birth': self.date_of_birth.isoformat() if self.date_of_birth else None,
            'gender': self.gender,
            'marital_status': self.marital_status,
            'date_of_joining': self.date_of_joining.isoformat() if self.date_of_joining else None,
            'date_of_exit': self.date_of_exit.isoformat() if self.date_of_exit else None,
            'employment_type': self.employment_type,
            'status': self.status,
            'current_city': self.current_city,
            'current_state': self.current_state,
            'ctc': float(self.ctc) if self.ctc else 0,
            'department': self.department.to_dict() if self.department else None,
            'designation': self.designation.to_dict() if self.designation else None,
            'location': self.location.to_dict() if self.location else None,
            'created_at': self.created_at.isoformat() if self.created_at else None
        }
        
        if include_sensitive:
            data.update({
                'pan': self.pan,
                'aadhaar': self.aadhaar,
                'uan': self.uan,
                'esi_number': self.esi_number,
                'bank_name': self.bank_name,
                'account_number': self.account_number,
                'ifsc_code': self.ifsc_code,
                'branch_name': self.branch_name,
                'current_address': self.current_address,
                'current_pincode': self.current_pincode,
                'permanent_address': self.permanent_address,
                'permanent_city': self.permanent_city,
                'permanent_state': self.permanent_state,
                'permanent_pincode': self.permanent_pincode,
                'emergency_contact_name': self.emergency_contact_name,
                'emergency_contact_phone': self.emergency_contact_phone,
                'emergency_contact_relation': self.emergency_contact_relation
            })
        
        return data


class Document(db.Model):
    __tablename__ = 'documents'
    
    id = db.Column(db.Integer, primary_key=True)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id', ondelete='CASCADE'), nullable=False)
    document_type = db.Column(db.Enum('aadhaar', 'pan', 'passport', 'degree', 'experience_letter', 'resignation_letter', 'other'), nullable=False)
    file_name = db.Column(db.String(255), nullable=False)
    file_path = db.Column(db.String(500), nullable=False)
    file_size = db.Column(db.Integer)
    mime_type = db.Column(db.String(100))
    uploaded_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'employee_id': self.employee_id,
            'document_type': self.document_type,
            'file_name': self.file_name,
            'file_path': self.file_path,
            'file_size': self.file_size,
            'mime_type': self.mime_type,
            'uploaded_at': self.uploaded_at.isoformat() if self.uploaded_at else None
        }
