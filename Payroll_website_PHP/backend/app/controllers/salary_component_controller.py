from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from datetime import datetime
from app.extensions import db
from app.models.salary_component import SalaryComponent, SalaryComponentDependency, SalaryComponentHistory
from app.services.formula_engine import formula_engine
from app.services.auth_service import audit_log
from app.utils import get_jwt_identity_dict

salary_component_bp = Blueprint('salary_components', __name__)


@salary_component_bp.route('', methods=['GET'])
@jwt_required()
def get_components():
    company_id = request.args.get('company_id', 1, type=int)
    comp_type = request.args.get('type')
    is_active = request.args.get('is_active', type=bool)
    
    query = SalaryComponent.query.filter_by(company_id=company_id)
    
    if comp_type:
        query = query.filter_by(type=comp_type)
    if is_active is not None:
        query = query.filter_by(is_active=is_active)
    
    components = query.order_by(SalaryComponent.sequence_order).all()
    
    return jsonify({
        'components': [c.to_dict() for c in components]
    }), 200


@salary_component_bp.route('/<int:component_id>', methods=['GET'])
@jwt_required()
def get_component(component_id):
    component = SalaryComponent.query.get(component_id)
    if not component:
        return jsonify({'error': 'Component not found'}), 404
    
    return jsonify({'component': component.to_dict()}), 200


@salary_component_bp.route('', methods=['POST'])
@jwt_required()
def create_component():
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    required = ['name', 'code', 'type', 'formula']
    for field in required:
        if not data.get(field):
            return jsonify({'error': f'{field} is required'}), 400
    
    if data['type'] not in ['earning', 'deduction']:
        return jsonify({'error': 'Type must be earning or deduction'}), 400
    
    existing = SalaryComponent.query.filter_by(
        company_id=data.get('company_id', 1),
        code=data['code']
    ).first()
    
    if existing:
        return jsonify({'error': 'Component code already exists'}), 400
    
    is_valid, error = formula_engine.validate_formula(data['formula'])
    if not is_valid:
        return jsonify({'error': f'Invalid formula: {error}'}), 400
    
    dependencies = formula_engine.detect_dependencies(data['formula'])
    
    component = SalaryComponent(
        company_id=data.get('company_id', 1),
        name=data['name'],
        code=data['code'],
        type=data['type'],
        category=data.get('category'),
        formula=data['formula'],
        sequence_order=data.get('sequence_order', 0),
        is_mandatory=data.get('is_mandatory', False),
        is_active=data.get('is_active', True),
        effective_from=data.get('effective_from', datetime.utcnow().date()),
        description=data.get('description')
    )
    
    db.session.add(component)
    db.session.flush()
    
    known_vars = {'CTC', 'GROSS', 'DAYS_WORKED', 'DAYS_IN_MONTH', 'state', 'ANNUAL_GROSS', 
                  'regime', 'LOAN_EMI', 'TOTAL_DEDUCTIONS', 'TOTAL_EARNINGS', 'NET'}
    
    for dep_code in dependencies:
        if dep_code not in known_vars:
            dep_component = SalaryComponent.query.filter_by(
                company_id=data.get('company_id', 1),
                code=dep_code
            ).first()
            
            if dep_component:
                dependency = SalaryComponentDependency(
                    component_id=component.id,
                    depends_on_component_id=dep_component.id
                )
                db.session.add(dependency)
    
    db.session.commit()
    
    audit_log('SALARY_COMPONENT_CREATE', 'salary_component', component.id, new_values=component.to_dict())
    
    return jsonify({
        'message': 'Salary component created successfully',
        'component': component.to_dict()
    }), 201


