from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from app.extensions import db
from app.models.company import Company, Location
from app.services.auth_service import audit_log

company_bp = Blueprint('companies', __name__)


@company_bp.route('', methods=['GET'])
@jwt_required()
def get_companies():
    companies = Company.query.filter_by(is_active=True).all()
    return jsonify({'companies': [c.to_dict() for c in companies]}), 200


@company_bp.route('/<int:company_id>', methods=['GET'])
@jwt_required()
def get_company(company_id):
    company = Company.query.get(company_id)
    if not company:
        return jsonify({'error': 'Company not found'}), 404
    
    return jsonify({'company': company.to_dict()}), 200


@company_bp.route('', methods=['POST'])
@jwt_required()
def create_company():
    data = request.get_json()
    
    if not data or not data.get('name'):
        return jsonify({'error': 'Company name is required'}), 400
    
    company = Company(
        name=data['name'],
        pan=data.get('pan'),
        tan=data.get('tan'),
        gstin=data.get('gstin'),
        address=data.get('address'),
        city=data.get('city'),
        state=data.get('state'),
        pincode=data.get('pincode'),
        phone=data.get('phone'),
        email=data.get('email')
    )
    
    db.session.add(company)
    db.session.commit()
    
    return jsonify({
        'message': 'Company created successfully',
        'company': company.to_dict()
    }), 201


@company_bp.route('/<int:company_id>', methods=['PUT'])
@jwt_required()
def update_company(company_id):
    company = Company.query.get(company_id)
    if not company:
        return jsonify({'error': 'Company not found'}), 404
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    updatable = ['name', 'pan', 'tan', 'gstin', 'address', 'city', 'state', 
                 'pincode', 'phone', 'email', 'is_active']
    
    for field in updatable:
        if field in data:
            setattr(company, field, data[field])
    
    db.session.commit()
    
    return jsonify({
        'message': 'Company updated successfully',
        'company': company.to_dict()
    }), 200


@company_bp.route('/<int:company_id>/locations', methods=['GET'])
@jwt_required()
def get_locations(company_id):
    locations = Location.query.filter_by(company_id=company_id, is_active=True).all()
    return jsonify({'locations': [l.to_dict() for l in locations]}), 200


@company_bp.route('/<int:company_id>/locations', methods=['POST'])
@jwt_required()
def create_location(company_id):
    data = request.get_json()
    
    if not data or not data.get('name'):
        return jsonify({'error': 'Location name is required'}), 400
    
    location = Location(
        company_id=company_id,
        name=data['name'],
        address=data.get('address'),
        city=data.get('city'),
        state=data.get('state'),
        pincode=data.get('pincode'),
        pf_registration=data.get('pf_registration'),
        esi_registration=data.get('esi_registration'),
        pt_registration=data.get('pt_registration')
    )
    
    db.session.add(location)
    db.session.commit()
    
    return jsonify({
        'message': 'Location created successfully',
        'location': location.to_dict()
    }), 201
