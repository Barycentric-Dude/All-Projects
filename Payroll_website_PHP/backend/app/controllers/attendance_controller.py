from flask import Blueprint, request, jsonify
from flask_jwt_extended import jwt_required
from datetime import datetime, date
from app.extensions import db
from app.models.attendance import Attendance, Holiday
from app.models.employee import Employee
from app.services.auth_service import audit_log
from app.utils import get_jwt_identity_dict

attendance_bp = Blueprint('attendance', __name__)


@attendance_bp.route('', methods=['GET'])
@jwt_required()
def get_attendance():
    identity = get_jwt_identity_dict()
    
    page = request.args.get('page', 1, type=int)
    per_page = request.args.get('per_page', 50, type=int)
    employee_id = request.args.get('employee_id', type=int)
    start_date = request.args.get('start_date')
    end_date = request.args.get('end_date')
    status = request.args.get('status')
    
    if identity['role'] == 'employee':
        employee_id = identity.get('employee_id')
    
    query = Attendance.query
    
    if employee_id:
        query = query.filter(Attendance.employee_id == employee_id)
    if start_date:
        query = query.filter(Attendance.attendance_date >= start_date)
    if end_date:
        query = query.filter(Attendance.attendance_date <= end_date)
    if status:
        query = query.filter(Attendance.status == status)
    
    query = query.order_by(Attendance.attendance_date.desc())
    pagination = query.paginate(page=page, per_page=per_page, error_out=False)
    
    return jsonify({
        'attendance': [a.to_dict() for a in pagination.items],
        'total': pagination.total,
        'page': page,
        'per_page': per_page
    }), 200


@attendance_bp.route('', methods=['POST'])
@jwt_required()
def create_attendance():
    data = request.get_json()
    
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    if not data.get('employee_id') or not data.get('attendance_date'):
        return jsonify({'error': 'employee_id and attendance_date are required'}), 400
    
    existing = Attendance.query.filter_by(
        employee_id=data['employee_id'],
        attendance_date=data['attendance_date']
    ).first()
    
    if existing:
        return jsonify({'error': 'Attendance already recorded for this date'}), 400
    
    attendance = Attendance(
        employee_id=data['employee_id'],
        attendance_date=data['attendance_date'],
        check_in=data.get('check_in'),
        check_out=data.get('check_out'),
        status=data.get('status', 'present'),
        working_hours=data.get('working_hours', 0),
        overtime_hours=data.get('overtime_hours', 0),
        late_minutes=data.get('late_minutes', 0),
        source=data.get('source', 'manual'),
        remarks=data.get('remarks')
    )
    
    db.session.add(attendance)
    db.session.commit()
    
    audit_log('ATTENDANCE_CREATE', 'attendance', attendance.id, new_values=attendance.to_dict())
    
    return jsonify({
        'message': 'Attendance recorded successfully',
        'attendance': attendance.to_dict()
    }), 201


@attendance_bp.route('/<int:attendance_id>', methods=['PUT'])
@jwt_required()
def update_attendance(attendance_id):
    attendance = Attendance.query.get(attendance_id)
    if not attendance:
        return jsonify({'error': 'Attendance record not found'}), 404
    
    data = request.get_json()
    if not data:
        return jsonify({'error': 'Request body is required'}), 400
    
    updatable = ['check_in', 'check_out', 'status', 'working_hours', 'overtime_hours', 'late_minutes', 'remarks']
    for field in updatable:
        if field in data:
            setattr(attendance, field, data[field])
    
    db.session.commit()
    
    return jsonify({
        'message': 'Attendance updated successfully',
        'attendance': attendance.to_dict()
    }), 200


@attendance_bp.route('/bulk', methods=['POST'])
@jwt_required()
def bulk_attendance():
    data = request.get_json()
    
    if not data or 'records' not in data:
        return jsonify({'error': 'Array of attendance records is required'}), 400
    
    created = 0
    updated = 0
    errors = []
    
    for record in data['records']:
        try:
            existing = Attendance.query.filter_by(
                employee_id=record['employee_id'],
                attendance_date=record['attendance_date']
            ).first()
            
            if existing:
                existing.status = record.get('status', 'present')
                existing.check_in = record.get('check_in')
                existing.check_out = record.get('check_out')
                existing.working_hours = record.get('working_hours', 0)
                updated += 1
            else:
                attendance = Attendance(
                    employee_id=record['employee_id'],
                    attendance_date=record['attendance_date'],
                    check_in=record.get('check_in'),
                    check_out=record.get('check_out'),
                    status=record.get('status', 'present'),
                    working_hours=record.get('working_hours', 0),
                    source=record.get('source', 'api')
                )
                db.session.add(attendance)
                created += 1
        except Exception as e:
            errors.append({'record': record, 'error': str(e)})
    
    db.session.commit()
    
    return jsonify({
        'message': f'Created: {created}, Updated: {updated}',
        'errors': errors
    }), 200


