from datetime import datetime
from app.extensions import db


class SalaryComponent(db.Model):
    __tablename__ = 'salary_components'
    
    id = db.Column(db.Integer, primary_key=True)
    company_id = db.Column(db.Integer, db.ForeignKey('companies.id', ondelete='CASCADE'), nullable=False)
    name = db.Column(db.String(100), nullable=False)
    code = db.Column(db.String(50), nullable=False)
    type = db.Column(db.Enum('earning', 'deduction'), nullable=False)
    category = db.Column(db.String(50))
    formula = db.Column(db.Text, nullable=False)
    sequence_order = db.Column(db.Integer, default=0)
    is_system_defined = db.Column(db.Boolean, default=False)
    is_mandatory = db.Column(db.Boolean, default=False)
    is_active = db.Column(db.Boolean, default=True)
    effective_from = db.Column(db.Date, default=datetime.utcnow().date)
    effective_to = db.Column(db.Date, nullable=True)
    description = db.Column(db.Text)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('company_id', 'code', name='unique_company_component_code'),
    )
    
    dependencies = db.relationship(
        'SalaryComponentDependency',
        foreign_keys='SalaryComponentDependency.component_id',
        backref='component',
        lazy=True
    )
    
    def to_dict(self):
        return {
            'id': self.id,
            'company_id': self.company_id,
            'name': self.name,
            'code': self.code,
            'type': self.type,
            'category': self.category,
            'formula': self.formula,
            'sequence_order': self.sequence_order,
            'is_system_defined': self.is_system_defined,
            'is_mandatory': self.is_mandatory,
            'is_active': self.is_active,
            'effective_from': self.effective_from.isoformat() if self.effective_from else None,
            'effective_to': self.effective_to.isoformat() if self.effective_to else None,
            'description': self.description,
            'dependencies': [d.depends_on_component_id for d in self.dependencies]
        }


class SalaryComponentDependency(db.Model):
    __tablename__ = 'salary_component_dependencies'
    
    id = db.Column(db.Integer, primary_key=True)
    component_id = db.Column(db.Integer, db.ForeignKey('salary_components.id', ondelete='CASCADE'), nullable=False)
    depends_on_component_id = db.Column(db.Integer, db.ForeignKey('salary_components.id', ondelete='CASCADE'), nullable=False)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('component_id', 'depends_on_component_id', name='unique_dependency'),
    )


class SalaryComponentHistory(db.Model):
    __tablename__ = 'salary_component_history'
    
    id = db.Column(db.Integer, primary_key=True)
    component_id = db.Column(db.Integer, db.ForeignKey('salary_components.id', ondelete='CASCADE'), nullable=False)
    old_formula = db.Column(db.Text)
    new_formula = db.Column(db.Text)
    changed_by = db.Column(db.Integer, nullable=True)
    changed_at = db.Column(db.DateTime, default=datetime.utcnow)


class EmployeeSalaryStructure(db.Model):
    __tablename__ = 'employee_salary_structure'
    
    id = db.Column(db.Integer, primary_key=True)
    employee_id = db.Column(db.Integer, db.ForeignKey('employees.id', ondelete='CASCADE'), nullable=False)
    component_id = db.Column(db.Integer, db.ForeignKey('salary_components.id', ondelete='CASCADE'), nullable=False)
    fixed_amount = db.Column(db.Numeric(12, 2), default=0.00)
    percentage = db.Column(db.Numeric(5, 2), nullable=True)
    is_custom = db.Column(db.Boolean, default=False)
    effective_from = db.Column(db.Date, default=datetime.utcnow().date)
    effective_to = db.Column(db.Date, nullable=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)
    updated_at = db.Column(db.DateTime, default=datetime.utcnow, onupdate=datetime.utcnow)
    
    __table_args__ = (
        db.UniqueConstraint('employee_id', 'component_id', name='unique_employee_component'),
    )
    
    component = db.relationship('SalaryComponent', backref='employee_structures')
    
    def to_dict(self):
        return {
            'id': self.id,
            'employee_id': self.employee_id,
            'component_id': self.component_id,
            'fixed_amount': float(self.fixed_amount) if self.fixed_amount else 0,
            'percentage': float(self.percentage) if self.percentage else None,
            'is_custom': self.is_custom,
            'effective_from': self.effective_from.isoformat() if self.effective_from else None,
            'effective_to': self.effective_to.isoformat() if self.effective_to else None
        }
