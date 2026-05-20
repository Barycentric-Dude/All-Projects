-- ============================================================
-- TRY ERP - Complete Database Installation Script
-- Multi Legal Entity Accounting System
-- MySQL 8.0+
-- ============================================================
-- Usage:
--   mysql -u root -p < full-install.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS try_erp DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE try_erp;

-- ============================================================
-- CORE: Users, Roles & Permissions
-- ============================================================

CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    is_system TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    module VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE KEY uk_role_permission (role_id, permission_id)
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    avatar VARCHAR(255),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    last_login_at TIMESTAMP NULL,
    last_login_ip VARCHAR(45),
    password_reset_token VARCHAR(255),
    password_reset_expires TIMESTAMP NULL,
    remember_token VARCHAR(255),
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_email (email),
    INDEX idx_users_username (username),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE user_roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    entity_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    UNIQUE KEY uk_user_role_entity (user_id, role_id, entity_id)
) ENGINE=InnoDB;

CREATE TABLE login_audit (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED,
    username VARCHAR(100),
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    action ENUM('LOGIN_SUCCESS', 'LOGIN_FAILED', 'LOGOUT', 'PASSWORD_RESET', 'LOCKED') NOT NULL,
    failure_reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_audit_user (user_id),
    INDEX idx_login_audit_date (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- CORE: Legal Entities (Multi-Company)
-- ============================================================

CREATE TABLE legal_entities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    legal_name VARCHAR(255) NOT NULL,
    registration_number VARCHAR(100),
    gst_number VARCHAR(50),
    pan_number VARCHAR(50),
    tan_number VARCHAR(50),
    base_currency VARCHAR(3) NOT NULL DEFAULT 'INR',
    financial_year_start DATE NOT NULL,
    financial_year_end DATE NOT NULL,
    country VARCHAR(100) DEFAULT 'India',
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(20),
    phone VARCHAR(50),
    email VARCHAR(255),
    website VARCHAR(255),
    logo VARCHAR(255),
    timezone VARCHAR(50) DEFAULT 'Asia/Kolkata',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    is_group_company TINYINT(1) NOT NULL DEFAULT 0,
    parent_entity_id INT UNSIGNED,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_entity_id) REFERENCES legal_entities(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE fiscal_years (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    name VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_closed TINYINT(1) NOT NULL DEFAULT 0,
    closed_at TIMESTAMP NULL,
    closed_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (closed_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_entity_fiscal_year (entity_id, name)
) ENGINE=InnoDB;

CREATE TABLE accounting_periods (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    name VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_locked TINYINT(1) NOT NULL DEFAULT 0,
    locked_at TIMESTAMP NULL,
    locked_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id) ON DELETE CASCADE,
    UNIQUE KEY uk_entity_period (entity_id, name, fiscal_year_id)
) ENGINE=InnoDB;

-- ============================================================
-- ACCOUNTING: Chart of Accounts
-- ============================================================

CREATE TABLE account_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL UNIQUE,
    normal_side ENUM('DEBIT', 'CREDIT') NOT NULL,
    is_control TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO account_types (name, code, normal_side, is_control, sort_order) VALUES
('Assets', 'ASSET', 'DEBIT', 1, 1),
('Liabilities', 'LIAB', 'CREDIT', 1, 2),
('Equity', 'EQUITY', 'CREDIT', 1, 3),
('Income', 'INCOME', 'CREDIT', 1, 4),
('Expenses', 'EXPENSE', 'DEBIT', 1, 5);

CREATE TABLE chart_of_accounts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    account_code VARCHAR(50) NOT NULL,
    account_name VARCHAR(255) NOT NULL,
    account_type_id INT UNSIGNED NOT NULL,
    parent_id INT UNSIGNED,
    currency VARCHAR(3) DEFAULT NULL,
    is_posting TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    is_bank_account TINYINT(1) NOT NULL DEFAULT 0,
    is_cash_account TINYINT(1) NOT NULL DEFAULT 0,
    opening_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    opening_balance_date DATE,
    freeze_from_date DATE,
    freeze_to_date DATE,
    description TEXT,
    sort_order INT NOT NULL DEFAULT 0,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (account_type_id) REFERENCES account_types(id),
    FOREIGN KEY (parent_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_entity_account_code (entity_id, account_code),
    INDEX idx_coa_parent (parent_id),
    INDEX idx_coa_type (account_type_id)
) ENGINE=InnoDB;

-- ============================================================
-- ACCOUNTING: Dimensions
-- ============================================================

CREATE TABLE dimensions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    is_mandatory TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE dimension_values (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dimension_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL,
    parent_id INT UNSIGNED,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (dimension_id) REFERENCES dimensions(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES dimension_values(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_dimension_code (dimension_id, code),
    INDEX idx_dim_val_parent (parent_id)
) ENGINE=InnoDB;

CREATE TABLE entity_dimensions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    dimension_id INT UNSIGNED NOT NULL,
    is_mandatory TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (dimension_id) REFERENCES dimensions(id) ON DELETE CASCADE,
    UNIQUE KEY uk_entity_dim (entity_id, dimension_id)
) ENGINE=InnoDB;

-- ============================================================
-- ACCOUNTING: Currencies & Exchange Rates
-- ============================================================

CREATE TABLE currencies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(3) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    symbol VARCHAR(10) NOT NULL,
    is_base TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    decimal_places INT NOT NULL DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO currencies (code, name, symbol, is_base) VALUES
('INR', 'Indian Rupee', '₹', 1),
('USD', 'US Dollar', '$', 0),
('EUR', 'Euro', '€', 0),
('GBP', 'British Pound', '£', 0),
('AED', 'UAE Dirham', 'د.إ', 0),
('SAR', 'Saudi Riyal', '﷼', 0);

CREATE TABLE exchange_rates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    from_currency VARCHAR(3) NOT NULL,
    to_currency VARCHAR(3) NOT NULL,
    rate DECIMAL(20,6) NOT NULL,
    date DATE NOT NULL,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_currency_date (from_currency, to_currency, date),
    INDEX idx_exchange_date (date)
) ENGINE=InnoDB;

-- ============================================================
-- ACCOUNTING: Vouchers
-- ============================================================

CREATE TABLE voucher_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    short_name VARCHAR(10) NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO voucher_types (name, code, short_name) VALUES
('Journal Voucher', 'JOURNAL', 'JV'),
('Payment Voucher', 'PAYMENT', 'PV'),
('Receipt Voucher', 'RECEIPT', 'RV'),
('Contra Voucher', 'CONTRA', 'CV'),
('Purchase Voucher', 'PURCHASE', 'PC'),
('Sales Voucher', 'SALES', 'SV'),
('Credit Note', 'CREDIT_NOTE', 'CN'),
('Debit Note', 'DEBIT_NOTE', 'DN');

CREATE TABLE voucher_sequences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    voucher_type_id INT UNSIGNED NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    last_number INT UNSIGNED NOT NULL DEFAULT 0,
    prefix VARCHAR(50) NOT NULL DEFAULT '',
    suffix VARCHAR(50) DEFAULT '',
    format VARCHAR(100) NOT NULL DEFAULT '{PREFIX}{NUMBER}{SUFFIX}',
    padding_length INT UNSIGNED NOT NULL DEFAULT 4,
    reset_period ENUM('YEARLY','MONTHLY','NEVER') NOT NULL DEFAULT 'YEARLY',
    description VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (voucher_type_id) REFERENCES voucher_types(id) ON DELETE CASCADE,
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id) ON DELETE CASCADE,
    UNIQUE KEY uk_voucher_seq (entity_id, voucher_type_id, fiscal_year_id)
) ENGINE=InnoDB;

