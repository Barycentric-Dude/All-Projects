-- =====================================================
-- Payroll Management System - MySQL Database Schema
-- Designed for Indian Payroll Compliance
-- =====================================================

CREATE DATABASE IF NOT EXISTS payroll_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE payroll_db;

-- =====================================================
-- 1. COMPANIES & LOCATIONS (Multi-company support)
-- =====================================================

CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    pan VARCHAR(10) UNIQUE,
    tan VARCHAR(11),
    gstin VARCHAR(15),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    country VARCHAR(50) DEFAULT 'India',
    phone VARCHAR(20),
    email VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    pf_registration VARCHAR(50),
    esi_registration VARCHAR(50),
    pt_registration VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

-- =====================================================
-- 2. USERS & AUTHENTICATION
-- =====================================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'hr_manager', 'employee') NOT NULL DEFAULT 'employee',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    failed_login_attempts INT DEFAULT 0,
    locked_until TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE password_reset_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    is_used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================================
-- 3. DEPARTMENTS & DESIGNATIONS
-- =====================================================

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    head_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE designations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    level INT DEFAULT 1,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

-- =====================================================
-- 4. EMPLOYEES
-- =====================================================

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    location_id INT,
    department_id INT,
    designation_id INT,
    employee_code VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100),
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    blood_group VARCHAR(5),
    marital_status ENUM('single', 'married', 'divorced', 'widowed'),
    
    -- Government IDs
    pan VARCHAR(10),
    aadhaar VARCHAR(14),
    uan VARCHAR(12),
    esi_number VARCHAR(20),
    
    -- Bank Details
    bank_name VARCHAR(100),
    account_number VARCHAR(50),
    ifsc_code VARCHAR(11),
    branch_name VARCHAR(100),
    
    -- Employment Details
    date_of_joining DATE NOT NULL,
    date_of_exit DATE,
    employment_type ENUM('permanent', 'contract', 'intern', 'part-time') DEFAULT 'permanent',
    status ENUM('active', 'inactive', 'terminated', 'resigned', 'on_leave') DEFAULT 'active',
    
    -- Address
    current_address TEXT,
    current_city VARCHAR(100),
    current_state VARCHAR(100),
    current_pincode VARCHAR(10),
    permanent_address TEXT,
    permanent_city VARCHAR(100),
    permanent_state VARCHAR(100),
    permanent_pincode VARCHAR(10),
    
    -- Emergency Contact
    emergency_contact_name VARCHAR(200),
    emergency_contact_phone VARCHAR(20),
    emergency_contact_relation VARCHAR(50),
    
    -- CTC
    ctc DECIMAL(12, 2) DEFAULT 0.00,
    
    -- Profile
    profile_photo VARCHAR(500),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (company_id) REFERENCES companies(id),
    FOREIGN KEY (location_id) REFERENCES locations(id),
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (designation_id) REFERENCES designations(id)
);

-- =====================================================
-- 5. DOCUMENTS
-- =====================================================

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    document_type ENUM('aadhaar', 'pan', 'passport', 'degree', 'experience_letter', 'resignation_letter', 'other') NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT,
    mime_type VARCHAR(100),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================================
-- 6. SALARY COMPONENTS (Dynamic Formula Engine)
-- =====================================================

CREATE TABLE salary_components (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50) NOT NULL,
    type ENUM('earning', 'deduction') NOT NULL,
    category VARCHAR(50),
    formula TEXT NOT NULL,
    sequence_order INT DEFAULT 0,
    is_system_defined BOOLEAN DEFAULT FALSE,
    is_mandatory BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    effective_from DATE DEFAULT (CURRENT_DATE),
    effective_to DATE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    UNIQUE KEY unique_company_component_code (company_id, code)
);

CREATE TABLE salary_component_dependencies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    component_id INT NOT NULL,
    depends_on_component_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (component_id) REFERENCES salary_components(id) ON DELETE CASCADE,
    FOREIGN KEY (depends_on_component_id) REFERENCES salary_components(id) ON DELETE CASCADE,
    UNIQUE KEY unique_dependency (component_id, depends_on_component_id)
);

CREATE TABLE salary_component_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    component_id INT NOT NULL,
    old_formula TEXT,
    new_formula TEXT,
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (component_id) REFERENCES salary_components(id) ON DELETE CASCADE
);

-- =====================================================
-- 7. EMPLOYEE SALARY STRUCTURE (Overrides per employee)
-- =====================================================

CREATE TABLE employee_salary_structure (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    component_id INT NOT NULL,
    fixed_amount DECIMAL(12, 2) DEFAULT 0.00,
    percentage DECIMAL(5, 2),
    is_custom BOOLEAN DEFAULT FALSE,
    effective_from DATE DEFAULT (CURRENT_DATE),
    effective_to DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (component_id) REFERENCES salary_components(id) ON DELETE CASCADE,
    UNIQUE KEY unique_employee_component (employee_id, component_id)
);

