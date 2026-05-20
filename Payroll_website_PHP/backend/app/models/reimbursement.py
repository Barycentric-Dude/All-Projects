from datetime import datetime
from app.extensions import db


class ReimbursementType(db.Model):
    __tablename__ = 'reimbursement_types'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    name = db.Column(db.String(100), nullable=False)
    code = db.Column(db.String(20), unique=True, nullable=False)
    description = db.Column(db.Text)
    max_amount = db.Column(db.Numeric(12, 2), nullable=True)
    requires_bill = db.Column(db.Boolean, default=True)
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'name': self.name,
            'code': self.code,
            'description': self.description,
            'max_amount': float(self.max_amount) if self.max_amount else None,
            'requires_bill': self.requires_bill,
            'is_active': self.is_active
        }


class Reimbursement(db.Model):
    __tablename__ = 'reimbursements'
    
    id = db.Column(db.Integer, primary_key=True)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id', ondelete='CASCADE'), nullable=False)
    reimbursement_type_id = db.Column(db.Integer, db.ForeignKey('reimbursement_types.id'), nullable=False)
    amount = db.Column(db.Numeric(12, 2), nullable=False)
    expense_date = db.Column(db.Date, nullable=False)
    description = db.Column(db.Text)
    bill_file = db.Column(db.String(500))
    status = db.Column(db.Enum('pending', 'approved', 'rejected', 'paid'), default='pending')
    applied_by = db.Column(db.Integer, db.ForeignKey('users.id'), nullable=False)
    applied_at = db.Column(db.DateTime, default=datetime.utcnow)
    approved_by = db.Column(db.Integer, db.ForeignKey('users.id'), nullable=True)
    approved_at = db.Column(db.DateTime, nullable=True)
    rejection_reason = db.Column(db.Text)
    payroll_month = db.Column(db.Integer, nullable=True)
    payroll_year = db.Column(db.Integer, nullable=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    reimbursement_type = db.relationship('ReimbursementType', backref='reimbursements')
    
    def to_dict(self):
        return {
            'id': self.id,
            'employee_id': self.employee_id,
            'reimbursement_type_id': self.reimbursement_type_id,
            'amount': float(self.amount) if self.amount else 0,
            'expense_date': self.expense_date.isoformat() if self.expense_date else None,
            'description': self.description,
            'bill_file': self.bill_file,
            'status': self.status,
            'applied_by': self.applied_by,
            'applied_at': self.applied_at.isoformat() if self.applied_at else None,
            'approved_by': self.approved_by,
            'approved_at': self.approved_at.isoformat() if self.approved_at else None,
            'rejection_reason': self.rejection_reason,
            'payroll_month': self.payroll_month,
            'payroll_year': self.payroll_year,
            'reimbursement_type': self.reimbursement_type.to_dict() if self.reimbursement_type else None
        }


class AuditLog(db.Model):
    __tablename__ = 'audit_logs'
    
    id = db.Column(db.Integer, primary_key=True)
    user_id = db.Column(db.Integer, db.ForeignKey('users.id', ondelete='SET NULL'), nullable=True)
    action = db.Column(db.String(100), nullable=False)
    entity_type = db.Column(db.String(50), nullable=False)
    entity_id = db.Column(db.Integer)
    old_values = db.Column(db.JSON)
    new_values = db.Column(db.JSON)
    ip_address = db.Column(db.String(45))
    user_agent = db.Column(db.Text)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'user_id': self.user_id,
            'action': self.action,
            'entity_type': self.entity_type,
            'entity_id': self.entity_id,
            'old_values': self.old_values,
            'new_values': self.new_values,
            'ip_address': self.ip_address,
            'created_at': self.created_at.isoformat() if self.created_at else None
        }


class JournalEntry(db.Model):
    __tablename__ = 'journal_entries'
    
    id = db.Column(db.Integer, primary_key=True)
    payroll_run_id = db.Column(db.Integer, db.ForeignKey('payroll_runs.id', ondelete='CASCADE'), nullable=False)
    entry_date = db.Column(db.Date, nullable=False)
    description = db.Column(db.Text)
    debit_account = db.Column(db.String(50))
    credit_account = db.Column(db.String(50))
    debit_amount = db.Column(db.Numeric(14, 2), default=0.00)
    credit_amount = db.Column(db.Numeric(14, 2), default=0.00)
    reference = db.Column(db.String(100))
    status = db.Column(db.Enum('draft', 'posted', 'reversed'), default='draft')
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'payroll_run_id': self.payroll_run_id,
            'entry_date': self.entry_date.isoformat() if self.entry_date else None,
            'description': self.description,
            'debit_account': self.debit_account,
            'credit_account': self.credit_account,
            'debit_amount': float(self.debit_amount) if self.debit_amount else 0,
            'credit_amount': float(self.credit_amount) if self.credit_amount else 0,
            'reference': self.reference,
            'status': self.status
        }