CREATE TABLE vouchers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    voucher_type_id INT UNSIGNED NOT NULL,
    voucher_number VARCHAR(50) NOT NULL,
    voucher_date DATE NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    accounting_period_id INT UNSIGNED,
    currency_code VARCHAR(3) NOT NULL DEFAULT 'INR',
    exchange_rate DECIMAL(20,6) NOT NULL DEFAULT 1.000000,
    total_debit DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    total_credit DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    narration TEXT,
    reference_number VARCHAR(100),
    reference_date DATE,
    status ENUM('DRAFT', 'POSTED', 'APPROVED', 'REJECTED', 'REVERSED') NOT NULL DEFAULT 'DRAFT',
    is_approved TINYINT(1) NOT NULL DEFAULT 0,
    approved_by INT UNSIGNED,
    approved_at TIMESTAMP NULL,
    is_reversed TINYINT(1) NOT NULL DEFAULT 0,
    reversed_voucher_id BIGINT UNSIGNED,
    reversal_reason TEXT,
    attachment_count INT NOT NULL DEFAULT 0,
    created_by INT UNSIGNED,
    posted_by INT UNSIGNED,
    posted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (voucher_type_id) REFERENCES voucher_types(id),
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id),
    FOREIGN KEY (accounting_period_id) REFERENCES accounting_periods(id),
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (reversed_voucher_id) REFERENCES vouchers(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_entity_voucher_number (entity_id, voucher_number),
    INDEX idx_voucher_date (voucher_date),
    INDEX idx_voucher_status (status),
    INDEX idx_voucher_type (voucher_type_id),
    INDEX idx_voucher_fiscal (fiscal_year_id),
    INDEX idx_voucher_entity_date (entity_id, voucher_date)
) ENGINE=InnoDB;

CREATE TABLE voucher_lines (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    voucher_id BIGINT UNSIGNED NOT NULL,
    account_id INT UNSIGNED NOT NULL,
    line_number INT NOT NULL DEFAULT 0,
    description VARCHAR(500),
    debit_amount DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    credit_amount DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    base_debit DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    base_credit DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    currency_code VARCHAR(3) DEFAULT 'INR',
    exchange_rate DECIMAL(20,6) NOT NULL DEFAULT 1.000000,
    tax_amount DECIMAL(20,2) DEFAULT 0.00,
    tax_rate_id INT UNSIGNED,
    reference_type VARCHAR(50),
    reference_id BIGINT UNSIGNED,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id),
    INDEX idx_vl_voucher (voucher_id),
    INDEX idx_vl_account (account_id)
) ENGINE=InnoDB;