-- =====================================================
-- 8. ATTENDANCE
-- =====================================================

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    check_in TIME,
    check_out TIME,
    status ENUM('present', 'absent', 'half_day', 'late', 'on_leave', 'holiday', 'week_off') DEFAULT 'present',
    working_hours DECIMAL(4, 2) DEFAULT 0.00,
    overtime_hours DECIMAL(4, 2) DEFAULT 0.00,
    late_minutes INT DEFAULT 0,
    source ENUM('manual', 'biometric', 'api', 'web') DEFAULT 'manual',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE KEY unique_employee_date (employee_id, attendance_date)
);

CREATE TABLE holidays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    holiday_date DATE NOT NULL,
    holiday_type ENUM('national', 'state', 'optional', 'company') DEFAULT 'national',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

-- =====================================================
-- 9. LEAVE MANAGEMENT
-- =====================================================

CREATE TABLE leave_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    description TEXT,
    max_days_per_year INT DEFAULT 0,
    carry_forward_allowed BOOLEAN DEFAULT FALSE,
    max_carry_forward_days INT DEFAULT 0,
    is_paid BOOLEAN DEFAULT TRUE,
    requires_approval BOOLEAN DEFAULT TRUE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE leave_allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    leave_type_id INT NOT NULL,
    year INT NOT NULL,
    allocated_days DECIMAL(5, 2) NOT NULL,
    used_days DECIMAL(5, 2) DEFAULT 0.00,
    balance_days DECIMAL(5, 2) GENERATED ALWAYS AS (allocated_days - used_days) STORED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (leave_type_id) REFERENCES leave_types(id),
    UNIQUE KEY unique_employee_leave_year (employee_id, leave_type_id, year)
);

CREATE TABLE leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    leave_type_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_days DECIMAL(5, 2) NOT NULL,
    reason TEXT,
    status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending',
    applied_by INT NOT NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (leave_type_id) REFERENCES leave_types(id),
    FOREIGN KEY (applied_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- =====================================================
-- 10. PAYROLL
-- =====================================================

CREATE TABLE payroll_runs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    status ENUM('draft', 'processing', 'completed', 'locked') DEFAULT 'draft',
    total_employees INT DEFAULT 0,
    total_earnings DECIMAL(14, 2) DEFAULT 0.00,
    total_deductions DECIMAL(14, 2) DEFAULT 0.00,
    total_net_pay DECIMAL(14, 2) DEFAULT 0.00,
    processed_by INT,
    processed_at TIMESTAMP NULL,
    locked_by INT,
    locked_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    FOREIGN KEY (processed_by) REFERENCES users(id),
    FOREIGN KEY (locked_by) REFERENCES users(id),
    UNIQUE KEY unique_company_month_year (company_id, month, year)
);

CREATE TABLE payroll_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payroll_run_id INT NOT NULL,
    employee_id INT NOT NULL,
    gross_salary DECIMAL(12, 2) DEFAULT 0.00,
    total_earnings DECIMAL(12, 2) DEFAULT 0.00,
    total_deductions DECIMAL(12, 2) DEFAULT 0.00,
    net_salary DECIMAL(12, 2) DEFAULT 0.00,
    days_worked INT DEFAULT 0,
    days_present INT DEFAULT 0,
    days_absent INT DEFAULT 0,
    days_leave INT DEFAULT 0,
    lop_days INT DEFAULT 0,
    lop_amount DECIMAL(12, 2) DEFAULT 0.00,
    status ENUM('draft', 'processed', 'paid', 'rejected') DEFAULT 'draft',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (payroll_run_id) REFERENCES payroll_runs(id) ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    UNIQUE KEY unique_payroll_employee (payroll_run_id, employee_id)
);

CREATE TABLE payroll_component_values (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payroll_record_id INT NOT NULL,
    component_id INT NOT NULL,
    value DECIMAL(12, 2) DEFAULT 0.00,
    formula_used TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (payroll_record_id) REFERENCES payroll_records(id) ON DELETE CASCADE,
    FOREIGN KEY (component_id) REFERENCES salary_components(id)
);

CREATE TABLE payslips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payroll_record_id INT NOT NULL,
    employee_id INT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    file_path VARCHAR(500),
    is_emailed BOOLEAN DEFAULT FALSE,
    emailed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (payroll_record_id) REFERENCES payroll_records(id) ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    UNIQUE KEY unique_employee_month_year (employee_id, month, year)
);

-- =====================================================
-- 11. TAX DECLARATIONS
-- =====================================================

CREATE TABLE tax_regimes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    financial_year INT NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_regime_year (name, financial_year)
);

CREATE TABLE tax_declarations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    financial_year INT NOT NULL,
    regime ENUM('old', 'new') DEFAULT 'old',
    section_80c DECIMAL(12, 2) DEFAULT 0.00,
    section_80d DECIMAL(12, 2) DEFAULT 0.00,
    section_80tta DECIMAL(12, 2) DEFAULT 0.00,
    hra_actual DECIMAL(12, 2) DEFAULT 0.00,
    lta DECIMAL(12, 2) DEFAULT 0.00,
    home_loan_interest DECIMAL(12, 2) DEFAULT 0.00,
    nps_contribution DECIMAL(12, 2) DEFAULT 0.00,
    other_exemptions DECIMAL(12, 2) DEFAULT 0.00,
    other_investments DECIMAL(12, 2) DEFAULT 0.00,
    status ENUM('draft', 'submitted', 'verified', 'rejected') DEFAULT 'draft',
    submitted_at TIMESTAMP NULL,
    verified_by INT,
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id),
    UNIQUE KEY unique_employee_year (employee_id, financial_year)
);