@attendance_bp.route('/summary', methods=['GET'])
@jwt_required()
def attendance_summary():
    employee_id = request.args.get('employee_id', type=int)
    month = request.args.get('month', type=int)
    year = request.args.get('year', type=int)
    
    if not employee_id or not month or not year:
        return jsonify({'error': 'employee_id, month, and year are required'}), 400
    
    from datetime import date
    start_date = date(year, month, 1)
    if month == 12:
        end_date = date(year + 1, 1, 1)
    else:
        end_date = date(year, month + 1, 1)
    
    records = Attendance.query.filter(
        Attendance.employee_id == employee_id,
        Attendance.attendance_date >= start_date,
        Attendance.attendance_date < end_date
    ).all()
    
    summary = {
        'present': 0, 'absent': 0, 'half_day': 0, 'late': 0,
        'on_leave': 0, 'holiday': 0, 'week_off': 0,
        'total_working_hours': 0, 'total_overtime': 0
    }
    
    for r in records:
        summary[r.status] = summary.get(r.status, 0) + 1
        summary['total_working_hours'] += float(r.working_hours or 0)
        summary['total_overtime'] += float(r.overtime_hours or 0)
    
    summary['total_days'] = len(records)
    
    return jsonify({'summary': summary}), 200


@attendance_bp.route('/holidays', methods=['GET'])
@jwt_required()
def get_holidays():
    company_id = request.args.get('company_id', 1, type=int)
    year = request.args.get('year', datetime.now().year, type=int)
    
    from datetime import date
    start_date = date(year, 1, 1)
    end_date = date(year, 12, 31)
    
    holidays = Holiday.query.filter(
        Holiday.company_id == company_id,
        Holiday.holiday_date >= start_date,
        Holiday.holiday_date <= end_date
    ).order_by(Holiday.holiday_date).all()
    
    return jsonify({'holidays': [h.to_dict() for h in holidays]}), 200


@attendance_bp.route('/holidays', methods=['POST'])
@jwt_required()
def create_holiday():
    identity = get_jwt_identity_dict()
    
    if identity['role'] not in ['admin', 'hr_manager']:
        return jsonify({'error': 'Insufficient permissions'}), 403
    
    data = request.get_json()
    
    if not data or not data.get('name') or not data.get('holiday_date'):
        return jsonify({'error': 'name and holiday_date are required'}), 400
    
    from datetime import datetime
    holiday_date = datetime.strptime(data['holiday_date'], '%Y-%m-%d').date()
    
    holiday = Holiday(
        company_id=data.get('company_id', 1),
        name=data['name'],
        holiday_date=holiday_date,
        holiday_type=data.get('holiday_type', 'national'),
        description=data.get('description')
    )
    
    db.session.add(holiday)
    db.session.commit()
    
    audit_log('HOLIDAY_CREATE', 'holiday', holiday.id, new_values=holiday.to_dict())
    
    return jsonify({
        'message': 'Holiday created successfully',
        'holiday': holiday.to_dict()
    }), 201


@attendance_bp.route('/grid', methods=['GET'])
@jwt_required()
def attendance_grid():
    identity = get_jwt_identity_dict()
    
    if identity['role'] == 'employee':
        return jsonify({'error': 'Access denied'}), 403
    
    month = request.args.get('month', type=int)
    year = request.args.get('year', type=int)
    
    if not month or not year:
        return jsonify({'error': 'month and year are required'}), 400
    
    from calendar import monthrange
    from datetime import date as date_type
    
    days_in_month = monthrange(year, month)[1]
    start_date = date_type(year, month, 1)
    if month == 12:
        end_date = date_type(year + 1, 1, 1)
    else:
        end_date = date_type(year, month + 1, 1)
    
    employees = Employee.query.filter(
        Employee.status.in_(['active', 'inactive'])
    ).order_by(Employee.employee_code).all()
    
    attendance_records = Attendance.query.filter(
        Attendance.attendance_date >= start_date,
        Attendance.attendance_date < end_date
    ).all()
    
    attendance_map = {}
    for record in attendance_records:
        key = (record.employee_id, record.attendance_date.day)
        attendance_map[key] = record.to_dict()
    
    result = {
        'employees': [],
        'days_in_month': days_in_month,
        'month': month,
        'year': year,
        'holidays': [],
        'weekends': []
    }
    
    for emp in employees:
        emp_data = {
            'employee_id': emp.id,
            'employee_code': emp.employee_code,
            'name': f"{emp.first_name} {emp.last_name}" if emp.last_name else emp.first_name,
            'department': emp.department.name if emp.department else None,
            'days': {}
        }
        
        for day in range(1, days_in_month + 1):
            current_date = date_type(year, month, day)
            weekday = current_date.weekday()
            
            if weekday >= 5:
                result['weekends'].append(day)
            
            key = (emp.id, day)
            if key in attendance_map:
                emp_data['days'][day] = attendance_map[key]
            else:
                emp_data['days'][day] = None
        
        result['employees'].append(emp_data)
    
    holidays = Holiday.query.filter(
        Holiday.holiday_date >= start_date,
        Holiday.holiday_date < end_date
    ).all()
    result['holidays'] = [{'day': h.holiday_date.day, 'name': h.name} for h in holidays]
    
    return jsonify(result), 200


