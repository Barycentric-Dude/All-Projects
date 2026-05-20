-- ============================================================
-- TRY ERP - Seed Data
-- ============================================================

USE try_erp;

-- ============================================================
-- ROLES
-- ============================================================
INSERT INTO roles (name, slug, description, is_system) VALUES
('Super Admin', 'super-admin', 'Full system access with all permissions', 1),
('Finance Admin', 'finance-admin', 'Finance module administration', 1),
('Accountant', 'accountant', 'Day-to-day accounting operations', 1),
('Auditor', 'auditor', 'Read-only audit access', 1),
('Viewer', 'viewer', 'Read-only access to reports', 1),
('Approver', 'approver', 'Can approve vouchers and transactions', 1);

-- ============================================================
-- PERMISSIONS
-- ============================================================
INSERT INTO permissions (name, slug, module, description) VALUES
-- User Management
('View Users', 'users.view', 'Users', 'View user list'),
('Create Users', 'users.create', 'Users', 'Create new users'),
('Edit Users', 'users.edit', 'Users', 'Edit existing users'),
('Delete Users', 'users.delete', 'Users', 'Delete users'),
('Assign Roles', 'users.assign-roles', 'Users', 'Assign roles to users'),

-- Role Management
('View Roles', 'roles.view', 'Roles', 'View role list'),
('Create Roles', 'roles.create', 'Roles', 'Create new roles'),
('Edit Roles', 'roles.edit', 'Roles', 'Edit roles'),
('Delete Roles', 'roles.delete', 'Roles', 'Delete roles'),

-- Entity Management
('View Entities', 'entities.view', 'Entities', 'View legal entities'),
('Create Entities', 'entities.create', 'Entities', 'Create legal entities'),
('Edit Entities', 'entities.edit', 'Entities', 'Edit legal entities'),
('Delete Entities', 'entities.delete', 'Entities', 'Delete legal entities'),

-- Chart of Accounts
('View Accounts', 'accounts.view', 'Accounts', 'View chart of accounts'),
('Create Accounts', 'accounts.create', 'Accounts', 'Create accounts'),
('Edit Accounts', 'accounts.edit', 'Accounts', 'Edit accounts'),
('Delete Accounts', 'accounts.delete', 'Accounts', 'Delete accounts'),

-- Vouchers
('View Vouchers', 'vouchers.view', 'Vouchers', 'View vouchers'),
('Create Vouchers', 'vouchers.create', 'Vouchers', 'Create vouchers'),
('Edit Vouchers', 'vouchers.edit', 'Vouchers', 'Edit draft vouchers'),
('Delete Vouchers', 'vouchers.delete', 'Vouchers', 'Delete draft vouchers'),
('Approve Vouchers', 'vouchers.approve', 'Vouchers', 'Approve vouchers'),
('Post Vouchers', 'vouchers.post', 'Vouchers', 'Post vouchers'),
('Reverse Vouchers', 'vouchers.reverse', 'Vouchers', 'Reverse posted vouchers'),

-- Customers
('View Customers', 'customers.view', 'Customers', 'View customers'),
('Create Customers', 'customers.create', 'Customers', 'Create customers'),
('Edit Customers', 'customers.edit', 'Customers', 'Edit customers'),
('Delete Customers', 'customers.delete', 'Customers', 'Delete customers'),

-- Vendors
('View Vendors', 'vendors.view', 'Vendors', 'View vendors'),
('Create Vendors', 'vendors.create', 'Vendors', 'Create vendors'),
('Edit Vendors', 'vendors.edit', 'Vendors', 'Edit vendors'),
('Delete Vendors', 'vendors.delete', 'Vendors', 'Delete vendors'),

-- Reports
('View Reports', 'reports.view', 'Reports', 'View financial reports'),
('Export Reports', 'reports.export', 'Reports', 'Export reports'),

-- Settings
('View Settings', 'settings.view', 'Settings', 'View system settings'),
('Edit Settings', 'settings.edit', 'Settings', 'Edit system settings'),

