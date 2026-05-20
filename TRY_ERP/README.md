# TRY ERP - Multi Legal Entity Accounting System

A **corporate-grade web-based accounting ERP system** built with HTML5, PHP 8+, and MySQL 8+ using the MVC pattern. Supports unlimited legal entities, multi-currency, multi-dimensional accounting, voucher-based transactions, financial reporting, role-based access, and audit trails.

---

## Quick Start

### 1. Prerequisites
- PHP 8.0+ (`C:\php\php.exe`)
- MySQL 8.0+ (running on `127.0.0.1:3306`)
- IIS Express or any web server with PHP support

### 2. Database Installation
Choose ONE method:

**Option A — PHP Script (recommended):**
```
php install.php
```
Prompts for MySQL credentials and creates everything automatically.

**Option B — Direct SQL Import:**
```
mysql -u root -p < database/full-install.sql
```
Creates the database, schema, seed data, current fiscal year, and sample data in one shot.

### 3. Configure `.env`
Update `C:\TRY_ERP\.env` with your MySQL credentials.

### 4. Start the Application
Double-click `start.bat` or run:
```
start.bat
```
The application launches at **http://localhost:9876**

### 5. Default Login
| Username | Password | Role |
|----------|----------|------|
| `admin` | `Admin@123` | Super Admin |

---

## System Architecture

```
TRY_ERP/
├── index.php                         # Entry point (front controller)
├── .env                              # Environment configuration
├── web.config                        # IIS URL rewrite rules
├── start.bat                         # One-click server launcher
│
├── config/                           # Configuration files
│   ├── app.php                       # App settings
│   ├── database.php                  # Database connection
│   ├── constants.php                 # Path constants
│   └── permissions.php               # Permission definitions
│
├── database/
│   ├── schema.sql                    # Full database schema (35+ tables)
│   ├── seed.sql                      # Sample and master data
│   └── migrations/                   # Incremental schema changes
│
├── app/
│   ├── Core/                         # MVC Framework
│   │   ├── App.php                   # Bootstrap
│   │   ├── Router.php                # URL routing
│   │   ├── Controller.php            # Base controller
│   │   ├── Model.php                 # Base model (CRUD, pagination)
│   │   ├── Database.php              # PDO wrapper
│   │   ├── View.php                  # Template engine
│   │   ├── Auth.php                  # Authentication handler
│   │   ├── Security.php              # CSRF, hashing, XSS
│   │   ├── Session.php               # Session management
│   │   └── Validator.php             # Input validation
│   │
│   ├── Controllers/                  # Application controllers
│   │   ├── AuthController.php        # Login, logout, password reset
│   │   ├── DashboardController.php   # KPI dashboard
│   │   ├── UserController.php        # User CRUD + role assignment
│   │   ├── RoleController.php        # Role CRUD + permission mapping
│   │   ├── EntityController.php      # Multi-legal entity management
│   │   ├── AccountController.php     # Chart of accounts
│   │   ├── VoucherController.php     # Voucher entry, post, reverse
│   │   ├── CustomerController.php    # Customer master
│   │   ├── VendorController.php      # Vendor master
│   │   ├── DimensionController.php   # Multi-dimensional setup
│   │   ├── ReportController.php      # Financial reports
│   │   └── SettingController.php     # System settings
│   │
│   ├── Middleware/
│   │   ├── AuthMiddleware.php        # Session authentication
│   │   ├── RoleMiddleware.php        # Role-based access
│   │   ├── EntityMiddleware.php      # Entity context
│   │   ├── PermissionMiddleware.php  # Permission check
│   │   └── CsrfMiddleware.php        # CSRF protection
│   │
│   ├── Services/                     # Business logic layer
│   │   ├── AccountingService.php     # Core posting engine
│   │   ├── VoucherService.php        # Voucher logic
│   │   ├── TaxService.php            # Tax calculation
│   │   ├── ReportService.php         # Financial reports
│   │   └── AuditService.php          # Audit trail
│   │
│   └── Helpers/
│       ├── Functions.php             # Global helpers
│       └── FormatHelper.php          # Formatting utilities
│
├── routes/
│   └── web.php                       # All application routes
│
├── public/
│   ├── assets/
│   │   ├── css/app.css               # Application styles
│   │   └── js/app.js                 # Application scripts
│   └── uploads/                      # File uploads
│
├── api/
│   ├── index.php                     # REST API entry point
│   └── .htaccess
│
├── resources/views/
│   ├── layouts/                      # Main and login layouts
│   ├── auth/                         # Login, forgot/reset password
│   ├── dashboard/                    # KPI dashboard
│   ├── entities/                     # Legal entity CRUD
│   ├── accounts/                     # Chart of accounts
│   ├── vouchers/                     # Voucher entry and view
│   ├── customers/                    # Customer management
│   ├── vendors/                      # Vendor management
│   ├── reports/                      # Financial reports
│   ├── settings/                     # Users, roles, dimensions
│   └── partials/                     # Sidebar, header, alerts
│
├── storage/
│   ├── logs/                         # Application logs
│   └── sessions/                     # PHP session files
│
└── README.md                         # This file
```

