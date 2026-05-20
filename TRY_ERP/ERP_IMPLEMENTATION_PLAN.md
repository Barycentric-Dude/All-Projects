# Full Stack Multi Legal Entity Accounting ERP System
## Implementation Plan

**Stack**: HTML5 + CSS3 + JavaScript + PHP 8+ + MySQL 8+
**Architecture**: Custom MVC (zero external dependencies)
**Deployment**: Apache/Nginx, Shared Hosting, VPS, Cloud

---

## Architecture Decision

**Custom MVC Framework** (not Laravel/Symfony) — deployable anywhere without Composer, meeting the "HTML + PHP + MySQL" requirement. Includes:

- PSR-4 autoloader (manual fallback included)
- Router, Controller, Model, View, Service, Middleware layers
- No external dependencies

---

## Phased Delivery

### Phase 1: Foundation & Core
| Module | Description |
|---|---|
| Folder Structure | MVC scaffolding with all directories |
| Database Schema | Full MySQL schema (50+ tables) |
| Auth System | Login, Logout, Password hashing, CSRF, Session mgmt |
| Role-Based Access | 6 roles, granular permissions |
| Multi-Entity | Legal entity CRUD, entity context switching |
| Chart of Accounts | Hierarchical COA, account types, parent-child |
| Dimensions | Dynamic multi-dimensional framework |

### Phase 2: Accounting Engine
| Module | Description |
|---|---|
| Voucher Engine | 8 voucher types, auto-numbering, balancing |
| Ledger Posting | Double-entry with ACID transactions |
| Multi-Currency | Exchange rates, forex gain/loss |
| Tax Engine | GST/VAT configurable, input/output tax |
| General Ledger | Trial Balance, Day Book, Account Statement |

### Phase 3: Subledgers & Banking
| Module | Description |
|---|---|
| Accounts Payable | Vendors, Purchase invoices, Payments |
| Accounts Receivable | Customers, Sales invoices, Receipts |
| Banking | Bank masters, Reconciliation, Cheque mgmt |

### Phase 4: Reports & Dashboard
| Module | Description |
|---|---|
| Financial Reports | P&L, Balance Sheet, Cash Flow, Trial Balance |
| MIS Reports | Dimension-wise P&L, Budget vs Actual |
| Dashboard | Charts (Chart.js), KPIs, widgets |
| Export | PDF (Dompdf), Excel (PhpSpreadsheet) |

### Phase 5: Advanced Features
| Module | Description |
|---|---|
| Audit Trail | Immutable logging, before/after values |
| Approval Workflow | Multi-level, amount-based, entity-based |
| Budgeting | Annual/monthly budgets, control, variance |
| API Layer | REST APIs with JWT auth |
| Notifications | Email + in-app |
| Document Mgmt | File uploads, previews |

---

## Database Schema (50+ tables)

```
Core:
  - users, roles, permissions, role_permissions, user_roles
  - legal_entities, fiscal_years, accounting_periods

Accounting:
  - chart_of_accounts, account_types, account_groups
  - dimensions, dimension_values, entity_dimensions
  - vouchers, voucher_lines, voucher_types, voucher_sequences
  - ledger_entries, account_balances
  - exchange_rates, currencies

Subledgers:
  - customers, customer_groups
  - vendors, vendor_groups
  - banks, bank_accounts, bank_reconciliation

Tax:
  - tax_rates, tax_groups, tax_group_mappings
  - hsn_sac_codes

AP/AR:
  - purchase_invoices, purchase_invoice_lines
  - sales_invoices, sales_invoice_lines
  - payments, receipts

Audit:
  - audit_logs, login_audit, approval_workflows
  - approval_steps, approval_requests

Documents:
  - document_uploads

Budget:
  - budgets, budget_lines, budget_dimensions
```

---

## Folder Structure

