# PayCorp - Payroll Management System

A full-stack, scalable, and modular payroll management system designed for small to mid-sized enterprises in India. Built with Flask, MySQL, and Tailwind CSS.

## Features

- **Employee Management** - Add/Edit/Delete employees with complete profile, PAN, Aadhaar, bank details, and CTC breakup
- **Attendance & Leave Management** - Daily attendance tracking, leave types (CL, PL, SL), approval workflow, biometric API integration
- **Dynamic Formula Engine** - Configurable salary components with formula-driven calculations (no hardcoding)
- **Payroll Processing** - Monthly payroll run with auto-calculation of net salary
- **Statutory Compliance (India)** - PF, ESI, PT, TDS calculations with Form 16 and Challan reports
- **Payslip Generation** - Monthly PDF payslips, download via employee portal
- **Employee Self-Service (ESS)** - View payslips, submit investment declarations, apply leave, view tax summary
- **Reimbursements & Expenses** - Claim submission with approval workflow
- **Reports & Analytics** - Payroll summary, department-wise cost, tax reports, yearly salary register
- **Multi-company Support** - Handle multiple companies and locations
- **Role-based Access** - Admin, HR Manager, Employee roles
- **Audit Logs** - Complete audit trail for all operations
- **Docker-ready** - Easy deployment with docker-compose

## Tech Stack

| Component | Technology |
|-----------|------------|
| Backend | Python 3.11, Flask 3.0 |
| Database | MySQL 8.0 |
| ORM | SQLAlchemy 2.0 |
| Authentication | JWT (Flask-JWT-Extended) |
| Frontend | HTML5, Tailwind CSS, Vanilla JavaScript |
| PDF Generation | ReportLab |
| Deployment | Docker, Docker Compose |

## Quick Start (Docker)

```bash
# 1. Clone the repository
git clone <repo-url>
cd Payroll_website

# 2. Copy environment file
cp .env.example .env

# 3. Start with Docker Compose
docker-compose up -d

# 4. Access the application
# Frontend: http://localhost:5000
# API: http://localhost:5000/api

# 5. Default credentials
# Admin: admin / Password@123
# HR: hr.manager / Password@123
```

## Manual Setup

### Prerequisites
- Python 3.11+
- MySQL 8.0+
- pip

### Backend Setup

```bash
# 1. Create virtual environment
python -m venv venv
source venv/bin/activate  # On Windows: venv\Scripts\activate

# 2. Install dependencies
pip install -r backend/requirements.txt

# 3. Configure environment
cp .env.example .env
# Edit .env with your database credentials

# 4. Initialize database
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql

# 5. Run the application
cd backend
python run.py
```

### Access Points

| URL | Description |
|-----|-------------|
| http://localhost:5000 | Login Page |
| http://localhost:5000/dashboard | Admin/HR Dashboard |
| http://localhost:5000/employees | Employee Management |
| http://localhost:5000/payroll | Payroll Processing |
| http://localhost:5000/formula-designer | Salary Formula Designer |
| http://localhost:5000/attendance | Attendance Management |
| http://localhost:5000/leaves | Leave Management |
| http://localhost:5000/reimbursements | Reimbursements |
| http://localhost:5000/reports | Reports & Analytics |
| http://localhost:5000/my-payslips | Employee Payslips |
| http://localhost:5000/my-profile | Employee Profile |

## API Documentation

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/signup` | Register new user |
| POST | `/api/auth/signin` | Login |
| POST | `/api/auth/refresh` | Refresh access token |
| GET | `/api/auth/me` | Get current user |
| POST | `/api/auth/change-password` | Change password |

### Employees

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employees` | List all employees |
| GET | `/api/employees/<id>` | Get employee details |
| POST | `/api/employees` | Create employee |
| PUT | `/api/employees/<id>` | Update employee |
| DELETE | `/api/employees/<id>` | Delete employee |
| GET | `/api/employees/departments` | List departments |
| GET | `/api/employees/designations` | List designations |
| GET | `/api/employees/locations` | List locations |

### Salary Components (Formula Engine)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/salary-components` | List components |
| POST | `/api/salary-components` | Create component |
| PUT | `/api/salary-components/<id>` | Update component |
| DELETE | `/api/salary-components/<id>` | Deactivate component |
| POST | `/api/salary-components/validate-formula` | Validate formula |
| POST | `/api/salary-components/test-formula` | Test formula |
| GET | `/api/salary-components/order` | Get execution order |
| POST | `/api/salary-components/simulate` | Simulate payroll |