CREATE TABLE voucher_line_dimensions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    voucher_line_id BIGINT UNSIGNED NOT NULL,
    dimension_id INT UNSIGNED NOT NULL,
    dimension_value_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (voucher_line_id) REFERENCES voucher_lines(id) ON DELETE CASCADE,
    FOREIGN KEY (dimension_id) REFERENCES dimensions(id) ON DELETE CASCADE,
    FOREIGN KEY (dimension_value_id) REFERENCES dimension_values(id) ON DELETE CASCADE,
    UNIQUE KEY uk_vld_unique (voucher_line_id, dimension_id)
) ENGINE=InnoDB;

-- ============================================================
-- ACCOUNTING: Ledger Entries
-- ============================================================

CREATE TABLE ledger_entries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    voucher_id BIGINT UNSIGNED NOT NULL,
    voucher_line_id BIGINT UNSIGNED,
    account_id INT UNSIGNED NOT NULL,
    entry_date DATE NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    period_id INT UNSIGNED,
    debit_amount DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    credit_amount DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    base_debit DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    base_credit DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    currency_code VARCHAR(3) DEFAULT 'INR',
    exchange_rate DECIMAL(20,6) NOT NULL DEFAULT 1.000000,
    narration VARCHAR(500),
    reference_number VARCHAR(100),
    dimension_1 INT UNSIGNED,
    dimension_2 INT UNSIGNED,
    dimension_3 INT UNSIGNED,
    dimension_4 INT UNSIGNED,
    dimension_5 INT UNSIGNED,
    is_reversed TINYINT(1) NOT NULL DEFAULT 0,
    reversed_entry_id BIGINT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE CASCADE,
    FOREIGN KEY (voucher_line_id) REFERENCES voucher_lines(id) ON DELETE SET NULL,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id),
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id),
    FOREIGN KEY (period_id) REFERENCES accounting_periods(id),
    FOREIGN KEY (reversed_entry_id) REFERENCES ledger_entries(id) ON DELETE SET NULL,
    INDEX idx_le_date (entry_date),
    INDEX idx_le_account (account_id),
    INDEX idx_le_voucher (voucher_id),
    INDEX idx_le_entity_date (entity_id, entry_date),
    INDEX idx_le_fiscal (fiscal_year_id),
    INDEX idx_le_dim1 (dimension_1),
    INDEX idx_le_dim2 (dimension_2),
    INDEX idx_le_dim3 (dimension_3)
) ENGINE=InnoDB;

CREATE TABLE account_balances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    account_id INT UNSIGNED NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    period_id INT UNSIGNED,
    opening_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    total_debits DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    total_credits DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    closing_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    last_calculated_at TIMESTAMP NULL,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id),
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id),
    FOREIGN KEY (period_id) REFERENCES accounting_periods(id) ON DELETE SET NULL,
    UNIQUE KEY uk_balance_period (entity_id, account_id, fiscal_year_id, period_id),
    INDEX idx_bal_account (account_id),
    INDEX idx_bal_fiscal (fiscal_year_id)
) ENGINE=InnoDB;

-- ============================================================
-- TAX ENGINE
-- ============================================================

CREATE TABLE tax_rates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    rate DECIMAL(5,2) NOT NULL,
    type ENUM('GST', 'VAT', 'SALES_TAX', 'SERVICE_TAX', 'CUSTOM') NOT NULL DEFAULT 'GST',
    is_input TINYINT(1) NOT NULL DEFAULT 0,
    is_output TINYINT(1) NOT NULL DEFAULT 0,
    purchase_account_id INT UNSIGNED,
    sales_account_id INT UNSIGNED,
    input_account_id INT UNSIGNED,
    output_account_id INT UNSIGNED,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    effective_from DATE,
    effective_to DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (purchase_account_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (sales_account_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (input_account_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (output_account_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE tax_groups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tax_group_mappings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tax_group_id INT UNSIGNED NOT NULL,
    tax_rate_id INT UNSIGNED NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    FOREIGN KEY (tax_group_id) REFERENCES tax_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (tax_rate_id) REFERENCES tax_rates(id) ON DELETE CASCADE,
    UNIQUE KEY uk_tax_group_rate (tax_group_id, tax_rate_id)
) ENGINE=InnoDB;

CREATE TABLE hsn_sac_codes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    type ENUM('HSN', 'SAC') NOT NULL,
    tax_rate_id INT UNSIGNED,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tax_rate_id) REFERENCES tax_rates(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- CUSTOMERS (Accounts Receivable)
-- ============================================================

CREATE TABLE customer_groups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    customer_code VARCHAR(50) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_group_id INT UNSIGNED,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(50),
    mobile VARCHAR(50),
    gst_number VARCHAR(50),
    pan_number VARCHAR(50),
    billing_address TEXT,
    shipping_address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'India',
    pincode VARCHAR(20),
    credit_limit DECIMAL(20,2) DEFAULT 0.00,
    credit_days INT DEFAULT 0,
    opening_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    currency VARCHAR(3) DEFAULT 'INR',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    account_id INT UNSIGNED,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_group_id) REFERENCES customer_groups(id) ON DELETE SET NULL,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_entity_customer_code (entity_id, customer_code),
    INDEX idx_customer_name (customer_name),
    INDEX idx_customer_gst (gst_number)
) ENGINE=InnoDB;

-- ============================================================
-- VENDORS (Accounts Payable)
-- ============================================================

CREATE TABLE vendor_groups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE vendors (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    vendor_code VARCHAR(50) NOT NULL,
    vendor_name VARCHAR(255) NOT NULL,
    vendor_group_id INT UNSIGNED,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(50),
    mobile VARCHAR(50),
    gst_number VARCHAR(50),
    pan_number VARCHAR(50),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'India',
    pincode VARCHAR(20),
    payment_terms VARCHAR(100),
    opening_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    currency VARCHAR(3) DEFAULT 'INR',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    account_id INT UNSIGNED,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_group_id) REFERENCES vendor_groups(id) ON DELETE SET NULL,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_entity_vendor_code (entity_id, vendor_code),
    INDEX idx_vendor_name (vendor_name),
    INDEX idx_vendor_gst (gst_number)
) ENGINE=InnoDB;

