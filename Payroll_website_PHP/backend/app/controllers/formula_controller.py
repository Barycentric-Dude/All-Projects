from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required, get_jwt_identity
from app.services.formula_engine import formula_engine

formula_bp = Blueprint('formula', __name__)


@formula_bp.route('/validate', methods=['POST'])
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


@formula_bp.route('/test', methods=['POST'])
@jwt_required()
def test_formula():
    data = request.get_json()
    
    if not data or not data.get('formula'):
        return jsonify({'error': 'Formula is required'}), 400
    
    variables = data.get('variables', {})
    
    try:
        result = formula_engine.evaluate_formula(
            formula=data['formula'],
            variables=variables
        )
        return jsonify({
            'success': True,
            'result': result,
            'formula': data['formula'],
            'variables': variables
        }), 200
    except Exception as e:
        return jsonify({
            'success': False,
            'error': str(e)
        }), 400


@formula_bp.route('/variables', methods=['GET'])
@jwt_required()
def get_available_variables():
    variables = {
        'CTC': 'Cost to Company (monthly)',
        'GROSS': 'Gross Salary',
        'BASIC': 'Basic Salary',
        'HRA': 'House Rent Allowance',
        'DAYS_WORKED': 'Number of working days in the month',
        'DAYS_IN_MONTH': 'Total days in the month',
        'state': 'Employee state (for PT calculation)',
        'TOTAL_EARNINGS': 'Sum of all earnings',
        'TOTAL_DEDUCTIONS': 'Sum of all deductions',
        'NET': 'Net Salary',
        'ANNUAL_GROSS': 'Annual gross salary',
        'regime': 'Tax regime (old/new)',
        'LOAN_EMI': 'Loan EMI amount'
    }
    
    functions = {
        'MIN(a, b)': 'Returns the smaller of a and b',
        'MAX(a, b)': 'Returns the larger of a and b',
        'ROUND(x)': 'Rounds x to nearest integer',
        'ABS(x)': 'Returns absolute value of x',
        'FLOOR(x)': 'Rounds x down to nearest integer',
        'CEIL(x)': 'Rounds x up to nearest integer',
        'IF(condition, true_val, false_val)': 'Conditional expression'
    }
    
    return jsonify({
        'variables': variables,
        'functions': functions,
        'operators': ['+', '-', '*', '/', '%'],
        'comparison': ['==', '!=', '<', '>', '<=', '>='],
        'logical': ['&& (AND)', '|| (OR)']
    }), 200


@formula_bp.route('/simulate', methods=['POST'])
@jwt_required()
def simulate():
    data = request.get_json()
    
    if not data or not data.get('ctc'):
        return jsonify({'error': 'CTC is required'}), 400
    
    company_id = data.get('company_id', 1)
    ctc = float(data['ctc'])
    state = data.get('state', 'Maharashtra')
    month = data.get('month', 1)
    year = data.get('year', 2024)
    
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
            'success': True,
            'simulation': result,
            'input': {
                'ctc': ctc,
                'annual_ctc': ctc * 12,
                'state': state,
                'month': month,
                'year': year
            }
        }), 200
    except Exception as e:
        return jsonify({
            'success': False,
            'error': str(e)
        }), 400