### Formula Engine

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/formula/validate` | Validate formula syntax |
| POST | `/api/formula/test` | Test formula with variables |
| GET | `/api/formula/variables` | Get available variables |
| POST | `/api/formula/simulate` | Simulate full payroll calculation |

### Payroll

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/payroll/runs` | List payroll runs |
| POST | `/api/payroll/runs` | Create payroll run |
| POST | `/api/payroll/run/<id>/process` | Process payroll |
| GET | `/api/payroll/run/<id>/records` | Get payroll records |
| POST | `/api/payroll/run/<id>/lock` | Lock payroll |
| POST | `/api/payroll/run/<id>/generate-payslips` | Generate PDF payslips |

### Payslips

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/payslips` | List payslips |
| GET | `/api/payslips/<id>` | Get payslip details |
| GET | `/api/payslips/<id>/download` | Download PDF |

### Attendance

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/attendance` | List attendance records |
| POST | `/api/attendance` | Record attendance |
| POST | `/api/attendance/bulk` | Bulk attendance upload |
| GET | `/api/attendance/summary` | Get attendance summary |
| GET | `/api/attendance/holidays` | List holidays |
| POST | `/api/attendance/biometric` | Biometric check-in |

### Leave Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/leaves/types` | List leave types |
| GET | `/api/leaves/balance` | Get leave balance |
| GET | `/api/leaves` | List leaves |
| POST | `/api/leaves/apply` | Apply for leave |
| POST | `/api/leaves/<id>/approve` | Approve leave |
| POST | `/api/leaves/<id>/reject` | Reject leave |
| POST | `/api/leaves/allocations` | Allocate leaves |

### Reimbursements

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/reimbursements/types` | List types |
| GET | `/api/reimbursements` | List reimbursements |
| POST | `/api/reimbursements/claim` | Submit claim |
| POST | `/api/reimbursements/<id>/approve` | Approve claim |
| POST | `/api/reimbursements/<id>/reject` | Reject claim |

### Reports

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/reports/payroll-summary` | Payroll summary |
| GET | `/api/reports/department-cost` | Department-wise cost |
| GET | `/api/reports/tax-summary` | Tax summary |
| GET | `/api/reports/salary-register` | Yearly salary register |
| GET | `/api/reports/component-breakdown` | Component breakdown |
| GET | `/api/reports/leave-summary` | Leave summary |

### Dashboard

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/dashboard/stats` | Dashboard statistics |
| GET | `/api/dashboard/recent-activity` | Recent activity |
| GET | `/api/dashboard/charts/payroll-trend` | Payroll trend data |

## Formula Engine

The dynamic formula engine allows admins to define salary components using formulas instead of hardcoding logic.

### Supported Syntax

```
Arithmetic: +, -, *, /, %
Functions:
  MIN(x, y)     - Returns minimum
  MAX(x, y)     - Returns maximum
  ROUND(x)      - Rounds to nearest integer
  IF(cond, t, f) - Conditional expression

Variables:
  CTC, BASIC, HRA, GROSS, DAYS_WORKED, state, etc.
```

### Sample Formulas

```python
# Basic Salary (40% of CTC)
BASIC = CTC * 0.40

# HRA (50% of Basic)
HRA = BASIC * 0.50

# Provident Fund (capped at Rs. 1800)
PF = MIN(BASIC * 0.12, 1800)

# ESI (only if gross < 21000)
ESI = IF(GROSS < 21000, GROSS * 0.0075, 0)