-- Dimensions
('View Dimensions', 'dimensions.view', 'Dimensions', 'View dimensions'),
('Create Dimensions', 'dimensions.create', 'Dimensions', 'Create dimensions'),
('Edit Dimensions', 'dimensions.edit', 'Dimensions', 'Edit dimensions'),
('Delete Dimensions', 'dimensions.delete', 'Dimensions', 'Delete dimensions'),

-- Budget
('View Budgets', 'budgets.view', 'Budget', 'View budgets'),
('Create Budgets', 'budgets.create', 'Budget', 'Create budgets'),
('Edit Budgets', 'budgets.edit', 'Budget', 'Edit budgets'),

-- Approvals
('View Approvals', 'approvals.view', 'Approvals', 'View approval requests'),
('Approve Requests', 'approvals.approve', 'Approvals', 'Approve/reject requests');

-- ============================================================
-- SUPER ADMIN ROLE - ALL PERMISSIONS
-- ============================================================
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Finance Admin permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug NOT IN (
    'users.delete', 'roles.delete', 'entities.delete',
    'accounts.delete', 'vouchers.delete', 'customers.delete',
    'vendors.delete', 'dimensions.delete', 'settings.edit'
);

-- Accountant permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE slug IN (
    'accounts.view', 'accounts.create', 'accounts.edit',
    'vouchers.view', 'vouchers.create', 'vouchers.edit',
    'customers.view', 'customers.create', 'customers.edit',
    'vendors.view', 'vendors.create', 'vendors.edit',
    'reports.view', 'reports.export',
    'dimensions.view'
);

-- Auditor permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE slug IN (
    'users.view', 'entities.view', 'accounts.view',
    'vouchers.view', 'customers.view', 'vendors.view',
    'reports.view', 'reports.export',
    'dimensions.view', 'budgets.view', 'approvals.view'
);

-- Viewer permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 5, id FROM permissions WHERE slug IN (
    'reports.view', 'reports.export',
    'accounts.view', 'vouchers.view',
    'customers.view', 'vendors.view'
);

-- Approver permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 6, id FROM permissions WHERE slug IN (
    'vouchers.view', 'vouchers.approve',
    'approvals.view', 'approvals.approve',
    'reports.view'
);

-- ============================================================
-- ADMIN USER (password: Admin@123)
-- ============================================================
INSERT INTO users (username, email, password, first_name, last_name, is_active, is_admin)
VALUES ('admin', 'admin@tryerp.com', '$2y$12$FGEtGAHbU3JGaMDshKyFTOflU2WNi8LiNIpUKuLGtRn6iVBR3NetC', 'Super', 'Admin', 1, 1);

INSERT INTO user_roles (user_id, role_id) VALUES (1, 1);

-- ============================================================
-- SAMPLE CURRENCIES (already inserted in schema)
-- ============================================================

-- ============================================================
-- SAMPLE DIMENSIONS
-- ============================================================
INSERT INTO dimensions (name, code, description, is_mandatory, sort_order) VALUES
('Department', 'DEPARTMENT', 'Department dimension', 0, 1),
('Cost Center', 'COST_CENTER', 'Cost center dimension', 0, 2),
('Project', 'PROJECT', 'Project dimension', 0, 3),
('Branch', 'BRANCH', 'Branch/Location dimension', 0, 4),
('Business Unit', 'BU', 'Business unit dimension', 0, 5);

INSERT INTO dimension_values (dimension_id, name, code) VALUES
(1, 'Sales', 'SALES'),
(1, 'Marketing', 'MARKETING'),
(1, 'Finance', 'FINANCE'),
(1, 'IT', 'IT'),
(1, 'HR', 'HR'),
(1, 'Operations', 'OPS'),
(2, 'Cost Center A', 'CC-A'),
(2, 'Cost Center B', 'CC-B'),
(2, 'Cost Center C', 'CC-C'),
(3, 'Project Alpha', 'PROJ-A'),
(3, 'Project Beta', 'PROJ-B'),
(3, 'Project Gamma', 'PROJ-G'),
(4, 'Mumbai', 'MUM'),
(4, 'Delhi', 'DEL'),
(4, 'Bangalore', 'BLR'),
(4, 'Pune', 'PUN'),
(5, 'Unit 1', 'BU-1'),
(5, 'Unit 2', 'BU-2');

