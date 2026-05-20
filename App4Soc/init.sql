-- Society ERP Database Schema
CREATE DATABASE IF NOT EXISTS society_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE society_erp;

-- =============================================
-- MASTER TABLES
-- =============================================

CREATE TABLE societies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_code VARCHAR(20) UNIQUE NOT NULL,
    society_name VARCHAR(200) NOT NULL,
    registration_no VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    contact_no VARCHAR(20),
    email VARCHAR(100),
    no_of_buildings INT DEFAULT 1,
    total_flats INT DEFAULT 0,
    bank_name VARCHAR(200),
    bank_account VARCHAR(50),
    bank_ifsc VARCHAR(20),
    gst_no VARCHAR(50),
    pan_no VARCHAR(20),
    logo VARCHAR(255),
    billing_cycle ENUM('monthly','quarterly','yearly') DEFAULT 'monthly',
    currency VARCHAR(10) DEFAULT 'INR',
    status ENUM('active','inactive') DEFAULT 'active',
    subscription_expiry DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) UNIQUE NOT NULL,
    role_slug VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO roles (role_name, role_slug, description) VALUES
('Super Admin', 'super_admin', 'Platform owner with full access'),
('Chairman', 'chairman', 'Society committee chairman'),
('Secretary', 'secretary', 'Society secretary'),
('Treasurer', 'treasurer', 'Society treasurer'),
('Flat Owner', 'flat_owner', 'Flat owner/resident'),
('Tenant', 'tenant', 'Rental tenant'),
('Security', 'security', 'Security staff');

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT,
    role_id INT NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    mobile VARCHAR(20),
    full_name VARCHAR(200) NOT NULL,
    photo VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- FLAT & OWNER MANAGEMENT
-- =============================================