@attendance_bp.route('/grid', methods=['POST'])
@jwt_required()
def save_attendance_grid():
    identity = get_jwt_identity_dict()
    
    if identity['role'] == 'employee':
        return jsonify({'error': 'Access denied'}), 403
    
    data = request.get_json()
    
    if not data or 'entries' not in data:
        return jsonify({'error': 'entries array is required'}), 400
    
    month = data.get('month')
    year = data.get('year')
    
    if not month or not year:
        return jsonify({'error': 'month and year are required'}), 400
    
    from datetime import date as date_type
    
    created = 0
    updated = 0
    deleted = 0
    errors = []
    
    status_map = {
        'present': 'present',
        'absent': 'absent',
        'half_day': 'half_day',
    }
    
    for entry in data['entries']:
        try:
            employee_id = entry.get('employee_id')
            day = entry.get('day')
            status = entry.get('status')
            
            if not employee_id or not day:
                continue
            
            attendance_date = date_type(year, month, day)
            
            existing = Attendance.query.filter_by(
                employee_id=employee_id,
                attendance_date=attendance_date
            ).first()
            
            if status == '' or status is None:
                if existing:
                    db.session.delete(existing)
                    deleted += 1
                continue
            
            if existing:
                existing.status = status_map.get(status, 'present')
                existing.source = 'manual'
                if status == 'half_day':
                    existing.working_hours = 4.0
                elif status == 'present':
                    existing.working_hours = 8.0
                else:
                    existing.working_hours = 0.0
                updated += 1
            else:
                if status == 'half_day':
                    working_hours = 4.0
                elif status == 'present':
                    working_hours = 8.0
                else:
                    working_hours = 0.0
                
                attendance = Attendance(
                    employee_id=employee_id,
                    attendance_date=attendance_date,
                    status=status_map.get(status, 'present'),
                    working_hours=working_hours,
                    source='manual'
                )
                db.session.add(attendance)
                created += 1
        except Exception as e:
            errors.append({'entry': entry, 'error': str(e)})
    
    db.session.commit()
    
    audit_log('ATTENDANCE_GRID_SAVE', 'attendance', 
              new_values={'month': month, 'year': year, 'created': created, 'updated': updated, 'deleted': deleted})
    
    return jsonify({
        'message': f'Created: {created}, Updated: {updated}, Deleted: {deleted}',
        'created': created,
        'updated': updated,
        'deleted': deleted,
        'errors': errors
    }), 200


@attendance_bp.route('/biometric', methods=['POST'])
@jwt_required()
def biometric_checkin():
    data = request.get_json()
    
    if not data or not data.get('employee_code') or not data.get('timestamp'):
        return jsonify({'error': 'employee_code and timestamp are required'}), 400
    
    employee = Employee.query.filter_by(employee_code=data['employee_code']).first()
    if not employee:
        return jsonify({'error': 'Employee not found'}), 404
    
    timestamp = datetime.fromisoformat(data['timestamp'])
    attendance_date = timestamp.date()
    check_time = timestamp.time()
    
    attendance = Attendance.query.filter_by(
        employee_id=employee.id,
        attendance_date=attendance_date
    ).first()
    
    if not attendance:
        attendance = Attendance(
            employee_id=employee.id,
            attendance_date=attendance_date,
            check_in=check_time,
            status='present',
            source='biometric'
        )
        db.session.add(attendance)
    elif not attendance.check_out:
        attendance.check_out = check_time
        if attendance.check_in:
            from datetime import datetime as dt
            check_in_dt = dt.combine(attendance_date, attendance.check_in)
            check_out_dt = dt.combine(attendance_date, check_time)
            diff = (check_out_dt - check_in_dt).total_seconds() / 3600
            attendance.working_hours = round(diff, 2)
    else:
        return jsonify({'error': 'Already checked out for the day'}), 400
    
    db.session.commit()
    
    return jsonify({
        'message': 'Biometric attendance recorded',
        'attendance': attendance.to_dict()
    }), 200