-- ============================================================
-- SAMPLE LEGAL ENTITY
-- ============================================================
INSERT INTO legal_entities (company_name, legal_name, registration_number, gst_number, pan_number, base_currency, financial_year_start, financial_year_end, country, address, city, state, pincode, phone, email, timezone)
VALUES ('TRY ERP Solutions Pvt Ltd', 'TRY ERP Solutions Private Limited', 'U72900MH2025PTC400001', '27AABCU1234D1Z5', 'AABCU1234D', 'INR', '2025-04-01', '2026-03-31', 'India', '123 Business Park, Andheri East', 'Mumbai', 'Maharashtra', '400093', '+91-22-41234567', 'info@tryerp.com', 'Asia/Kolkata');

INSERT INTO fiscal_years (entity_id, name, start_date, end_date)
VALUES (1, 'FY 2025-26', '2025-04-01', '2026-03-31');

INSERT INTO accounting_periods (entity_id, fiscal_year_id, name, start_date, end_date) VALUES
(1, 1, 'Apr 2025', '2025-04-01', '2025-04-30'),
(1, 1, 'May 2025', '2025-05-01', '2025-05-31'),
(1, 1, 'Jun 2025', '2025-06-01', '2025-06-30'),
(1, 1, 'Jul 2025', '2025-07-01', '2025-07-31'),
(1, 1, 'Aug 2025', '2025-08-01', '2025-08-31'),
(1, 1, 'Sep 2025', '2025-09-01', '2025-09-30'),
(1, 1, 'Oct 2025', '2025-10-01', '2025-10-31'),
(1, 1, 'Nov 2025', '2025-11-01', '2025-11-30'),
(1, 1, 'Dec 2025', '2025-12-01', '2025-12-31'),
(1, 1, 'Jan 2026', '2026-01-01', '2026-01-31'),
(1, 1, 'Feb 2026', '2026-02-01', '2026-02-28'),
(1, 1, 'Mar 2026', '2026-03-01', '2026-03-31');

-- ============================================================
-- SAMPLE CHART OF ACCOUNTS
-- ============================================================
-- Assets (1xxx)
INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, is_posting, is_bank_account, is_cash_account, sort_order) VALUES
(1, '1000', 'Assets', 1, NULL, 0, 0, 0, 1),
(1, '1100', 'Current Assets', 1, 1, 0, 0, 0, 2),
(1, '1101', 'Cash in Hand', 1, 2, 1, 0, 1, 3),
(1, '1102', 'Bank Accounts', 1, 2, 0, 0, 0, 4),
(1, '1103', 'HDFC Bank Current', 1, 4, 1, 1, 0, 5),
(1, '1104', 'ICICI Bank Savings', 1, 4, 1, 1, 0, 6),
(1, '1200', 'Accounts Receivable', 1, 2, 0, 0, 0, 7),
(1, '1201', 'Sundry Debtors', 1, 7, 1, 0, 0, 8),
(1, '1300', 'Inventory', 1, 2, 0, 0, 0, 9),
(1, '1301', 'Stock in Hand', 1, 9, 1, 0, 0, 10),
(1, '1400', 'Fixed Assets', 1, 1, 0, 0, 0, 11),
(1, '1401', 'Office Equipment', 1, 11, 1, 0, 0, 12),
(1, '1402', 'Computers & Peripherals', 1, 11, 1, 0, 0, 13),
(1, '1403', 'Furniture & Fixtures', 1, 11, 1, 0, 0, 14),
(1, '1404', 'Accumulated Depreciation', 1, 11, 1, 0, 0, 15);