---

## Database Schema (35+ Tables)

### Core
| Table | Description |
|-------|-------------|
| `users` | System users with login credentials |
| `roles` | Role definitions (Super Admin, Accountant, etc.) |
| `permissions` | Granular permission slugs |
| `role_permissions` | Many-to-many role-permission mapping |
| `user_roles` | User role assignments (per entity) |
| `login_audit` | Login attempt history |

### Multi-Entity
| Table | Description |
|-------|-------------|
| `legal_entities` | Company/legal entity master |
| `fiscal_years` | Per-entity fiscal year definitions |
| `accounting_periods` | Monthly periods with lock/unlock |

### Chart of Accounts
| Table | Description |
|-------|-------------|
| `account_types` | Asset, Liability, Equity, Income, Expense |
| `chart_of_accounts` | Hierarchical ledger with parent-child |
| `account_balances` | Materialized running balances per period |

### Vouchers & Ledger
| Table | Description |
|-------|-------------|
| `voucher_types` | JV, PV, RV, CV, Purchase, Sales, CN, DN |
| `voucher_sequences` | Auto-numbering per entity/type/year |
| `vouchers` | Transaction headers |
| `voucher_lines` | Debit/credit lines with dimensions |
| `voucher_line_dimensions` | Per-line dimension values |
| `ledger_entries` | Immutable ledger postings |

### Dimensions
| Table | Description |
|-------|-------------|
| `dimensions` | Department, Cost Center, Project, etc. |
| `dimension_values` | Dimension member values |
| `entity_dimensions` | Per-entity dimension configuration |

### Subledgers
| Table | Description |
|-------|-------------|
| `customers` | Customer master with GST, credit limit |
| `customer_groups` | Customer grouping |
| `vendors` | Vendor master with GST, payment terms |
| `vendor_groups` | Vendor grouping |

### Tax Engine
| Table | Description |
|-------|-------------|
| `tax_rates` | GST/VAT rate definitions |
| `tax_groups` | Tax group combinations |
| `tax_group_mappings` | Group-to-rate mapping |
| `hsn_sac_codes` | HSN/SAC code master |

### Banking
| Table | Description |
|-------|-------------|
| `banks` | Bank account master |
| `bank_reconciliation` | Bank reconciliation entries |

### Advanced
| Table | Description |
|-------|-------------|
| `audit_logs` | Immutable audit trail |
| `approval_workflows` | Approval workflow definitions |
| `approval_steps` | Multi-level approval steps |
| `approval_requests` | Pending approval requests |
| `budgets` | Budget headers |
| `budget_lines` | Monthly budget amounts per account |
| `budget_dimensions` | Budget dimension mapping |
| `documents` | File upload management |
| `notifications` | In-app notifications |
| `period_closings` | Fiscal year closing records |
| `intercompany_transactions` | Inter-entity accounting |

---

## Features

### Multi Legal Entity
- Unlimited companies/legal entities
- Separate books per entity
- Entity-wise and consolidated reports
- Inter-company accounting
- Per-entity fiscal years and periods
- Shared or separate chart of accounts

### User Management & Security
- 6 default roles: Super Admin, Finance Admin, Accountant, Auditor, Viewer, Approver
- 40+ granular permissions
- BCrypt password hashing (cost 12)
- CSRF token protection on all forms
- SQL injection prevention (prepared statements)
- Session-based authentication
- Login audit trail with IP logging
- Role-based menu rendering

### Chart of Accounts
- Hierarchical parent-child structure
- 5 account types: Assets, Liabilities, Equity, Income, Expenses
- Control accounts (non-posting) and posting accounts
- Cash/Bank account flags
- Account freeze by date range
- Per-entity COA with unique account codes