@salary_component_bp.route('/<int:component_id>', methods=['PUT'])
@jwt_required()
def update_component(component_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    component = SalaryComponent.query.get(component_id)
    if not component:
        return jsonify({'error': 'Component not found'}), 404
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    old_values = component.to_dict()
    
    if 'formula' in data and data['formula'] != component.formula:
        is_valid, error = formula_engine.validate_formula(data['formula'])
        if not is_valid:
            return jsonify({'error': f'Invalid formula: {error}'}), 400
        
        history = SalaryComponentHistory(
            component_id=component_id,
            old_formula=component.formula,
            new_formula=data['formula'],
            changed_by=identity['user_id']
        )
        db.session.add(history)
        
        SalaryComponentDependency.query.filter_by(component_id=component_id).delete()
        
        new_deps = formula_engine.detect_dependencies(data['formula'])
        known_vars = {'CTC', 'GROSS', 'DAYS_WORKED', 'DAYS_IN_MONTH', 'state', 'ANNUAL_GROSS', 
                      'regime', 'LOAN_EMI', 'TOTAL_DEDUCTIONS', 'TOTAL_EARNINGS', 'NET'}
        
        for dep_code in new_deps:
            if dep_code not in known_vars:
                dep_component = SalaryComponent.query.filter_by(
                    company_id=component.company_id,
                    code=dep_code
                ).first()
                
                if dep_component:
                    dependency = SalaryComponentDependency(
                        component_id=component_id,
                        depends_on_component_id=dep_component.id
                    )
                    db.session.add(dependency)
    
    updatable = ['name', 'formula', 'type', 'category', 'sequence_order', 
                 'is_mandatory', 'is_active', 'effective_from', 'effective_to', 'description']
    
    for field in updatable:
        if field in data:
            setattr(component, field, data[field])
    
    db.session.commit()
    
    audit_log('SALARY_COMPONENT_UPDATE', 'salary_component', component_id, 
              old_values=old_values, new_values=component.to_dict())
    
    return jsonify({
        'message': 'Component updated successfully',
        'component': component.to_dict()
    }), 200


@salary_component_bp.route('/<int:component_id>', methods=['DELETE'])
@jwt_required()
def delete_component(component_id):
    identity = get_jwt_identity_dict()
    
    if identity['role'] != 'admin':
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    component = SalaryComponent.query.get(component_id)
    if not component:
        return jsonify({'error': 'Component not found'}), 404
    
    if component.is_system_defined:
        return jsonify({'error': 'System-defined components cannot be deleted'}), 400
    
    component.is_active = False
    db.session.commit()
    
    return jsonify({'message': 'Component deactivated'}), 200


@salary_component_bp.route('/validate-formula', methods=['POST'])
@jwt_required()
def validate_formula():
    data = request.get_json()
    
    if not data or not data.get('formula'):
        return jsonify({'error': 'Formula is required'}), 400
    
    is_valid, error = formula_engine.validate_formula(data['formula'])
    
    dependencies = []
    if is_valid:
        dependencies = list(formula_engine.detect_dependencies(data['formula']))
    
    return jsonify({
        'valid': is_valid,
        'error': error,
        'dependencies': dependencies
    }), 200


@salary_component_bp.route('/test-formula', methods=['POST'])
@jwt_required()
def test_formula():
    data = request.get_json()
    
    if not data or not data.get('formula') or not data.get('variables'):
        return jsonify({'error': 'Formula and variables are required'}), 400
    
    is_valid, error = formula_engine.validate_formula(data['formula'])
    if not is_valid:
        return jsonify({'valid': False, 'error': error}), 400
    
    try:
        result = formula_engine.evaluate_formula(
            formula=data['formula'],
            variables=data['variables']
        )
        return jsonify({
            'valid': True,
            'result': result,
            'formula': data['formula'],
            'variables': data['variables']
        }), 200
    except Exception as e:
        return jsonify({'valid': False, 'error': str(e)}), 400


@salary_component_bp.route('/order', methods=['GET'])
@jwt_required()
def get_execution_order():
    company_id = request.args.get('company_id', 1, type=int)
    
    components = SalaryComponent.query.filter_by(
        company_id=company_id,
        is_active=True
    ).order_by(SalaryComponent.sequence_order).all()
    
    component_list = [c.to_dict() for c in components]
    
    try:
        sorted_components = formula_engine.topological_sort(component_list)
        return jsonify({
            'order': [c['code'] for c in sorted_components],
            'components': sorted_components
        }), 200
    except ValueError as e:
        return jsonify({'error': str(e)}), 400


@salary_component_bp.route('/simulate', methods=['POST'])
@jwt_required()
def simulate_payroll():
    data = request.get_json()
    
    if not data or not data.get('ctc'):
        return jsonify({'error': 'CTC is required'}), 400
    
    company_id = data.get('company_id', 1)
    ctc = float(data['ctc'])
    state = data.get('state', 'Maharashtra')
    month = data.get('month', datetime.now().month)
    year = data.get('year', datetime.now().year)
    
    try:
        result = formula_engine.calculate_payroll(
            company_id=company_id,
            employee_id=0,
            ctc=ctc,
            month=month,
            year=year,
            state=state
        )
        
        return jsonify({
            'simulation': result,
            'input': {'ctc': ctc, 'state': state, 'month': month, 'year': year}
        }), 200
    except Exception as e:
        return jsonify({'error': str(e)}), 400