-- Liabilities (2xxx)
INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, is_posting, sort_order) VALUES
(1, '2000', 'Liabilities', 2, NULL, 0, 16),
(1, '2100', 'Current Liabilities', 2, 16, 0, 17),
(1, '2101', 'Sundry Creditors', 2, 17, 1, 18),
(1, '2102', 'Outstanding Expenses', 2, 17, 1, 19),
(1, '2103', 'GST Payable', 2, 17, 1, 20),
(1, '2104', 'TDS Payable', 2, 17, 1, 21),
(1, '2200', 'Duties & Taxes', 2, 16, 0, 22),
(1, '2300', 'Provisions', 2, 16, 0, 23),
(1, '2400', 'Long Term Liabilities', 2, 16, 0, 24),
(1, '2401', 'Secured Loans', 2, 24, 1, 25);

-- Equity (3xxx)
INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, is_posting, sort_order) VALUES
(1, '3000', 'Equity', 3, NULL, 0, 26),
(1, '3100', 'Capital Account', 3, 26, 0, 27),
(1, '3101', 'Owner Capital', 3, 27, 1, 28),
(1, '3200', 'Reserves & Surplus', 3, 26, 1, 29),
(1, '3300', 'Current Year Profit/Loss', 3, 26, 1, 30);

-- Income (4xxx)
INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, is_posting, sort_order) VALUES
(1, '4000', 'Income', 4, NULL, 0, 31),
(1, '4100', 'Operating Income', 4, 31, 0, 32),
(1, '4101', 'Sales Revenue', 4, 32, 1, 33),
(1, '4102', 'Service Revenue', 4, 32, 1, 34),
(1, '4200', 'Other Income', 4, 31, 0, 35),
(1, '4201', 'Interest Income', 4, 35, 1, 36),
(1, '4202', 'Discount Received', 4, 35, 1, 37);

-- Expenses (5xxx)
INSERT INTO chart_of_accounts (entity_id, account_code, account_name, account_type_id, parent_id, is_posting, sort_order) VALUES
(1, '5000', 'Expenses', 5, NULL, 0, 38),
(1, '5100', 'Direct Expenses', 5, 38, 0, 39),
(1, '5101', 'Cost of Goods Sold', 5, 39, 1, 40),
(1, '5102', 'Direct Labor', 5, 39, 1, 41),
(1, '5200', 'Indirect Expenses', 5, 38, 0, 42),
(1, '5201', 'Salary & Wages', 5, 42, 1, 43),
(1, '5202', 'Rent Expense', 5, 42, 1, 44),
(1, '5203', 'Electricity Expense', 5, 42, 1, 45),
(1, '5204', 'Office Supplies', 5, 42, 1, 46),
(1, '5205', 'Travel Expense', 5, 42, 1, 47),
(1, '5206', 'Telephone & Internet', 5, 42, 1, 48),
(1, '5207', 'Professional Fees', 5, 42, 1, 49),
(1, '5208', 'Depreciation', 5, 42, 1, 50),
(1, '5209', 'Bank Charges', 5, 42, 1, 51),
(1, '5210', 'Miscellaneous Expenses', 5, 42, 1, 52),
(1, '5300', 'Administrative Expenses', 5, 38, 0, 53),
(1, '5400', 'Selling & Distribution', 5, 38, 0, 54);

-- ============================================================
-- TAX RATES
-- ============================================================
INSERT INTO tax_rates (name, rate, type, is_input, is_output, effective_from) VALUES
('GST 0%', 0.00, 'GST', 1, 1, '2025-04-01'),
('GST 5%', 5.00, 'GST', 1, 1, '2025-04-01'),
('GST 12%', 12.00, 'GST', 1, 1, '2025-04-01'),
('GST 18%', 18.00, 'GST', 1, 1, '2025-04-01'),
('GST 28%', 28.00, 'GST', 1, 1, '2025-04-01'),
('TDS 10%', 10.00, 'CUSTOM', 0, 0, '2025-04-01'),
('TDS 20%', 20.00, 'CUSTOM', 0, 0, '2025-04-01');
