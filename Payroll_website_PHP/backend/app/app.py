import os
import logging
from logging.handlers import RotatingFileHandler
from flask import Flask, jsonify
from werkzeug.exceptions import HTTPException

from app.config import config_by_name
from app.extensions import db, jwt, cors, migrate


def create_app(config_name=None):
    if config_name is None:
        config_name = os.getenv('FLASK_ENV', 'development')
    
    app = Flask(__name__, 
                template_folder='../../frontend/templates',
                static_folder='../../frontend/static')
    
    app.config.from_object(config_by_name[config_name])
    
    init_extensions(app)
    init_blueprints(app)
    init_error_handlers(app)
    init_logging(app)
    init_cli(app)
    
    return app


def init_extensions(app):
    db.init_app(app)
    jwt.init_app(app)
    cors.init_app(app, resources={r"/api/*": {"origins": "*"}})
    migrate.init_app(app, db)
    
    with app.app_context():
        from app.models import user, company, employee, salary_component
        from app.models import attendance, leave, payroll, tax, reimbursement, audit
        db.create_all()


def init_blueprints(app):
    from app.controllers.auth_controller import auth_bp
    from app.controllers.employee_controller import employee_bp
    from app.controllers.attendance_controller import attendance_bp
    from app.controllers.leave_controller import leave_bp
    from app.controllers.payroll_controller import payroll_bp
    from app.controllers.salary_component_controller import salary_component_bp
    from app.controllers.payslip_controller import payslip_bp
    from app.controllers.reimbursement_controller import reimbursement_bp
    from app.controllers.report_controller import report_bp
    from app.controllers.company_controller import company_bp
    from app.controllers.dashboard_controller import dashboard_bp
    from app.controllers.formula_controller import formula_bp
    
    app.register_blueprint(auth_bp, url_prefix='/api/auth')
    app.register_blueprint(employee_bp, url_prefix='/api/employees')
    app.register_blueprint(attendance_bp, url_prefix='/api/attendance')
    app.register_blueprint(leave_bp, url_prefix='/api/leaves')
    app.register_blueprint(payroll_bp, url_prefix='/api/payroll')
    app.register_blueprint(salary_component_bp, url_prefix='/api/salary-components')
    app.register_blueprint(payslip_bp, url_prefix='/api/payslips')
    app.register_blueprint(reimbursement_bp, url_prefix='/api/reimbursements')
    app.register_blueprint(report_bp, url_prefix='/api/reports')
    app.register_blueprint(company_bp, url_prefix='/api/companies')
    app.register_blueprint(dashboard_bp, url_prefix='/api/dashboard')
    app.register_blueprint(formula_bp, url_prefix='/api/formula')
    
    @app.route('/')
    def index():
        from flask import render_template
        return render_template('auth/login.html')
    
    @app.route('/dashboard')
    def dashboard():
        from flask import render_template
        return render_template('dashboard/index.html')
    
    @app.route('/employees')
    def employees_page():
        from flask import render_template
        return render_template('employees/list.html')
    
    @app.route('/payroll')
    def payroll_page():
        from flask import render_template
        return render_template('payroll/process.html')
    
    @app.route('/formula-designer')
    def formula_designer_page():
        from flask import render_template
        return render_template('formula/designer.html')
    
    @app.route('/attendance')
    def attendance_page():
        from flask import render_template
        return render_template('attendance/index.html')
    
    @app.route('/leaves')
    def leaves_page():
        from flask import render_template
        return render_template('leaves/index.html')
    
    @app.route('/settings/leave-types')
    def leave_types_page():
        from flask import render_template
        return render_template('settings/leave_types.html')
    
    @app.route('/settings/user-logins')
    def user_logins_page():
        from flask import render_template
        return render_template('settings/user_logins.html')
    
    @app.route('/reimbursements')
    def reimbursements_page():
        from flask import render_template
        return render_template('reimbursements/index.html')
    
    @app.route('/reports')
    def reports_page():
        from flask import render_template
        return render_template('reports/index.html')
    
    @app.route('/my-payslips')
    def my_payslips_page():
        from flask import render_template
        return render_template('ess/payslips.html')
    
    @app.route('/my-profile')
    def my_profile_page():
        from flask import render_template
        return render_template('ess/profile.html')


def init_error_handlers(app):
    @app.errorhandler(400)
    def bad_request(error):
        return jsonify({'error': 'Bad Request', 'message': str(error)}), 400
    
    @app.errorhandler(401)
    def unauthorized(error):
        return jsonify({'error': 'Unauthorized', 'message': 'Authentication required'}), 401
    
    @app.errorhandler(403)
    def forbidden(error):
        return jsonify({'error': 'Forbidden', 'message': 'You do not have permission'}), 403
    
    @app.errorhandler(404)
    def not_found(error):
        return jsonify({'error': 'Not Found', 'message': 'Resource not found'}), 404
    
    @app.errorhandler(500)
    def internal_error(error):
        db.session.rollback()
        return jsonify({'error': 'Internal Server Error', 'message': 'An unexpected error occurred'}), 500
    
    @app.errorhandler(HTTPException)
    def handle_http_exception(error):
        response = jsonify({
            'error': error.name,
            'message': error.description
        })
        response.status_code = error.code
        return response


def init_logging(app):
    if not app.debug:
        if not os.path.exists('logs'):
            os.makedirs('logs')
        file_handler = RotatingFileHandler(
            app.config.get('LOG_FILE', 'logs/app.log'),
            maxBytes=10240000,
            backupCount=10
        )
        file_handler.setFormatter(logging.Formatter(
            '%(asctime)s %(levelname)s: %(message)s [in %(pathname)s:%(lineno)d]'
        ))
        file_handler.setLevel(logging.INFO)
        app.logger.addHandler(file_handler)
        app.logger.setLevel(logging.INFO)
        app.logger.info('Payroll Management System startup')


def init_cli(app):
    @app.cli.command('init-db')
    def init_db():
        from app.models import user, company, employee, salary_component
        from app.models import attendance, leave, payroll, tax, reimbursement, audit
        db.create_all()
        print('Database tables created successfully.')
    
    @app.cli.command('seed-db')
    def seed_db():
        import subprocess
        result = subprocess.run(
            ['mysql', '-u', 'payroll_user', '-ppayroll_secure_password', 'payroll_db'],
            input=open('database/seed.sql', 'r').read(),
            text=True,
            capture_output=True
        )
        if result.returncode == 0:
            print('Database seeded successfully.')
        else:
            print(f'Error seeding database: {result.stderr}')
