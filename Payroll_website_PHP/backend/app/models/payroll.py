from datetime import datetime
from app.extensions import db


class PayrollRun(db.Model):
    __tablename__ = 'payroll_runs'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id'), nullable=False)
    month = db.Column(db.Integer, nullable=False)
    year = db.Column(db.Integer, nullable=False)
    status = db.Column(db.Enum('draft', 'processing', 'completed', 'locked'), default='draft')
    total_employees = db.Column(db.Integer, default=0)
    total_earnings = db.Column(db.Numeric(14, 2), default=0.00)
    total_deductions = db.Column(db.Numeric(14, 2), default=0.00)
    total_net_pay = db.Column(db.Numeric(14, 2), default=0.00)
    processed_by = db.Column(db.Integer, db.ForeignKey('users.id'), nullable=True)
    processed_at = db.Column(db.DateTime, nullable=True)
    locked_by = db.Column(db.Integer, db.ForeignKey('users.id'), nullable=True)
    locked_at = db.Column(db.DateTime, nullable=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('company_id', 'month', 'year', name='unique_company_month_year'),
    )
    
    records = db.relationship('PayrollRecord', backref='payroll_run', lazy=True)
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'month': self.month,
            'year': self.year,
            'status': self.status,
            'total_employees': self.total_employees,
            'total_earnings': float(self.total_earnings) if self.total_earnings else 0,
            'total_deductions': float(self.total_deductions) if self.total_deductions else 0,
            'total_net_pay': float(self.total_net_pay) if self.total_net_pay else 0,
            'processed_by': self.processed_by,
            'processed_at': self.processed_at.isoformat() if self.processed_at else None,
            'locked_by': self.locked_by,
            'locked_at': self.locked_at.isoformat() if self.locked_at else None,
            'created_at': self.created_at.isoformat() if self.created_at else None
        }


class PayrollRecord(db.Model):
    __tablename__ = 'payroll_records'
    
    id = db.Column(db.Integer, primary_key=True)
    payroll_run_id = db.Column(db.Integer, db.ForeignKey('payroll_runs.id', ondelete='CASCADE'), nullable=False)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id'), nullable=False)
    gross_salary = db.Column(db.Numeric(12, 2), default=0.00)
    total_earnings = db.Column(db.Numeric(12, 2), default=0.00)
    total_deductions = db.Column(db.Numeric(12, 2), default=0.00)
    net_salary = db.Column(db.Numeric(12, 2), default=0.00)
    days_worked = db.Column(db.Integer, default=0)
    days_present = db.Column(db.Integer, default=0)
    days_absent = db.Column(db.Integer, default=0)
    days_leave = db.Column(db.Integer, default=0)
    lop_days = db.Column(db.Integer, default=0)
    lop_amount = db.Column(db.Numeric(12, 2), default=0.00)
    status = db.Column(db.Enum('draft', 'processed', 'paid', 'rejected'), default='draft')
    remarks = db.Column(db.Text)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('payroll_run_id', 'employee_id', name='unique_payroll_employee'),
    )
    
    employee = db.relationship('Employee', backref='payroll_records')
    component_values = db.relationship('PayrollComponentValue', backref='payroll_record', lazy=True)
    
    def to_dict(self):
        return {
            'id': self.id,
            'payroll_run_id': self.payroll_run_id,
            'employee_id': self.employee_id,
            'employee_code': self.employee.employee_code if self.employee else None,
            'employee_name': f"{self.employee.first_name} {self.employee.last_name or ''}" if self.employee else None,
            'gross_salary': float(self.gross_salary) if self.gross_salary else 0,
            'total_earnings': float(self.total_earnings) if self.total_earnings else 0,
            'total_deductions': float(self.total_deductions) if self.total_deductions else 0,
            'net_salary': float(self.net_salary) if self.net_salary else 0,
            'days_worked': self.days_worked,
            'days_present': self.days_present,
            'days_absent': self.days_absent,
            'days_leave': self.days_leave,
            'lop_days': self.lop_days,
            'lop_amount': float(self.lop_amount) if self.lop_amount else 0,
            'status': self.status,
            'remarks': self.remarks,
            'components': [cv.to_dict() for cv in self.component_values]
        }


class PayrollComponentValue(db.Model):
    __tablename__ = 'payroll_component_values'
    
    id = db.Column(db.Integer, primary_key=True)
    payroll_record_id = db.Column(db.Integer, db.ForeignKey('payroll_records.id', ondelete='CASCADE'), nullable=False)
    component_id = db.Column(db.Integer, db.ForeignKey('salary_components.id'), nullable=False)
    value = db.Column(db.Numeric(12, 2), default=0.00)
    formula_used = db.Column(db.Text)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    component = db.relationship('SalaryComponent', backref='payroll_values')
    
    def to_dict(self):
        return {
            'id': self.id,
            'payroll_record_id': self.payroll_record_id,
            'component_id': self.component_id,
            'component_name': self.component.name if self.component else None,
            'component_code': self.component.code if self.component else None,
            'component_type': self.component.type if self.component else None,
            'value': float(self.value) if self.value else 0,
            'formula_used': self.formula_used
        }


class Payslip(db.Model):
    __tablename__ = 'payslips'
    
    id = db.Column(db.Integer, primary_key=True)
    payroll_record_id = db.Column(db.Integer, db.ForeignKey('payroll_records.id', ondelete='CASCADE'), nullable=False)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id'), nullable=False)
    month = db.Column(db.Integer, nullable=False)
    year = db.Column(db.Integer, nullable=False)
    file_path = db.Column(db.String(500), nullable=True)
    is_emailed = db.Column(db.Boolean, default=False)
    emailed_at = db.Column(db.DateTime, nullable=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('employee_id', 'month', 'year', name='unique_employee_month_year'),
    )
    
    employee = db.relationship('Employee', backref='payslips')
    payroll_record = db.relationship('PayrollRecord', backref='payslip')
    
    def to_dict(self):
        return {
            'id': self.id,
            'payroll_record_id': self.payroll_record_id,
            'employee_id': self.employee_id,
            'employee_name': f"{self.employee.first_name} {self.employee.last_name or ''}" if self.employee else None,
            'employee_code': self.employee.employee_code if self.employee else None,
            'month': self.month,
            'year': self.year,
            'file_path': self.file_path,
            'is_emailed': self.is_emailed,
            'emailed_at': self.emailed_at.isoformat() if self.emailed_at else None,
            'created_at': self.created_at.isoformat() if self.created_at else None
        }
