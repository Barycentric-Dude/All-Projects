from datetime import datetime
from app.extensions import db


class Company(db.Model):
    __tablename__ = 'companies'
    
    id = db.Column(db.Integer, primary_key=True)
    name = db.Column(db.String(255), nullable=False)
    pan = db.Column(db.String(10), unique=True)
    tan = db.Column(db.String(11))
    gstin = db.Column(db.String(15))
    address = db.Column(db.Text)
    city = db.Column(db.String(100))
    state = db.Column(db.String(100))
    pincode = db.Column(db.String(10))
    country = db.Column(db.String(50), default='India')
    phone = db.Column(db.String(20))
    email = db.Column(db.String(255))
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    locations = db.relationship('Location', backref='company', lazy=True)
    departments = db.relationship('Department', backref='company', lazy=True)
    designations = db.relationship('Designation', backref='company', lazy=True)
    employees = db.relationship('Employee', backref='company', lazy=True)
    
    def to_dict(self):
        return {
            'id': self.id,
            'name': self.name,
            'pan': self.pan,
            'tan': self.tan,
            'gstin': self.gstin,
            'address': self.address,
            'city': self.city,
            'state': self.state,
            'pincode': self.pincode,
            'country': self.country,
            'phone': self.phone,
            'email': self.email,
            'is_active': self.is_active
        }


class Location(db.Model):
    __tablename__ = 'locations'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    name = db.Column(db.String(255), nullable=False)
    address = db.Column(db.Text)
    city = db.Column(db.String(100))
    state = db.Column(db.String(100))
    pincode = db.Column(db.String(10))
    pf_registration = db.Column(db.String(50))
    esi_registration = db.Column(db.String(50))
    pt_registration = db.Column(db.String(50))
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'name': self.name,
            'address': self.address,
            'city': self.city,
            'state': self.state,
            'pincode': self.pincode,
            'pf_registration': self.pf_registration,
            'esi_registration': self.esi_registration,
            'is_active': self.is_active
        }