```
/TRY_ERP
├── .env
├── .htaccess
├── index.php                         # Entry point
├── config/
│   ├── app.php                       # App config
│   ├── database.php                  # DB connection
│   ├── constants.php                 # Constants
│   └── permissions.php               # Permission definitions
├── database/
│   ├── schema.sql                    # Full database schema
│   ├── seed.sql                      # Sample/master data
│   └── migrations/                   # Incremental changes
├── app/
│   ├── Core/
│   │   ├── App.php                   # Application bootstrap
│   │   ├── Router.php                # MVC Router
│   │   ├── Controller.php            # Base controller
│   │   ├── Model.php                 # Base model
│   │   ├── View.php                  # Template engine
│   │   ├── Database.php              # PDO wrapper
│   │   ├── Middleware.php            # Base middleware
│   │   ├── Validator.php             # Validation
│   │   ├── Session.php               # Session handler
│   │   ├── Auth.php                  # Auth handler
│   │   └── Security.php              # CSRF, XSS, Hashing
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── EntityController.php
│   │   ├── AccountController.php
│   │   ├── VoucherController.php
│   │   ├── LedgerController.php
│   │   ├── CustomerController.php
│   │   ├── VendorController.php
│   │   ├── BankController.php
│   │   ├── TaxController.php
│   │   ├── ReportController.php
│   │   ├── DimensionController.php
│   │   ├── BudgetController.php
│   │   ├── ApprovalController.php
│   │   ├── AuditController.php
│   │   └── ApiController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── LegalEntity.php
│   │   ├── Account.php
│   │   ├── Voucher.php
│   │   ├── VoucherLine.php
│   │   ├── LedgerEntry.php
│   │   ├── Customer.php
│   │   ├── Vendor.php
│   │   ├── TaxRate.php
│   │   ├── Dimension.php
│   │   ├── Budget.php
│   │   └── AuditLog.php
│   ├── Services/
│   │   ├── AccountingService.php     # Core posting engine
│   │   ├── VoucherService.php        # Voucher logic
│   │   ├── TaxService.php            # Tax calculation
│   │   ├── CurrencyService.php       # Exchange rates
│   │   ├── ReportService.php         # Financial reports
│   │   ├── ApprovalService.php       # Workflow engine
│   │   ├── AuditService.php          # Audit logging
│   │   └── NotificationService.php   # Notifications
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   ├── RoleMiddleware.php
│   │   ├── EntityMiddleware.php
│   │   └── CsrfMiddleware.php
│   └── Helpers/
│       ├── Functions.php
│       ├── FormatHelper.php
│       └── ReportHelper.php
├── public/
│   ├── index.php                     # Front controller
│   ├── .htaccess
│   ├── assets/
│   │   ├── css/
│   │   │   ├── app.css               # Main stylesheet
│   │   │   └── dark-mode.css         # Dark theme
│   │   ├── js/
│   │   │   ├── app.js                # Core JS
│   │   │   ├── voucher.js            # Voucher entry (dynamic rows)
│   │   │   ├── dashboard.js          # Dashboard charts
│   │   │   ├── report.js             # Report filters
│   │   │   └── api.js                # API client
│   │   ├── lib/
│   │   │   ├── bootstrap-5/
│   │   │   ├── chart.js/
│   │   │   ├── datatables/
│   │   │   └── font-awesome/
│   │   └── images/
│   └── uploads/
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── main.php              # Main layout (header, sidebar)
│       │   ├── login.php             # Login layout
│       │   └── print.php             # Print layout
│       ├── auth/
│       │   ├── login.php
│       │   ├── forgot-password.php
│       │   └── reset-password.php
│       ├── dashboard/
│       │   └── index.php
│       ├── entities/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── view.php
│       ├── accounts/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── tree.php
│       ├── vouchers/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── view.php
│       ├── customers/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── view.php
│       ├── vendors/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── view.php
│       ├── reports/
│       │   ├── trial-balance.php
│       │   ├── profit-loss.php
│       │   └── balance-sheet.php
│       ├── settings/
│       │   ├── index.php
│       │   ├── users.php
│       │   ├── roles.php
│       │   └── tax.php
│       ├── approvals/
│       │   ├── pending.php
│       │   └── history.php
│       └── partials/
│           ├── header.php
│           ├── sidebar.php
│           ├── footer.php
│           ├── alerts.php
│           └── pagination.php
├── api/
│   ├── index.php                     # API router
│   └── .htaccess
├── storage/
│   └── logs/
│       ├── app.log
│       └── sql.log
└── README.md
```

---

## Key Design Decisions

| Decision | Choice | Rationale |
|---|---|---|
| CSS Framework | Bootstrap 5 | Mature, responsive, professional UI |
| Icons | Font Awesome 6 | Comprehensive icon set |
| Charts | Chart.js 4 | Lightweight, no dependencies |
| Tables | DataTables | Search, sort, pagination |
| PDF | Dompdf (standalone) | No Composer needed |
| DB Layer | Custom PDO wrapper | Prepared statements, transactions |
| Auth Tokens | Firebase JWT (standalone) | API authentication |
| Database Engine | InnoDB | Foreign keys, transactions |
| Charset | utf8mb4 / utf8mb4_unicode_ci | Full Unicode support |

---

## Core Accounting Engine Logic

The `AccountingService` handles all double-entry posting:

```
postEntry(voucherData) {
  BEGIN TRANSACTION
    validatePeriod(voucherData.date)
    validateBalance(voucherData.lines)
    convertCurrencies(voucherData.lines)
    insertVoucher(voucherData)
    insertVoucherLines(voucherData.lines)
    FOR each line:
      insertLedgerEntry(line)
      updateAccountBalance(line)
    END FOR
    insertAuditLog('CREATE', voucherData)
  COMMIT
}
```

---

## Technology Choices

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla + Bootstrap 5 + Chart.js + DataTables)
- **Backend**: PHP 8.0+ with custom MVC framework
- **Database**: MySQL 8.0+ with InnoDB engine
- **PDF**: Dompdf (bundled, no Composer needed)
- **JWT**: Firebase PHP-JWT (bundled)
- **Security**: CSRF tokens, prepared statements, password_hash(), XSS filtering
- **API**: RESTful with JWT Bearer authentication
- **Reporting**: Server-side generated with PDF/Excel export