CREATE TABLE wings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    wing_name VARCHAR(50) NOT NULL,
    total_floors INT DEFAULT 0,
    flats_per_floor INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE flat_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    type_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE flats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    wing_id INT,
    flat_number VARCHAR(50) NOT NULL,
    floor_number INT DEFAULT 0,
    flat_type_id INT,
    built_up_area DECIMAL(10,2) DEFAULT 0,
    carpet_area DECIMAL(10,2) DEFAULT 0,
    super_built_up_area DECIMAL(10,2) DEFAULT 0,
    parking_slots INT DEFAULT 0,
    ownership_status ENUM('owned','rented','vacant') DEFAULT 'vacant',
    occupancy_status ENUM('owner','tenant','vacant') DEFAULT 'vacant',
    water_meter_no VARCHAR(50),
    electric_meter_no VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (wing_id) REFERENCES wings(id) ON DELETE SET NULL,
    FOREIGN KEY (flat_type_id) REFERENCES flat_types(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE owners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    flat_id INT,
    owner_name VARCHAR(200) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    aadhaar_no VARCHAR(20),
    pan_no VARCHAR(20),
    family_members INT DEFAULT 0,
    emergency_contact VARCHAR(20),
    occupation VARCHAR(100),
    photo VARCHAR(255),
    purchase_date DATE,
    sale_date DATE,
    is_current TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE owner_vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    vehicle_type ENUM('car','bike','scooter','other') DEFAULT 'car',
    vehicle_number VARCHAR(20) NOT NULL,
    vehicle_model VARCHAR(100),
    parking_slot_no VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE flat_transfer_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flat_id INT NOT NULL,
    from_owner_id INT,
    to_owner_id INT,
    transfer_date DATE NOT NULL,
    transfer_type ENUM('sale','gift','inheritance','other') DEFAULT 'sale',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE CASCADE,
    FOREIGN KEY (from_owner_id) REFERENCES owners(id) ON DELETE SET NULL,
    FOREIGN KEY (to_owner_id) REFERENCES owners(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE co_owners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    co_owner_name VARCHAR(200) NOT NULL,
    relation VARCHAR(50),
    mobile VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- TENANT MANAGEMENT
-- =============================================

CREATE TABLE tenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    flat_id INT NOT NULL,
    owner_id INT,
    tenant_name VARCHAR(200) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    aadhaar_no VARCHAR(20),
    family_members INT DEFAULT 0,
    police_verification_status ENUM('pending','verified','not_required') DEFAULT 'pending',
    rental_start_date DATE,
    rental_end_date DATE,
    agreement_file VARCHAR(255),
    monthly_rent DECIMAL(10,2) DEFAULT 0,
    status ENUM('pending','approved','rejected','active','inactive') DEFAULT 'pending',
    approved_by INT,
    approved_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE CASCADE,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE tenant_family (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    member_name VARCHAR(200) NOT NULL,
    relation VARCHAR(50),
    age INT,
    mobile VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- MAINTENANCE BILLING
-- =============================================

CREATE TABLE maintenance_heads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    head_name VARCHAR(200) NOT NULL,
    head_code VARCHAR(50),
    charge_type ENUM('fixed','area_based','usage_based','hybrid') DEFAULT 'fixed',
    calculation_type ENUM('per_flat','per_sqft','per_unit','percentage') DEFAULT 'per_flat',
    default_amount DECIMAL(10,2) DEFAULT 0,
    is_mandatory TINYINT(1) DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE maintenance_bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    flat_id INT NOT NULL,
    bill_no VARCHAR(50) NOT NULL,
    bill_month DATE NOT NULL,
    due_date DATE,
    opening_arrears DECIMAL(10,2) DEFAULT 0,
    current_charges DECIMAL(10,2) DEFAULT 0,
    penalty DECIMAL(10,2) DEFAULT 0,
    adjustments DECIMAL(10,2) DEFAULT 0,
    total_payable DECIMAL(10,2) DEFAULT 0,
    total_paid DECIMAL(10,2) DEFAULT 0,
    closing_balance DECIMAL(10,2) DEFAULT 0,
    status ENUM('draft','generated','partial','paid','overdue','cancelled') DEFAULT 'draft',
    generated_by INT,
    generated_at DATETIME,
    paid_at DATETIME,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE CASCADE,
    FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE bill_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT NOT NULL,
    head_id INT,
    head_name VARCHAR(200),
    amount DECIMAL(10,2) DEFAULT 0,
    calculation_details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bill_id) REFERENCES maintenance_bills(id) ON DELETE CASCADE,
    FOREIGN KEY (head_id) REFERENCES maintenance_heads(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    bill_id INT,
    flat_id INT NOT NULL,
    receipt_no VARCHAR(50) NOT NULL,
    receipt_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','bank_transfer','cheque','upi','card','online') DEFAULT 'cash',
    transaction_id VARCHAR(100),
    bank_name VARCHAR(200),
    cheque_no VARCHAR(50),
    cheque_date DATE,
    notes TEXT,
    received_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (bill_id) REFERENCES maintenance_bills(id) ON DELETE SET NULL,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE CASCADE,
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- ACCOUNTING MODULE
-- =============================================

CREATE TABLE account_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    group_name VARCHAR(200) NOT NULL,
    group_type ENUM('assets','liabilities','income','expenses','equity') NOT NULL,
    parent_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES account_groups(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    group_id INT,
    account_name VARCHAR(200) NOT NULL,
    account_code VARCHAR(50),
    opening_balance DECIMAL(10,2) DEFAULT 0,
    balance_type ENUM('dr','cr') DEFAULT 'dr',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (group_id) REFERENCES account_groups(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    voucher_no VARCHAR(50) NOT NULL,
    voucher_date DATE NOT NULL,
    voucher_type ENUM('receipt','payment','journal','contra') NOT NULL,
    narration TEXT,
    total_amount DECIMAL(10,2) DEFAULT 0,
    status ENUM('draft','posted','cancelled') DEFAULT 'draft',
    created_by INT,
    approved_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE voucher_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_id INT NOT NULL,
    account_id INT,
    ledger_side ENUM('dr','cr') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    narration TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE ledger_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    account_id INT,
    voucher_id INT,
    entry_date DATE NOT NULL,
    ledger_side ENUM('dr','cr') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    running_balance DECIMAL(10,2) DEFAULT 0,
    narration TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- EXPENSE MANAGEMENT
-- =============================================

CREATE TABLE vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    vendor_name VARCHAR(200) NOT NULL,
    contact_person VARCHAR(200),
    mobile VARCHAR(20),
    email VARCHAR(100),
    gst_no VARCHAR(50),
    address TEXT,
    service_type VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    vendor_id INT,
    expense_date DATE NOT NULL,
    invoice_no VARCHAR(100),
    expense_head VARCHAR(200),
    amount DECIMAL(10,2) NOT NULL,
    gst_amount DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) DEFAULT 0,
    payment_status ENUM('pending','paid','partial','cancelled') DEFAULT 'pending',
    payment_date DATE,
    payment_method VARCHAR(50),
    bill_file VARCHAR(255),
    remarks TEXT,
    approved_by INT,
    approved_at DATETIME,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- STAFF & PAYROLL
-- =============================================

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    staff_name VARCHAR(200) NOT NULL,
    staff_type ENUM('security','cleaning','electrician','plumber','gardener','admin','other') DEFAULT 'other',
    mobile VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    aadhaar_no VARCHAR(20),
    photo VARCHAR(255),
    joining_date DATE,
    basic_salary DECIMAL(10,2) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    staff_id INT NOT NULL,
    salary_month DATE NOT NULL,
    basic_salary DECIMAL(10,2) DEFAULT 0,
    allowances DECIMAL(10,2) DEFAULT 0,
    deductions DECIMAL(10,2) DEFAULT 0,
    net_salary DECIMAL(10,2) DEFAULT 0,
    payment_status ENUM('pending','paid','cancelled') DEFAULT 'pending',
    payment_date DATE,
    payment_method VARCHAR(50),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE staff_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present','absent','leave','half_day') DEFAULT 'present',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- COMPLAINT MANAGEMENT
-- =============================================

CREATE TABLE complaint_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    category_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    flat_id INT,
    user_id INT NOT NULL,
    category_id INT,
    subject VARCHAR(200) NOT NULL,
    description TEXT,
    priority ENUM('low','medium','high','urgent') DEFAULT 'medium',
    status ENUM('open','assigned','in_progress','resolved','closed') DEFAULT 'open',
    assigned_to INT,
    resolution_notes TEXT,
    resolved_at DATETIME,
    closed_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES complaint_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- NOTICE BOARD
-- =============================================

CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    notice_type ENUM('general','emergency','maintenance','meeting','event') DEFAULT 'general',
    priority ENUM('normal','important','urgent') DEFAULT 'normal',
    attachment VARCHAR(255),
    status ENUM('draft','published','archived') DEFAULT 'draft',
    published_by INT,
    published_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (published_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- VISITOR & SECURITY
-- =============================================

CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    visitor_name VARCHAR(200) NOT NULL,
    contact_no VARCHAR(20),
    flat_id INT,
    purpose VARCHAR(200),
    vehicle_no VARCHAR(50),
    person_to_meet VARCHAR(200),
    entry_time DATETIME NOT NULL,
    exit_time DATETIME,
    pass_no VARCHAR(50),
    id_proof VARCHAR(255),
    remarks TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE parcels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    flat_id INT,
    courier_company VARCHAR(100),
    tracking_no VARCHAR(100),
    received_by INT,
    recipient_name VARCHAR(200),
    status ENUM('received','delivered','returned') DEFAULT 'received',
    received_at DATETIME NOT NULL,
    delivered_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL,
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- DOCUMENTS
-- =============================================

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    document_type ENUM('society_registration','agm_minutes','flat_agreement','tenant_agreement','bill','invoice','other') DEFAULT 'other',
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- AUDIT & LOGGING
-- =============================================

CREATE TABLE audit_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    society_id INT,
    user_id INT,
    action VARCHAR(50) NOT NULL,
    module VARCHAR(50),
    reference_id INT,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    society_id INT,
    user_id INT,
    activity_type VARCHAR(50),
    activity TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- NOTIFICATIONS
-- =============================================

CREATE TABLE notifications (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    user_id INT,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    notification_type ENUM('email','sms','whatsapp','in_app') DEFAULT 'in_app',
    reference_module VARCHAR(50),
    reference_id INT,
    is_read TINYINT(1) DEFAULT 0,
    sent_at DATETIME,
    read_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- PARKING SLOTS
-- =============================================

CREATE TABLE parking_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    society_id INT NOT NULL,
    flat_id INT,
    slot_number VARCHAR(50) NOT NULL,
    slot_type ENUM('car','bike','visitor') DEFAULT 'car',
    status ENUM('available','allocated','reserved') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (society_id) REFERENCES societies(id) ON DELETE CASCADE,
    FOREIGN KEY (flat_id) REFERENCES flats(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- INDEXES
-- =============================================

CREATE INDEX idx_flats_society ON flats(society_id);
CREATE INDEX idx_flats_wing ON flats(wing_id);
CREATE INDEX idx_owners_society ON owners(society_id);
CREATE INDEX idx_owners_flat ON owners(flat_id);
CREATE INDEX idx_tenants_society ON tenants(society_id);
CREATE INDEX idx_tenants_flat ON tenants(flat_id);
CREATE INDEX idx_bills_society ON maintenance_bills(society_id);
CREATE INDEX idx_bills_flat ON maintenance_bills(flat_id);
CREATE INDEX idx_bills_month ON maintenance_bills(bill_month);
CREATE INDEX idx_receipts_society ON receipts(society_id);
CREATE INDEX idx_receipts_bill ON receipts(bill_id);
CREATE INDEX idx_vouchers_society ON vouchers(society_id);
CREATE INDEX idx_ledger_society ON ledger_entries(society_id);
CREATE INDEX idx_ledger_account ON ledger_entries(account_id);
CREATE INDEX idx_ledger_date ON ledger_entries(entry_date);
CREATE INDEX idx_complaints_society ON complaints(society_id);
CREATE INDEX idx_notices_society ON notices(society_id);
CREATE INDEX idx_audit_user ON audit_logs(user_id);
CREATE INDEX idx_audit_society ON audit_logs(society_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);

-- =============================================
-- SEED DATA
-- =============================================

-- Create demo society
INSERT INTO societies (society_code, society_name, address, city, state, pincode, contact_no, email, no_of_buildings, total_flats, billing_cycle, currency, status) VALUES
('SOC001', 'Green Valley Apartments', '123, MG Road', 'Mumbai', 'Maharashtra', '400001', '9876543210', 'greenvalley@example.com', 4, 120, 'monthly', 'INR', 'active');

-- Default account groups for society
INSERT INTO account_groups (society_id, group_name, group_type) VALUES
(1, 'Current Assets', 'assets'),
(1, 'Fixed Assets', 'assets'),
(1, 'Current Liabilities', 'liabilities'),
(1, 'Capital Account', 'equity'),
(1, 'Maintenance Income', 'income'),
(1, 'Other Income', 'income'),
(1, 'Operating Expenses', 'expenses'),
(1, 'Administrative Expenses', 'expenses');

-- Default accounts for society
INSERT INTO accounts (society_id, group_id, account_name, account_code, opening_balance, balance_type) VALUES
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Current Assets' LIMIT 1), 'Cash in Hand', 'CA-001', 50000, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Current Assets' LIMIT 1), 'Bank Account', 'CA-002', 500000, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Current Liabilities' LIMIT 1), 'Security Deposits', 'CL-001', 0, 'cr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Capital Account' LIMIT 1), 'Capital Fund', 'EQ-001', 0, 'cr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Maintenance Income' LIMIT 1), 'Maintenance Charges', 'IN-001', 0, 'cr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Maintenance Income' LIMIT 1), 'Parking Charges', 'IN-002', 0, 'cr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Maintenance Income' LIMIT 1), 'Water Charges', 'IN-003', 0, 'cr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Operating Expenses' LIMIT 1), 'Electricity Charges', 'EX-001', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Operating Expenses' LIMIT 1), 'Water Supply', 'EX-002', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Operating Expenses' LIMIT 1), 'Security Services', 'EX-003', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Operating Expenses' LIMIT 1), 'Cleaning & Housekeeping', 'EX-004', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Operating Expenses' LIMIT 1), 'Lift Maintenance', 'EX-005', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Administrative Expenses' LIMIT 1), 'Salary & Wages', 'AD-001', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Administrative Expenses' LIMIT 1), 'Office Expenses', 'AD-002', 0, 'dr'),
(1, (SELECT id FROM account_groups WHERE society_id=1 AND group_name='Administrative Expenses' LIMIT 1), 'Legal & Professional', 'AD-003', 0, 'dr');

-- Default maintenance heads
INSERT INTO maintenance_heads (society_id, head_name, head_code, charge_type, calculation_type, default_amount, is_mandatory, is_active, sort_order) VALUES
(1, 'Maintenance Charges', 'MAINT', 'area_based', 'per_sqft', 2.50, 1, 1, 1),
(1, 'Sinking Fund', 'SINK', 'fixed', 'per_flat', 500, 1, 1, 2),
(1, 'Water Charges', 'WATER', 'fixed', 'per_flat', 300, 1, 1, 3),
(1, 'Security Charges', 'SEC', 'fixed', 'per_flat', 400, 1, 1, 4),
(1, 'Common Electricity', 'ELEC', 'fixed', 'per_flat', 350, 1, 1, 5),
(1, 'Lift Maintenance', 'LIFT', 'fixed', 'per_flat', 200, 1, 1, 6),
(1, 'Garden Maintenance', 'GARDEN', 'fixed', 'per_flat', 100, 0, 1, 7),
(1, 'Festival Fund', 'FEST', 'fixed', 'per_flat', 50, 0, 1, 8);

-- Wings
INSERT INTO wings (society_id, wing_name, total_floors, flats_per_floor) VALUES
(1, 'A', 10, 3),
(1, 'B', 10, 3),
(1, 'C', 10, 3),
(1, 'D', 10, 3);

-- Flat types
INSERT INTO flat_types (society_id, type_name, description) VALUES
(1, '1 BHK', 'One Bedroom Hall Kitchen'),
(1, '2 BHK', 'Two Bedroom Hall Kitchen'),
(1, '3 BHK', 'Three Bedroom Hall Kitchen');

-- Sample flats (30 flats across wings)
INSERT INTO flats (society_id, wing_id, flat_number, floor_number, built_up_area, carpet_area, occupancy_status) VALUES
(1, 1, '101', 1, 650, 500, 'owner'), (1, 1, '102', 1, 750, 580, 'owner'), (1, 1, '103', 1, 650, 500, 'owner'),
(1, 1, '201', 2, 650, 500, 'owner'), (1, 1, '202', 2, 750, 580, 'vacant'), (1, 1, '203', 2, 650, 500, 'owner'),
(1, 2, '101', 1, 650, 500, 'owner'), (1, 2, '102', 1, 750, 580, 'owner'), (1, 2, '103', 1, 650, 500, 'tenant'),
(1, 2, '201', 2, 750, 580, 'owner'), (1, 2, '202', 2, 650, 500, 'vacant'), (1, 2, '203', 2, 750, 580, 'owner');

-- Sample owners
INSERT INTO owners (society_id, flat_id, owner_name, mobile, email, family_members, is_current) VALUES
(1, 1, 'Rajesh Sharma', '9876543211', 'rajesh@example.com', 4, 1),
(1, 2, 'Priya Patel', '9876543212', 'priya@example.com', 3, 1),
(1, 3, 'Amit Singh', '9876543213', 'amit@example.com', 2, 1),
(1, 4, 'Sunita Gupta', '9876543214', 'sunita@example.com', 5, 1),
(1, 6, 'Vikram Reddy', '9876543216', 'vikram@example.com', 3, 1),
(1, 7, 'Anita Desai', '9876543217', 'anita@example.com', 4, 1),
(1, 8, 'Rahul Verma', '9876543218', 'rahul@example.com', 3, 1),
(1, 10, 'Deepa Nair', '9876543220', 'deepa@example.com', 2, 1),
(1, 12, 'Karan Mehta', '9876543222', 'karan@example.com', 4, 1);

-- Create users: Super Admin, Chairman, Secretary
-- Passwords are hashed with password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (society_id, role_id, username, password, email, mobile, full_name, is_active) VALUES
(NULL, (SELECT id FROM roles WHERE role_slug='super_admin' LIMIT 1), 'super', '$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m', 'admin@societyerp.com', '9999999999', 'Super Admin', 1),
(1, (SELECT id FROM roles WHERE role_slug='chairman' LIMIT 1), 'chairman', '$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m', 'chairman@example.com', '9876543230', 'Mr. Chairman', 1),
(1, (SELECT id FROM roles WHERE role_slug='secretary' LIMIT 1), 'secretary', '$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m', 'secretary@example.com', '9876543231', 'Mr. Secretary', 1),
(1, (SELECT id FROM roles WHERE role_slug='treasurer' LIMIT 1), 'treasurer', '$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m', 'treasurer@example.com', '9876543232', 'Mr. Treasurer', 1);

-- Create owner user accounts for sample flats
INSERT INTO users (society_id, role_id, username, password, email, mobile, full_name, is_active) VALUES
(1, (SELECT id FROM roles WHERE role_slug='flat_owner' LIMIT 1), 'OWN1', '$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m', 'rajesh@example.com', '9876543211', 'Rajesh Sharma', 1),
(1, (SELECT id FROM roles WHERE role_slug='flat_owner' LIMIT 1), 'OWN2', '$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m', 'priya@example.com', '9876543212', 'Priya Patel', 1);

-- Complaint categories
INSERT INTO complaint_categories (society_id, category_name) VALUES
(1, 'Water'), (1, 'Electricity'), (1, 'Lift'), (1, 'Parking'),
(1, 'Security'), (1, 'Housekeeping'), (1, 'Noise'), (1, 'Leakage'), (1, 'Other');

-- Sample notices
INSERT INTO notices (society_id, title, content, notice_type, priority, status, published_at) VALUES
(1, 'Monthly Maintenance Due', 'Dear Residents, This is a reminder that monthly maintenance dues for this month are due by 10th. Please pay at the earliest.', 'maintenance', 'normal', 'published', NOW()),
(1, 'Water Supply Schedule', 'Water supply will be available from 6 AM to 8 AM and 6 PM to 8 PM daily due to conservation efforts.', 'general', 'normal', 'published', NOW()),
(1, 'AGM Meeting Notice', 'The Annual General Meeting is scheduled for next Sunday at 10 AM in the Community Hall. All members are requested to attend.', 'meeting', 'important', 'published', NOW());