-- ============================================================
-- BANKING
-- ============================================================

CREATE TABLE banks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    account_id INT UNSIGNED NOT NULL,
    bank_name VARCHAR(255) NOT NULL,
    branch_name VARCHAR(255),
    account_number VARCHAR(100) NOT NULL,
    account_type ENUM('SAVINGS', 'CURRENT', 'OD', 'FD', 'NRE', 'NRO') DEFAULT 'CURRENT',
    ifsc_code VARCHAR(50),
    swift_code VARCHAR(50),
    micr_code VARCHAR(50),
    cheque_book_number VARCHAR(100),
    opening_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    current_balance DECIMAL(20,2) NOT NULL DEFAULT 0.00,
    as_on_date DATE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uk_entity_bank_account (entity_id, account_number)
) ENGINE=InnoDB;

CREATE TABLE bank_reconciliation (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    bank_id INT UNSIGNED NOT NULL,
    voucher_id BIGINT UNSIGNED,
    transaction_date DATE NOT NULL,
    bank_date DATE,
    reference_number VARCHAR(100),
    description TEXT,
    amount DECIMAL(20,2) NOT NULL,
    type ENUM('DEBIT', 'CREDIT') NOT NULL,
    is_cleared TINYINT(1) NOT NULL DEFAULT 0,
    cleared_date DATE,
    reconciliation_date TIMESTAMP NULL,
    reconciled_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (bank_id) REFERENCES banks(id) ON DELETE CASCADE,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE SET NULL,
    FOREIGN KEY (reconciled_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_bank_recon (bank_id, is_cleared)
) ENGINE=InnoDB;

-- ============================================================
-- AUDIT TRAIL
-- ============================================================

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED,
    user_id INT UNSIGNED,
    action ENUM('CREATE', 'UPDATE', 'DELETE', 'APPROVE', 'REJECT', 'POST', 'REVERSE', 'LOGIN', 'LOGOUT') NOT NULL,
    module VARCHAR(50) NOT NULL,
    reference_type VARCHAR(50),
    reference_id BIGINT UNSIGNED,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_user (user_id),
    INDEX idx_audit_module (module),
    INDEX idx_audit_reference (reference_type, reference_id),
    INDEX idx_audit_date (created_at),
    INDEX idx_audit_action (action),
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- APPROVAL WORKFLOW
-- ============================================================

CREATE TABLE approval_workflows (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED,
    name VARCHAR(100) NOT NULL,
    module VARCHAR(50) NOT NULL,
    min_amount DECIMAL(20,2) DEFAULT 0.00,
    max_amount DECIMAL(20,2) DEFAULT 999999999.99,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE approval_steps (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    workflow_id INT UNSIGNED NOT NULL,
    step_order INT NOT NULL,
    role_id INT UNSIGNED,
    user_id INT UNSIGNED,
    approval_type ENUM('ANY', 'ALL', 'SEQUENTIAL') DEFAULT 'ANY',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workflow_id) REFERENCES approval_workflows(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE approval_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    workflow_id INT UNSIGNED,
    module VARCHAR(50) NOT NULL,
    reference_type VARCHAR(50) NOT NULL,
    reference_id BIGINT UNSIGNED NOT NULL,
    requested_by INT UNSIGNED NOT NULL,
    amount DECIMAL(20,2) DEFAULT 0.00,
    status ENUM('PENDING', 'APPROVED', 'REJECTED', 'CANCELLED') NOT NULL DEFAULT 'PENDING',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (workflow_id) REFERENCES approval_workflows(id) ON DELETE SET NULL,
    FOREIGN KEY (requested_by) REFERENCES users(id),
    INDEX idx_ar_reference (reference_type, reference_id),
    INDEX idx_ar_status (status)
) ENGINE=InnoDB;

CREATE TABLE approval_request_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    approval_request_id BIGINT UNSIGNED NOT NULL,
    step_id INT UNSIGNED,
    approver_id INT UNSIGNED NOT NULL,
    action ENUM('APPROVED', 'REJECTED', 'PENDING', 'FORWARDED') NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (approval_request_id) REFERENCES approval_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (step_id) REFERENCES approval_steps(id) ON DELETE SET NULL,
    FOREIGN KEY (approver_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- ============================================================
-- BUDGETING
-- ============================================================

CREATE TABLE budgets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE budget_lines (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    budget_id INT UNSIGNED NOT NULL,
    account_id INT UNSIGNED NOT NULL,
    `jan` DECIMAL(20,2) DEFAULT 0.00,
    `feb` DECIMAL(20,2) DEFAULT 0.00,
    `mar` DECIMAL(20,2) DEFAULT 0.00,
    `apr` DECIMAL(20,2) DEFAULT 0.00,
    `may` DECIMAL(20,2) DEFAULT 0.00,
    `jun` DECIMAL(20,2) DEFAULT 0.00,
    `jul` DECIMAL(20,2) DEFAULT 0.00,
    `aug` DECIMAL(20,2) DEFAULT 0.00,
    `sep` DECIMAL(20,2) DEFAULT 0.00,
    `oct` DECIMAL(20,2) DEFAULT 0.00,
    `nov` DECIMAL(20,2) DEFAULT 0.00,
    `dec` DECIMAL(20,2) DEFAULT 0.00,
    annual_total DECIMAL(20,2) DEFAULT 0.00,
    FOREIGN KEY (budget_id) REFERENCES budgets(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(id),
    UNIQUE KEY uk_budget_account (budget_id, account_id)
) ENGINE=InnoDB;

CREATE TABLE budget_dimensions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    budget_line_id BIGINT UNSIGNED NOT NULL,
    dimension_id INT UNSIGNED NOT NULL,
    dimension_value_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (budget_line_id) REFERENCES budget_lines(id) ON DELETE CASCADE,
    FOREIGN KEY (dimension_id) REFERENCES dimensions(id) ON DELETE CASCADE,
    FOREIGN KEY (dimension_value_id) REFERENCES dimension_values(id) ON DELETE CASCADE,
    UNIQUE KEY uk_budget_dim (budget_line_id, dimension_id)
) ENGINE=InnoDB;

-- ============================================================
-- DOCUMENTS
-- ============================================================

CREATE TABLE documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED,
    module VARCHAR(50) NOT NULL,
    reference_type VARCHAR(50),
    reference_id BIGINT UNSIGNED,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT UNSIGNED,
    mime_type VARCHAR(100),
    version INT UNSIGNED NOT NULL DEFAULT 1,
    uploaded_by INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE SET NULL,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_doc_reference (reference_type, reference_id)
) ENGINE=InnoDB;

-- ============================================================
-- NOTIFICATIONS
-- ============================================================

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    link VARCHAR(500),
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notif_user (user_id, is_read)
) ENGINE=InnoDB;

-- ============================================================
-- FISCAL YEAR CLOSING
-- ============================================================

CREATE TABLE period_closings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entity_id INT UNSIGNED NOT NULL,
    fiscal_year_id INT UNSIGNED NOT NULL,
    period_id INT UNSIGNED,
    closed_by INT UNSIGNED NOT NULL,
    closed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (entity_id) REFERENCES legal_entities(id) ON DELETE CASCADE,
    FOREIGN KEY (fiscal_year_id) REFERENCES fiscal_years(id),
    FOREIGN KEY (period_id) REFERENCES accounting_periods(id),
    FOREIGN KEY (closed_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- ============================================================
-- INTERCOMPANY TRANSACTIONS
-- ============================================================

CREATE TABLE intercompany_transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    from_entity_id INT UNSIGNED NOT NULL,
    to_entity_id INT UNSIGNED NOT NULL,
    voucher_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(20,2) NOT NULL,
    description TEXT,
    settlement_status ENUM('PENDING', 'SETTLED', 'PARTIALLY_SETTLED') DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_entity_id) REFERENCES legal_entities(id),
    FOREIGN KEY (to_entity_id) REFERENCES legal_entities(id),
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id),
    INDEX idx_ic_from (from_entity_id),
    INDEX idx_ic_to (to_entity_id)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Roles