-- =====================================================
-- 12. REIMBURSEMENTS & EXPENSES
-- =====================================================

CREATE TABLE reimbursement_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    max_amount DECIMAL(12, 2),
    requires_bill BOOLEAN DEFAULT TRUE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE reimbursements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    reimbursement_type_id INT NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    expense_date DATE NOT NULL,
    description TEXT,
    bill_file VARCHAR(500),
    status ENUM('pending', 'approved', 'rejected', 'paid') DEFAULT 'pending',
    applied_by INT NOT NULL,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    rejection_reason TEXT,
    payroll_month INT,
    payroll_year INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (reimbursement_type_id) REFERENCES reimbursement_types(id),
    FOREIGN KEY (applied_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
);

-- =====================================================
-- 13. STATUTORY COMPLIANCE
-- =====================================================

CREATE TABLE pf_rates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    employee_contribution DECIMAL(5, 4) DEFAULT 0.12,
    employer_contribution DECIMAL(5, 4) DEFAULT 0.12,
    edc_rate DECIMAL(5, 4) DEFAULT 0.0065,
    admin_charges_rate DECIMAL(5, 4) DEFAULT 0.0050,
    edli_rate DECIMAL(5, 4) DEFAULT 0.0050,
    max_wage_ceiling DECIMAL(10, 2) DEFAULT 15000.00,
    effective_from DATE DEFAULT (CURRENT_DATE),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE esi_rates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    employee_contribution DECIMAL(5, 4) DEFAULT 0.0075,
    employer_contribution DECIMAL(5, 4) DEFAULT 0.0325,
    wage_ceiling DECIMAL(10, 2) DEFAULT 21000.00,
    effective_from DATE DEFAULT (CURRENT_DATE),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE pt_rates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    state VARCHAR(100) NOT NULL,
    slab_from DECIMAL(12, 2) NOT NULL,
    slab_to DECIMAL(12, 2),
    amount DECIMAL(10, 2) NOT NULL,
    frequency ENUM('monthly', 'half_yearly', 'yearly') DEFAULT 'monthly',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tds_slabs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    financial_year INT NOT NULL,
    regime ENUM('old', 'new') NOT NULL,
    age_group ENUM('general', 'senior', 'super_senior') DEFAULT 'general',
    slab_from DECIMAL(12, 2) NOT NULL,
    slab_to DECIMAL(12, 2),
    rate DECIMAL(5, 4) NOT NULL,
    cess_rate DECIMAL(5, 4) DEFAULT 0.04,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE statutory_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    report_type ENUM('pf', 'esi', 'pt', 'tds', 'form16', 'challan') NOT NULL,
    month INT,
    year INT,
    file_path VARCHAR(500),
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    generated_by INT,
    FOREIGN KEY (company_id) REFERENCES companies(id),
    FOREIGN KEY (generated_by) REFERENCES users(id)
);

-- =====================================================
-- 14. AUDIT LOGS
-- =====================================================

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- 15. ACCOUNTING INTEGRATION
-- =====================================================

CREATE TABLE journal_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payroll_run_id INT NOT NULL,
    entry_date DATE NOT NULL,
    description TEXT,
    debit_account VARCHAR(50),
    credit_account VARCHAR(50),
    debit_amount DECIMAL(14, 2) DEFAULT 0.00,
    credit_amount DECIMAL(14, 2) DEFAULT 0.00,
    reference VARCHAR(100),
    status ENUM('draft', 'posted', 'reversed') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (payroll_run_id) REFERENCES payroll_runs(id) ON DELETE CASCADE
);

-- =====================================================
-- INDEXES FOR PERFORMANCE
-- =====================================================

CREATE INDEX idx_employees_company ON employees(company_id);
CREATE INDEX idx_employees_status ON employees(status);
CREATE INDEX idx_employees_department ON employees(department_id);
CREATE INDEX idx_attendance_employee_date ON attendance(employee_id, attendance_date);
CREATE INDEX idx_payroll_records_run ON payroll_records(payroll_run_id);
CREATE INDEX idx_payroll_records_employee ON payroll_records(employee_id);
CREATE INDEX idx_leaves_employee ON leaves(employee_id);
CREATE INDEX idx_leaves_status ON leaves(status);
CREATE INDEX idx_reimbursements_employee ON reimbursements(employee_id);
CREATE INDEX idx_reimbursements_status ON reimbursements(status);
CREATE INDEX idx_audit_logs_entity ON audit_logs(entity_type, entity_id);
CREATE INDEX idx_payslips_employee ON payslips(employee_id, month, year);
