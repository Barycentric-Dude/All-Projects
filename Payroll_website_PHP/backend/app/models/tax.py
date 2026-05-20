from datetime import datetime
from app.extensions import db


class TaxRegime(db.Model):
    __tablename__ = 'tax_regimes'
    
    id = db.Column(db.Integer, primary_key=True)
    name = db.Column(db.String(50), nullable=False)
    financial_year = db.Column(db.Integer, nullable=False)
    description = db.Column(db.Text)
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('name', 'financial_year', name='unique_regime_year'),
    )
    
    def to_dict(self):
        return {
            'id': self.id,
            'name': self.name,
            'financial_year': self.financial_year,
            'description': self.description,
            'is_active': self.is_active
        }


class TaxDeclaration(db.Model):
    __tablename__ = 'tax_declarations'
    
    id = db.Column(db.Integer, primary_key=True)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id', ondelete='CASCADE'), nullable=False)
    financial_year = db.Column(db.Integer, nullable=False)
    regime = db.Column(db.Enum('old', 'new'), default='old')
    section_80c = db.Column(db.Numeric(12, 2), default=0.00)
    section_80d = db.Column(db.Numeric(12, 2), default=0.00)
    section_80tta = db.Column(db.Numeric(12, 2), default=0.00)
    hra_actual = db.Column(db.Numeric(12, 2), default=0.00)
    lta = db.Column(db.Numeric(12, 2), default=0.00)
    home_loan_interest = db.Column(db.Numeric(12, 2), default=0.00)
    nps_contribution = db.Column(db.Numeric(12, 2), default=0.00)
    other_exemptions = db.Column(db.Numeric(12, 2), default=0.00)
    other_investments = db.Column(db.Numeric(12, 2), default=0.00)
    status = db.Column(db.Enum('draft', 'submitted', 'verified', 'rejected'), default='draft')
    submitted_at = db.Column(db.DateTime, nullable=True)
    verified_by = db.Column(db.Integer, db.ForeignKey('users.id'), nullable=True)
    verified_at = db.Column(db.DateTime, nullable=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('employee_id', 'financial_year', name='unique_employee_year'),
    )
    
    def to_dict(self):
        return {
            'id': self.id,
            'employee_id': self.employee_id,
            'financial_year': self.financial_year,
            'regime': self.regime,
            'section_80c': float(self.section_80c) if self.section_80c else 0,
            'section_80d': float(self.section_80d) if self.section_80d else 0,
            'section_80tta': float(self.section_80tta) if self.section_80tta else 0,
            'hra_actual': float(self.hra_actual) if self.hra_actual else 0,
            'lta': float(self.lta) if self.lta else 0,
            'home_loan_interest': float(self.home_loan_interest) if self.home_loan_interest else 0,
            'nps_contribution': float(self.nps_contribution) if self.nps_contribution else 0,
            'other_exemptions': float(self.other_exemptions) if self.other_exemptions else 0,
            'other_investments': float(self.other_investments) if self.other_investments else 0,
            'status': self.status,
            'submitted_at': self.submitted_at.isoformat() if self.submitted_at else None,
            'verified_by': self.verified_by,
            'verified_at': self.verified_at.isoformat() if self.verified_at else None
        }


class PFRate(db.Model):
    __tablename__ = 'pf_rates'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    employee_contribution = db.Column(db.Numeric(5, 4), default=0.12)
    employer_contribution = db.Column(db.Numeric(5, 4), default=0.12)
    edc_rate = db.Column(db.Numeric(5, 4), default=0.0065)
    admin_charges_rate = db.Column(db.Numeric(5, 4), default=0.0050)
    edli_rate = db.Column(db.Numeric(5, 4), default=0.0050)
    max_wage_ceiling = db.Column(db.Numeric(10, 2), default=15000.00)
    effective_from = db.Column(db.Date, default=datetime.utcnow().date)
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)


class ESIRate(db.Model):
    __tablename__ = 'esi_rates'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    employee_contribution = db.Column(db.Numeric(5, 4), default=0.0075)
    employer_contribution = db.Column(db.Numeric(5, 4), default=0.0325)
    wage_ceiling = db.Column(db.Numeric(10, 2), default=21000.00)
    effective_from = db.Column(db.Date, default=datetime.utcnow().date)
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)


class PTRate(db.Model):
    __tablename__ = 'pt_rates'
    
    id = db.Column(db.Integer, primary_key=True)
    state = db.Column(db.String(100), nullable=False)
    slab_from = db.Column(db.Numeric(12, 2), nullable=False)
    slab_to = db.Column(db.Numeric(12, 2), nullable=True)
    amount = db.Column(db.Numeric(10, 2), nullable=False)
    frequency = db.Column(db.Enum('monthly', 'half_yearly', 'yearly'), default='monthly')
    is_active = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)


class TDSSlab(db.Model):
    __tablename__ = 'tds_slabs'
    
    id = db.Column(db.Integer, primary_key=True)
    financial_year = db.Column(db.Integer, nullable=False)
    regime = db.Column(db.Enum('old', 'new'), nullable=False)
    age_group = db.Column(db.Enum('general', 'senior', 'super_senior'), default='general')
    slab_from = db.Column(db.Numeric(12, 2), nullable=False)
    slab_to = db.Column(db.Numeric(12, 2), nullable=True)
    rate = db.Column(db.Numeric(5, 4), nullable=False)
    cess_rate = db.Column(db.Numeric(5, 4), default=0.04)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)


class StatutoryReport(db.Model):
    __tablename__ = 'statutory_reports'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id'), nullable=False)
    report_type = db.Column(db.Enum('pf', 'esi', 'pt', 'tds', 'form16', 'challan'), nullable=False)
    month = db.Column(db.Integer, nullable=True)
    year = db.Column(db.Integer, nullable=True)
    file_path = db.Column(db.String(500))
    generated_at = db.Column(db.DateTime, default=datetime.utcnow)
    generated_by = db.Column(db.Integer, db.ForeignKey('users.id'))
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'report_type': self.report_type,
            'month': self.month,
            'year': self.year,
            'file_path': self.file_path,
            'generated_at': self.generated_at.isoformat() if self.generated_at else None,
            'generated_by': self.generated_by
        }
