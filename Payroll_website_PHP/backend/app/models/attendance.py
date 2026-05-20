from datetime import datetime
from app.extensions import db


class Attendance(db.Model):
    __tablename__ = 'attendance'
    
    id = db.Column(db.Integer, primary_key=True)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id', ondelete='CASCADE'), nullable=False)
    attendance_date = db.Column(db.Date, nullable=False)
    check_in = db.Column(db.Time, nullable=True)
    check_out = db.Column(db.Time, nullable=True)
    status = db.Column(db.Enum('present', 'absent', 'half_day', 'late', 'on_leave', 'holiday', 'week_off'), default='present')
    working_hours = db.Column(db.Numeric(4, 2), default=0.00)
    overtime_hours = db.Column(db.Numeric(4, 2), default=0.00)
    late_minutes = db.Column(db.Integer, default=0)
    source = db.Column(db.Enum('manual', 'biometric', 'api', 'web'), default='manual')
    remarks = db.Column(db.Text)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('employee_id', 'attendance_date', name='unique_employee_date'),
    )
    
    def to_dict(self):
        return {
            'id': self.id,
            'employee_id': self.employee_id,
            'attendance_date': self.attendance_date.isoformat() if self.attendance_date else None,
            'check_in': self.check_in.strftime('%H:%M:%S') if self.check_in else None,
            'check_out': self.check_out.strftime('%H:%M:%S') if self.check_out else None,
            'status': self.status,
            'working_hours': float(self.working_hours) if self.working_hours else 0,
            'overtime_hours': float(self.overtime_hours) if self.overtime_hours else 0,
            'late_minutes': self.late_minutes,
            'source': self.source,
            'remarks': self.remarks
        }


class Holiday(db.Model):
    __tablename__ = 'holidays'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    name = db.Column(db.String(200), nullable=False)
    holiday_date = db.Column(db.Date, nullable=False)
    holiday_type = db.Column(db.Enum('national', 'state', 'optional', 'company'), default='national')
    description = db.Column(db.Text)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'name': self.name,
            'holiday_date': self.holiday_date.isoformat() if self.holiday_date else None,
            'holiday_type': self.holiday_type,
            'description': self.description
        }