INSERT INTO roles (name, slug, description, is_system) VALUES
('Super Admin', 'super-admin', 'Full system access with all permissions', 1),
('Finance Admin', 'finance-admin', 'Finance module administration', 1),
('Accountant', 'accountant', 'Day-to-day accounting operations', 1),
('Auditor', 'auditor', 'Read-only audit access', 1),
('Viewer', 'viewer', 'Read-only access to reports', 1),
('Approver', 'approver', 'Can approve vouchers and transactions', 1);

-- Permissions
INSERT INTO permissions (name, slug, module, description) VALUES
('View Users', 'users.view', 'Users', 'View user list'),
('Create Users', 'users.create', 'Users', 'Create new users'),
('Edit Users', 'users.edit', 'Users', 'Edit existing users'),
('Delete Users', 'users.delete', 'Users', 'Delete users'),
('Assign Roles', 'users.assign-roles', 'Users', 'Assign roles to users'),
('View Roles', 'roles.view', 'Roles', 'View role list'),
('Create Roles', 'roles.create', 'Roles', 'Create new roles'),
('Edit Roles', 'roles.edit', 'Roles', 'Edit roles'),
('Delete Roles', 'roles.delete', 'Roles', 'Delete roles'),
('View Entities', 'entities.view', 'Entities', 'View legal entities'),
('Create Entities', 'entities.create', 'Entities', 'Create legal entities'),
('Edit Entities', 'entities.edit', 'Entities', 'Edit legal entities'),
('Delete Entities', 'entities.delete', 'Entities', 'Delete legal entities'),
('View Accounts', 'accounts.view', 'Accounts', 'View chart of accounts'),
('Create Accounts', 'accounts.create', 'Accounts', 'Create accounts'),
('Edit Accounts', 'accounts.edit', 'Accounts', 'Edit accounts'),
('Delete Accounts', 'accounts.delete', 'Accounts', 'Delete accounts'),
('View Vouchers', 'vouchers.view', 'Vouchers', 'View vouchers'),
('Create Vouchers', 'vouchers.create', 'Vouchers', 'Create vouchers'),
('Edit Vouchers', 'vouchers.edit', 'Vouchers', 'Edit draft vouchers'),
('Delete Vouchers', 'vouchers.delete', 'Vouchers', 'Delete draft vouchers'),
('Approve Vouchers', 'vouchers.approve', 'Vouchers', 'Approve vouchers'),
('Post Vouchers', 'vouchers.post', 'Vouchers', 'Post vouchers'),
('Reverse Vouchers', 'vouchers.reverse', 'Vouchers', 'Reverse posted vouchers'),
('View Customers', 'customers.view', 'Customers', 'View customers'),
('Create Customers', 'customers.create', 'Customers', 'Create customers'),
('Edit Customers', 'customers.edit', 'Customers', 'Edit customers'),
('Delete Customers', 'customers.delete', 'Customers', 'Delete customers'),
('View Vendors', 'vendors.view', 'Vendors', 'View vendors'),
('Create Vendors', 'vendors.create', 'Vendors', 'Create vendors'),
('Edit Vendors', 'vendors.edit', 'Vendors', 'Edit vendors'),
('Delete Vendors', 'vendors.delete', 'Vendors', 'Delete vendors'),
('View Reports', 'reports.view', 'Reports', 'View financial reports'),
('Export Reports', 'reports.export', 'Reports', 'Export reports'),
('View Settings', 'settings.view', 'Settings', 'View system settings'),
('Edit Settings', 'settings.edit', 'Settings', 'Edit system settings'),
('View Dimensions', 'dimensions.view', 'Dimensions', 'View dimensions'),
('Create Dimensions', 'dimensions.create', 'Dimensions', 'Create dimensions'),
('Edit Dimensions', 'dimensions.edit', 'Dimensions', 'Edit dimensions'),
('Delete Dimensions', 'dimensions.delete', 'Dimensions', 'Delete dimensions'),
('View Budgets', 'budgets.view', 'Budget', 'View budgets'),
('Create Budgets', 'budgets.create', 'Budget', 'Create budgets'),
('Edit Budgets', 'budgets.edit', 'Budget', 'Edit budgets'),
('View Approvals', 'approvals.view', 'Approvals', 'View approval requests'),
('Approve Requests', 'approvals.approve', 'Approvals', 'Approve/reject requests');