### Multi-Dimensional Accounting
- Unlimited custom dimensions (Department, Cost Center, Project, Branch, BU)
- Dimension value hierarchy
- Per-entity mandatory dimensions
- Per-voucher-line dimension tagging
- Reporting by dimensions (coming soon)

### Voucher Management
- 8 voucher types: Journal, Payment, Receipt, Contra, Purchase, Sales, Credit Note, Debit Note
- Auto-numbering per entity/type/fiscal year
- Dynamic row entry (add/remove lines)
- Real-time debit/credit balancing
- Draft → Approve → Post workflow
- Reversal with full audit trail
- Multi-currency support with exchange rates
- Narration and reference fields

### Financial Reports
- Trial Balance (as-on-date)
- Profit & Loss Statement (date range)
- Balance Sheet (as-on-date)
- Date range filters on all reports
- Print-friendly output
- Drill-down capability (coming soon)

### Dashboard
- 4 KPI cards: Cash & Bank, Revenue, Receivables, Payables
- Revenue vs Expenses bar chart (Chart.js)
- Quick Stats panel (Net Profit, Profit Margin, Pending Approvals)
- Recent Vouchers list
- Top Customers list
- Monthly trend charts

### Accounts Payable / Receivable
- Customer and Vendor master with full contact details
- GST/PAN number tracking
- Credit limit and credit days
- Opening balances
- Group classification
- Ledger-linked account mapping

### Audit Trail
- Immutable audit logs (no UPDATE/DELETE of posted entries)
- Tracks: CREATE, UPDATE, DELETE, APPROVE, REJECT, POST, REVERSE, LOGIN, LOGOUT
- Stores old and new values as JSON
- IP address and user agent logging
- Module and reference tracking

### Approval Workflow
- Multi-level approval engine
- Amount-based workflow triggers
- Entity-based workflows
- Approval/Rejection with remarks
- Integration with voucher posting

---

## API Endpoints

Base URL: `http://localhost:9876/api`

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/login` | POST | Get JWT token |
| `/api/me` | GET | Current user info |
| (More endpoints coming in Phase 5) |

Authentication: Bearer JWT token in `Authorization` header.

---

## Security

- **CSRF**: All POST forms include a CSRF token
- **SQL Injection**: All queries use PDO prepared statements
- **XSS**: Output escaped with `htmlspecialchars()`
- **Passwords**: BCrypt hashing with cost factor 12
- **Sessions**: Server-side session files, HTTP-only cookies
- **Access Control**: Role + Permission middleware on every route
- **Hidden Segments**: `app/`, `config/`, `database/`, `storage/` blocked in web.config

---

## Development

### Add a New Module
1. Create table in `database/schema.sql`
2. Create Model in `app/Models/`
3. Create Controller in `app/Controllers/`
4. Create Views in `resources/views/<module>/`
5. Add routes in `routes/web.php`
6. Add permissions in `config/permissions.php`

### Coding Standards
- PSR-4 autoloading (namespaced classes)
- Prepared statements for all SQL
- Thin controllers, fat services
- Views use only echo/foreach/if — no business logic
- All user input sanitized
- Transactions for multi-step operations

---

## Deployment

### Local (IIS Express)
```
start.bat
```

### Production (IIS)
1. Create IIS site pointing to `C:\TRY_ERP`
2. Configure PHP FastCGI handler for `*.php`
3. Set up URL Rewrite rules (see `web.config`)
4. Update `.env` with production database credentials
5. Set `APP_DEBUG=false` in `.env`

### Shared Hosting
1. Upload entire `C:\TRY_ERP` directory (excluding `storage/sessions`)
2. Set document root to the installation directory
3. Import `database/schema.sql` and `database/seed.sql`
4. Update `.env` with hosting database credentials
5. Ensure PHP 8.0+ with mysqli and pdo_mysql extensions

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| UI Framework | Bootstrap 5 |
| Icons | Bootstrap Icons |
| Charts | Chart.js 4 |
| Tables | DataTables 1.13 |
| Backend | PHP 8.0+ |
| Database | MySQL 8.0+ (InnoDB) |
| Server | IIS / Apache / Nginx |
| PDF | Dompdf (planned) |

---

## Future Enhancements

- Mobile responsive refinement
- Dark mode
- PDF/Excel export for all reports
- Email notifications
- Bank reconciliation
- Inventory integration
- Fixed assets module
- Payroll integration
- e-Invoicing / GST returns
- Power BI integration
- Docker/Kubernetes deployment
- OCR invoice reading
- AI-powered analytics
- Mobile app (React Native)