# Professional Tax (Maharashtra)
PT = IF(state == "Maharashtra", IF(GROSS > 10000, 200, 0), 0)
```

### Formula Execution Flow

1. Load all active salary components
2. Sort by dependency order (topological sort)
3. Evaluate formulas sequentially
4. Store computed values
5. Handle circular dependency errors

## Database Schema

### Core Tables
- `companies` - Multi-company support
- `locations` - Office locations with statutory registrations
- `users` - Authentication and role management
- `employees` - Employee profiles and details
- `departments` / `designations` - Org structure

### Payroll Tables
- `salary_components` - Configurable salary components with formulas
- `salary_component_dependencies` - Component dependency graph
- `employee_salary_structure` - Employee-specific overrides
- `payroll_runs` - Monthly payroll batches
- `payroll_records` - Individual employee payroll records
- `payroll_component_values` - Computed component values
- `payslips` - Generated PDF payslips

### Compliance Tables
- `pf_rates` - Provident Fund rates
- `esi_rates` - ESI rates
- `pt_rates` - Professional Tax slabs by state
- `tds_slabs` - Income tax slabs
- `tax_declarations` - Employee investment declarations
- `statutory_reports` - Generated compliance reports

### HR Tables
- `attendance` - Daily attendance records
- `holidays` - Holiday calendar
- `leave_types` - Leave categories
- `leave_allocations` - Annual leave allocation
- `leaves` - Leave applications
- `reimbursement_types` - Expense categories
- `reimbursements` - Expense claims

### Audit
- `audit_logs` - Complete audit trail
- `journal_entries` - Accounting integration

## Project Structure

```
Payroll_website/
├── backend/
│   ├── app/
│   │   ├── controllers/     # API route handlers
│   │   ├── models/          # SQLAlchemy models
│   │   ├── services/        # Business logic
│   │   │   ├── formula_engine.py   # Dynamic formula parser
│   │   │   ├── payslip_service.py  # PDF generation
│   │   │   └── auth_service.py     # Authentication
│   │   ├── middleware/      # Request middleware
│   │   ├── utils/           # Utility functions
│   │   ├── config.py        # Configuration
│   │   ├── extensions.py    # Flask extensions
│   │   └── app.py           # Application factory
│   ├── requirements.txt
│   └── run.py               # Entry point
├── frontend/
│   ├── static/
│   │   ├── css/styles.css   # Custom styles
│   │   └── js/app.js        # JavaScript utilities
│   └── templates/           # HTML templates
│       ├── auth/            # Login/Signup
│       ├── dashboard/       # Admin dashboard
│       ├── employees/       # Employee management
│       ├── payroll/         # Payroll processing
│       ├── formula/         # Formula designer
│       ├── attendance/      # Attendance
│       ├── leaves/          # Leave management
│       ├── reimbursements/  # Expense claims
│       ├── reports/         # Reports
│       └── ess/             # Employee self-service
├── database/
│   ├── schema.sql           # Database schema
│   └── seed.sql             # Sample data
├── docker-compose.yml       # Docker configuration
├── Dockerfile.backend       # Backend Docker image
├── .env.example             # Environment template
└── README.md                # This file
```

## Security

- JWT-based authentication with token refresh
- Role-based authorization (Admin, HR, Employee)
- Password hashing with bcrypt
- SQL injection prevention (parameterized queries via SQLAlchemy)
- XSS protection
- Audit logging for all sensitive operations
- CORS configuration for API access

## Indian Statutory Compliance

### Provident Fund (PF)
- Employee contribution: 12% of Basic
- Employer contribution: 12% of Basic
- Wage ceiling: Rs. 15,000/month
- EDL, Admin charges calculated automatically

### Employee State Insurance (ESI)
- Employee contribution: 0.75% of Gross
- Employer contribution: 3.25% of Gross
- Applicable if Gross < Rs. 21,000/month

### Professional Tax (PT)
- State-wise slabs configured
- Maharashtra: Rs. 200/month (for salary > Rs. 10,000)

### Tax Deducted at Source (TDS)
- Old and New regime support
- FY 2024-25 slabs configured
- Section 80C, 80D, HRA exemptions supported

## Sample Payroll Calculation

**Input:** CTC = Rs. 50,000/month

| Component | Formula | Value |
|-----------|---------|-------|
| Basic | CTC * 0.40 | Rs. 20,000 |
| HRA | Basic * 0.50 | Rs. 10,000 |
| Conveyance | Fixed | Rs. 1,600 |
| Medical | Fixed | Rs. 1,250 |
| Special | CTC - (Basic + HRA + Conv + Med) | Rs. 17,150 |
| **Gross** | | **Rs. 50,000** |
| PF | MIN(Basic * 0.12, 1800) | Rs. 1,800 |
| ESI | IF(Gross < 21000, Gross * 0.0075, 0) | Rs. 0 |
| PT | IF(state == "Maharashtra", 200, 0) | Rs. 200 |
| **Net** | Gross - Deductions | **Rs. 48,000** |

## License

This project is for educational and demonstration purposes.

## Support

For issues and feature requests, please use the repository's issue tracker.