-- Super Admin: All permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Finance Admin
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug NOT IN (
    'users.delete', 'roles.delete', 'entities.delete',
    'accounts.delete', 'vouchers.delete', 'customers.delete',
    'vendors.delete', 'dimensions.delete', 'settings.edit'
);

-- Accountant
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE slug IN (
    'accounts.view', 'accounts.create', 'accounts.edit',
    'vouchers.view', 'vouchers.create', 'vouchers.edit',
    'customers.view', 'customers.create', 'customers.edit',
    'vendors.view', 'vendors.create', 'vendors.edit',
    'reports.view', 'reports.export',
    'dimensions.view'
);

-- Auditor
INSERT INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE slug IN (
    'users.view', 'entities.view', 'accounts.view',
    'vouchers.view', 'customers.view', 'vendors.view',
    'reports.view', 'reports.export',
    'dimensions.view', 'budgets.view', 'approvals.view'
);

-- Viewer
INSERT INTO role_permissions (role_id, permission_id)
SELECT 5, id FROM permissions WHERE slug IN (
    'reports.view', 'reports.export',
    'accounts.view', 'vouchers.view',
    'customers.view', 'vendors.view'
);

-- Approver
INSERT INTO role_permissions (role_id, permission_id)
SELECT 6, id FROM permissions WHERE slug IN (
    'vouchers.view', 'vouchers.approve',
    'approvals.view', 'approvals.approve',
    'reports.view'
);

-- Admin User (password: Admin@123)
INSERT INTO users (username, email, password, first_name, last_name, is_active, is_admin)
VALUES ('admin', 'admin@tryerp.com', '$2y$12$FGEtGAHbU3JGaMDshKyFTOflU2WNi8LiNIpUKuLGtRn6iVBR3NetC', 'Super', 'Admin', 1, 1);

INSERT INTO user_roles (user_id, role_id) VALUES (1, 1);

-- Sample Dimensions
INSERT INTO dimensions (name, code, description, is_mandatory, sort_order) VALUES
('Department', 'DEPARTMENT', 'Department dimension', 0, 1),
('Cost Center', 'COST_CENTER', 'Cost center dimension', 0, 2),
('Project', 'PROJECT', 'Project dimension', 0, 3),
('Branch', 'BRANCH', 'Branch/Location dimension', 0, 4),
('Business Unit', 'BU', 'Business unit dimension', 0, 5);

