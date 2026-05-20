-- ============================================================
-- TRY ERP - Full Database Schema
-- Multi Legal Entity Accounting System
-- MySQL 8.0+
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
    prefix VARCHAR(20) NOT NULL,
    suffix VARCHAR(20) DEFAULT '',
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

-- Dimension linking for voucher lines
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

-- Add FK from voucher_lines to tax_rates
ALTER TABLE voucher_lines ADD FOREIGN KEY (tax_rate_id) REFERENCES tax_rates(id) ON DELETE SET NULL;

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