INSERT INTO dimension_values (dimension_id, name, code) VALUES
(1, 'Sales', 'SALES'), (1, 'Marketing', 'MARKETING'),
(1, 'Finance', 'FINANCE'), (1, 'IT', 'IT'),
(1, 'HR', 'HR'), (1, 'Operations', 'OPS'),
(2, 'Cost Center A', 'CC-A'), (2, 'Cost Center B', 'CC-B'),
(2, 'Cost Center C', 'CC-C'),
(3, 'Project Alpha', 'PROJ-A'), (3, 'Project Beta', 'PROJ-B'),
(3, 'Project Gamma', 'PROJ-G'),
(4, 'Mumbai', 'MUM'), (4, 'Delhi', 'DEL'),
(4, 'Bangalore', 'BLR'), (4, 'Pune', 'PUN'),
(5, 'Unit 1', 'BU-1'), (5, 'Unit 2', 'BU-2');

-- Sample Legal Entity
INSERT INTO legal_entities (company_name, legal_name, registration_number, gst_number, pan_number, base_currency, financial_year_start, financial_year_end, country, address, city, state, pincode, phone, email, timezone)
VALUES ('TRY ERP Solutions Pvt Ltd', 'TRY ERP Solutions Private Limited', 'U72900MH2025PTC400001', '27AABCU1234D1Z5', 'AABCU1234D', 'INR', '2025-04-01', '2026-03-31', 'India', '123 Business Park, Andheri East', 'Mumbai', 'Maharashtra', '400093', '+91-22-41234567', 'info@tryerp.com', 'Asia/Kolkata');

-- Fiscal Year 2025-26
INSERT INTO fiscal_years (entity_id, name, start_date, end_date)
VALUES (1, 'FY 2025-26', '2025-04-01', '2026-03-31');

SET @fy1 = LAST_INSERT_ID();

INSERT INTO accounting_periods (entity_id, fiscal_year_id, name, start_date, end_date) VALUES
(1, @fy1, 'Apr 2025', '2025-04-01', '2025-04-30'),
(1, @fy1, 'May 2025', '2025-05-01', '2025-05-31'),
(1, @fy1, 'Jun 2025', '2025-06-01', '2025-06-30'),
(1, @fy1, 'Jul 2025', '2025-07-01', '2025-07-31'),
(1, @fy1, 'Aug 2025', '2025-08-01', '2025-08-31'),
(1, @fy1, 'Sep 2025', '2025-09-01', '2025-09-30'),
(1, @fy1, 'Oct 2025', '2025-10-01', '2025-10-31'),
(1, @fy1, 'Nov 2025', '2025-11-01', '2025-11-30'),
(1, @fy1, 'Dec 2025', '2025-12-01', '2025-12-31'),
(1, @fy1, 'Jan 2026', '2026-01-01', '2026-01-31'),
(1, @fy1, 'Feb 2026', '2026-02-01', '2026-02-28'),
(1, @fy1, 'Mar 2026', '2026-03-01', '2026-03-31');

-- Fiscal Year 2026-27 (current)
INSERT INTO fiscal_years (entity_id, name, start_date, end_date)
VALUES (1, 'FY 2026-27', '2026-04-01', '2027-03-31');

SET @fy2 = LAST_INSERT_ID();

INSERT INTO accounting_periods (entity_id, fiscal_year_id, name, start_date, end_date) VALUES
(1, @fy2, 'Apr 2026', '2026-04-01', '2026-04-30'),
(1, @fy2, 'May 2026', '2026-05-01', '2026-05-31'),
(1, @fy2, 'Jun 2026', '2026-06-01', '2026-06-30'),
(1, @fy2, 'Jul 2026', '2026-07-01', '2026-07-31'),
(1, @fy2, 'Aug 2026', '2026-08-01', '2026-08-31'),
(1, @fy2, 'Sep 2026', '2026-09-01', '2026-09-30'),
(1, @fy2, 'Oct 2026', '2026-10-01', '2026-10-31'),
(1, @fy2, 'Nov 2026', '2026-11-01', '2026-11-30'),
(1, @fy2, 'Dec 2026', '2026-12-01', '2026-12-31'),
(1, @fy2, 'Jan 2027', '2027-01-01', '2027-01-31'),
(1, @fy2, 'Feb 2027', '2027-02-01', '2027-02-28'),
(1, @fy2, 'Mar 2027', '2027-03-01', '2027-03-31');

-- Voucher Sequences for FY 2026-27
INSERT INTO voucher_sequences (entity_id, voucher_type_id, fiscal_year_id, last_number, prefix, format, padding_length, reset_period, description)
SELECT 1, id, @fy2, 0, CONCAT(short_name, '-26-'), '{PREFIX}{NUMBER}{SUFFIX}', 4, 'YEARLY', CONCAT(name, ' sequence (auto)') FROM voucher_types;

-- Chart of Accounts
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
(1, '1404', 'Accumulated Depreciation', 1, 11, 1, 0, 0, 15),
(1, '2000', 'Liabilities', 2, NULL, 0, 0, 0, 16),
(1, '2100', 'Current Liabilities', 2, 16, 0, 0, 0, 17),
(1, '2101', 'Sundry Creditors', 2, 17, 1, 0, 0, 18),
(1, '2102', 'Outstanding Expenses', 2, 17, 1, 0, 0, 19),
(1, '2103', 'GST Payable', 2, 17, 1, 0, 0, 20),
(1, '2104', 'TDS Payable', 2, 17, 1, 0, 0, 21),
(1, '2200', 'Duties & Taxes', 2, 16, 0, 0, 0, 22),
(1, '2300', 'Provisions', 2, 16, 0, 0, 0, 23),
(1, '2400', 'Long Term Liabilities', 2, 16, 0, 0, 0, 24),
(1, '2401', 'Secured Loans', 2, 24, 1, 0, 0, 25),
(1, '3000', 'Equity', 3, NULL, 0, 0, 0, 26),
(1, '3100', 'Capital Account', 3, 26, 0, 0, 0, 27),
(1, '3101', 'Owner Capital', 3, 27, 1, 0, 0, 28),
(1, '3200', 'Reserves & Surplus', 3, 26, 1, 0, 0, 29),
(1, '3300', 'Current Year Profit/Loss', 3, 26, 1, 0, 0, 30),
(1, '4000', 'Income', 4, NULL, 0, 0, 0, 31),
(1, '4100', 'Operating Income', 4, 31, 0, 0, 0, 32),
(1, '4101', 'Sales Revenue', 4, 32, 1, 0, 0, 33),
(1, '4102', 'Service Revenue', 4, 32, 1, 0, 0, 34),
(1, '4200', 'Other Income', 4, 31, 0, 0, 0, 35),
(1, '4201', 'Interest Income', 4, 35, 1, 0, 0, 36),
(1, '4202', 'Discount Received', 4, 35, 1, 0, 0, 37),
(1, '5000', 'Expenses', 5, NULL, 0, 0, 0, 38),
(1, '5100', 'Direct Expenses', 5, 38, 0, 0, 0, 39),
(1, '5101', 'Cost of Goods Sold', 5, 39, 1, 0, 0, 40),
(1, '5102', 'Direct Labor', 5, 39, 1, 0, 0, 41),
(1, '5200', 'Indirect Expenses', 5, 38, 0, 0, 0, 42),
(1, '5201', 'Salary & Wages', 5, 42, 1, 0, 0, 43),
(1, '5202', 'Rent Expense', 5, 42, 1, 0, 0, 44),
(1, '5203', 'Electricity Expense', 5, 42, 1, 0, 0, 45),
(1, '5204', 'Office Supplies', 5, 42, 1, 0, 0, 46),
(1, '5205', 'Travel Expense', 5, 42, 1, 0, 0, 47),
(1, '5206', 'Telephone & Internet', 5, 42, 1, 0, 0, 48),
(1, '5207', 'Professional Fees', 5, 42, 1, 0, 0, 49),
(1, '5208', 'Depreciation', 5, 42, 1, 0, 0, 50),
(1, '5209', 'Bank Charges', 5, 42, 1, 0, 0, 51),
(1, '5210', 'Miscellaneous Expenses', 5, 42, 1, 0, 0, 52),
(1, '5300', 'Administrative Expenses', 5, 38, 0, 0, 0, 53),
(1, '5400', 'Selling & Distribution', 5, 38, 0, 0, 0, 54);

-- Tax Rates
INSERT INTO tax_rates (name, rate, type, is_input, is_output, effective_from) VALUES
('GST 0%', 0.00, 'GST', 1, 1, '2025-04-01'),
('GST 5%', 5.00, 'GST', 1, 1, '2025-04-01'),
('GST 12%', 12.00, 'GST', 1, 1, '2025-04-01'),
('GST 18%', 18.00, 'GST', 1, 1, '2025-04-01'),
('GST 28%', 28.00, 'GST', 1, 1, '2025-04-01'),
('TDS 10%', 10.00, 'CUSTOM', 0, 0, '2025-04-01'),
('TDS 20%', 20.00, 'CUSTOM', 0, 0, '2025-04-01');

-- Sample Notifications
INSERT INTO notifications (user_id, type, title, message, link, is_read, created_at) VALUES
(1, 'welcome', 'Welcome to TRY ERP', 'Your accounting system is ready. Create your first voucher to get started.', '/vouchers/create/JOURNAL', 0, NOW()),
(1, 'system', 'System Ready', 'All modules active. Fiscal Year is ready for transactions.', '/settings', 0, NOW()),
(1, 'info', 'Bank Reconciliation', 'Set up your bank accounts and perform reconciliation.', '/banks/reconciliation', 0, NOW());

-- Sample Approval Workflows
INSERT INTO approval_workflows (entity_id, name, module, min_amount, max_amount, is_active, created_by) VALUES
(1, 'High Value Payments', 'PAYMENT', 100000.00, 999999999.99, 1, 1),
(1, 'Standard Journal', 'JOURNAL', 0.00, 999999.99, 1, 1);

-- Sample Bank Account
INSERT INTO banks (entity_id, account_id, bank_name, branch_name, account_number, account_type, ifsc_code, opening_balance, current_balance, as_on_date, is_active, created_by)
SELECT 1, id, 'HDFC Bank', 'Andheri East', 'HDFC1234567890', 'CURRENT', 'HDFC0001234', 500000.00, 500000.00, CURDATE(), 1, 1
FROM chart_of_accounts WHERE entity_id = 1 AND account_code = '1103';

-- ============================================================
-- INSTALLATION COMPLETE
-- ============================================================
SELECT 'INSTALLATION COMPLETE' AS status;
SELECT CONCAT('Users: ', COUNT(*)) AS info FROM users;
SELECT CONCAT('Accounts: ', COUNT(*)) AS info FROM chart_of_accounts;
SELECT CONCAT('Permissions: ', COUNT(*)) AS info FROM permissions;
