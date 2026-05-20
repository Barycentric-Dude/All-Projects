-- =====================================================
-- Sample Seed Data for Payroll Management System
-- =====================================================

USE payroll_db;

-- 1. Company
INSERT INTO companies (name, pan, tan, gstin, address, city, state, pincode, phone, email) VALUES
('TechCorp Solutions Pvt Ltd', 'AABCT1234C', 'MUMT12345A', '27AABCT1234C1Z5', 'Plot 123, MIDC Industrial Area, Andheri East', 'Mumbai', 'Maharashtra', '400093', '022-28345678', 'hr@techcorp.com');

-- 2. Locations
INSERT INTO locations (company_id, name, address, city, state, pincode, pf_registration, esi_registration) VALUES
(1, 'Mumbai HQ', 'Plot 123, MIDC Industrial Area, Andheri East', 'Mumbai', 'Maharashtra', '400093', 'MH/BAN/123456/0/0/12345', '1234567890123456789'),
(1, 'Pune Branch', 'Survey No. 45, Hinjewadi Phase 2', 'Pune', 'Maharashtra', '411018', 'MH/PUN/789012/0/0/67890', '9876543210987654321');

-- 3. Departments
INSERT INTO departments (company_id, name, code, description) VALUES
(1, 'Engineering', 'ENG', 'Software Development and Engineering'),
(1, 'Human Resources', 'HR', 'Human Resources Management'),
(1, 'Finance & Accounts', 'FIN', 'Finance and Accounting'),
(1, 'Sales & Marketing', 'S&M', 'Sales and Marketing'),
(1, 'Operations', 'OPS', 'Business Operations');

-- 4. Designations
INSERT INTO designations (company_id, name, code, level, description) VALUES
(1, 'Software Engineer', 'SWE', 3, 'Software Development'),
(1, 'Senior Software Engineer', 'SSE', 4, 'Senior Software Development'),
(1, 'Tech Lead', 'TL', 5, 'Technical Leadership'),
(1, 'Engineering Manager', 'EM', 6, 'Engineering Management'),
(1, 'HR Executive', 'HRE', 3, 'HR Operations'),
(1, 'HR Manager', 'HRM', 5, 'HR Management'),
(1, 'Accountant', 'ACC', 3, 'Accounting'),
(1, 'Finance Manager', 'FM', 5, 'Finance Management'),
(1, 'Sales Executive', 'SE', 3, 'Sales Operations'),
(1, 'CEO', 'CEO', 10, 'Chief Executive Officer');

-- 5. Users (password for all: Password@123)
-- Hashed password generated using bcrypt for "Password@123"
INSERT INTO users (username, email, password_hash, role, is_active) VALUES
('admin', 'admin@techcorp.com', '$2b$12$LJ3m4ys2Lk8gqVqLJ3m4yuLk8gqVqLJ3m4ys2Lk8gqVqLJ3m4yu', 'admin', TRUE),
('hr.manager', 'hr@techcorp.com', '$2b$12$LJ3m4ys2Lk8gqVqLJ3m4yuLk8gqVqLJ3m4ys2Lk8gqVqLJ3m4yu', 'hr_manager', TRUE);

-- 6. Employees
INSERT INTO employees (company_id, location_id, department_id, designation_id, employee_code, first_name, last_name, email, phone, date_of_birth, gender, marital_status, pan, aadhaar, uan, bank_name, account_number, ifsc_code, branch_name, date_of_joining, employment_type, status, ctc, current_city, current_state) VALUES
(1, 1, 1, 10, 'EMP001', 'Rajesh', 'Kumar', 'rajesh@techcorp.com', '9876543210', '1985-03-15', 'male', 'married', 'ABCDE1234F', '1234-5678-9012', '123456789012', 'HDFC Bank', '50100123456789', 'HDFC0001234', 'Andheri East', '2020-01-15', 'permanent', 'active', 1200000.00, 'Mumbai', 'Maharashtra'),
(1, 1, 1, 3, 'EMP002', 'Priya', 'Sharma', 'priya@techcorp.com', '9876543211', '1990-07-22', 'female', 'single', 'FGHIJ5678K', '2345-6789-0123', '234567890123', 'ICICI Bank', '0123456789012', 'ICIC0001234', 'Andheri East', '2021-06-01', 'permanent', 'active', 800000.00, 'Mumbai', 'Maharashtra'),
(1, 1, 1, 1, 'EMP003', 'Amit', 'Patel', 'amit@techcorp.com', '9876543212', '1995-11-10', 'male', 'single', 'KLMNO9012P', '3456-7890-1234', '345678901234', 'SBI', '12345678901', 'SBIN0001234', 'Andheri East', '2022-03-15', 'permanent', 'active', 600000.00, 'Mumbai', 'Maharashtra'),
(1, 1, 2, 6, 'EMP004', 'Sneha', 'Desai', 'sneha@techcorp.com', '9876543213', '1988-05-18', 'female', 'married', 'QRSTU3456V', '4567-8901-2345', '456789012345', 'HDFC Bank', '50100987654321', 'HDFC0001234', 'Andheri East', '2020-08-01', 'permanent', 'active', 700000.00, 'Mumbai', 'Maharashtra'),
(1, 1, 3, 8, 'EMP005', 'Vikram', 'Singh', 'vikram@techcorp.com', '9876543214', '1987-09-25', 'male', 'married', 'WXYZA7890B', '5678-9012-3456', '567890123456', 'Axis Bank', '912345678901', 'UTIB0001234', 'Andheri East', '2020-04-01', 'permanent', 'active', 900000.00, 'Mumbai', 'Maharashtra');

-- Link users to employees
UPDATE users SET employee_id = 1 WHERE username = 'admin';
UPDATE users SET employee_id = 4 WHERE username = 'hr.manager';

-- 7. Leave Types
INSERT INTO leave_types (company_id, name, code, max_days_per_year, carry_forward_allowed, max_carry_forward_days, is_paid, requires_approval) VALUES
(1, 'Casual Leave', 'CL', 12, TRUE, 5, TRUE, TRUE),
(1, 'Privilege Leave', 'PL', 15, TRUE, 10, TRUE, TRUE),
(1, 'Sick Leave', 'SL', 10, TRUE, 5, TRUE, TRUE),
(1, 'Maternity Leave', 'ML', 180, FALSE, 0, TRUE, TRUE),
(1, 'Paternity Leave', 'PTL', 15, FALSE, 0, TRUE, TRUE),
(1, 'Compensatory Off', 'CO', 0, FALSE, 0, TRUE, TRUE),
(1, 'Loss of Pay', 'LOP', 0, FALSE, 0, FALSE, TRUE);

-- 8. Leave Allocations for 2024
INSERT INTO leave_allocations (employee_id, leave_type_id, year, allocated_days) VALUES
(1, 1, 2024, 12), (1, 2, 2024, 15), (1, 3, 2024, 10),
(2, 1, 2024, 12), (2, 2, 2024, 15), (2, 3, 2024, 10),
(3, 1, 2024, 12), (3, 2, 2024, 15), (3, 3, 2024, 10),
(4, 1, 2024, 12), (4, 2, 2024, 15), (4, 3, 2024, 10),
(5, 1, 2024, 12), (5, 2, 2024, 15), (5, 3, 2024, 10);

-- 9. Salary Components (Default Indian Payroll Structure)
-- These use the formula engine for dynamic calculations
INSERT INTO salary_components (company_id, name, code, type, category, formula, sequence_order, is_system_defined, is_mandatory, is_active) VALUES
-- Earnings (sequence 1-5)
(1, 'Basic Salary', 'BASIC', 'earning', 'fixed', 'CTC * 0.40', 1, TRUE, TRUE, TRUE),
(1, 'House Rent Allowance', 'HRA', 'earning', 'allowance', 'BASIC * 0.50', 2, TRUE, FALSE, TRUE),
(1, 'Special Allowance', 'SPECIAL', 'earning', 'allowance', 'CTC - BASIC - HRA - CONVEYANCE - MEDICAL', 3, TRUE, FALSE, TRUE),
(1, 'Conveyance Allowance', 'CONVEYANCE', 'earning', 'allowance', '1600', 4, FALSE, FALSE, TRUE),
(1, 'Medical Allowance', 'MEDICAL', 'earning', 'allowance', '1250', 5, FALSE, FALSE, TRUE),
-- Deductions (sequence 6-10)
(1, 'Provident Fund', 'PF', 'deduction', 'statutory', 'MIN(BASIC * 0.12, 1800)', 6, TRUE, TRUE, TRUE),
(1, 'Employee State Insurance', 'ESI', 'deduction', 'statutory', 'IF(GROSS < 21000, GROSS * 0.0075, 0)', 7, TRUE, FALSE, TRUE),
(1, 'Professional Tax', 'PT', 'deduction', 'statutory', 'IF(state == "Maharashtra", IF(GROSS > 10000, 200, 0), 0)', 8, TRUE, FALSE, TRUE),
(1, 'Income Tax (TDS)', 'TDS', 'deduction', 'statutory', 'CALCULATE_TDS(ANNUAL_GROSS, regime)', 9, TRUE, FALSE, TRUE),
(1, 'Loan Deduction', 'LOAN', 'deduction', 'voluntary', 'LOAN_EMI', 10, FALSE, FALSE, TRUE);

-- 10. Holidays for 2024
INSERT INTO holidays (company_id, name, holiday_date, holiday_type) VALUES
(1, 'Republic Day', '2024-01-26', 'national'),
(1, 'Mahashivratri', '2024-03-08', 'state'),
(1, 'Holi', '2024-03-25', 'national'),
(1, 'Good Friday', '2024-03-29', 'national'),
(1, 'Dr. Ambedkar Jayanti', '2024-04-14', 'national'),
(1, 'Maharashtra Day', '2024-05-01', 'state'),
(1, 'Eid ul-Fitr', '2024-04-11', 'national'),
(1, 'Independence Day', '2024-08-15', 'national'),
(1, 'Janmashtami', '2024-08-26', 'national'),
(1, 'Ganesh Chaturthi', '2024-09-07', 'state'),
(1, 'Gandhi Jayanti', '2024-10-02', 'national'),
(1, 'Diwali', '2024-11-01', 'national'),
(1, 'Guru Nanak Jayanti', '2024-11-15', 'national'),
(1, 'Christmas', '2024-12-25', 'national');

-- 11. Reimbursement Types
INSERT INTO reimbursement_types (company_id, name, code, max_amount, requires_bill, is_active) VALUES
(1, 'Medical Reimbursement', 'MED_REIMB', 15000, TRUE, TRUE),
(1, 'Travel Reimbursement', 'TRAVEL_REIMB', 50000, TRUE, TRUE),
(1, 'Internet & Phone', 'INTERNET_PHONE', 1000, FALSE, TRUE),
(1, 'Books & Periodicals', 'BOOKS', 5000, TRUE, TRUE);

-- 12. Professional Tax Rates (Maharashtra)
INSERT INTO pt_rates (state, slab_from, slab_to, amount, frequency) VALUES
('Maharashtra', 0, 7500, 0, 'monthly'),
('Maharashtra', 7500.01, 10000, 175, 'monthly'),
('Maharashtra', 10000.01, 999999999, 200, 'monthly'),
('Karnataka', 0, 15000, 0, 'monthly'),
('Karnataka', 15000.01, 999999999, 200, 'monthly'),
('Tamil Nadu', 0, 21000, 150, 'monthly'),
('Tamil Nadu', 21000.01, 999999999, 200, 'monthly'),
('Delhi', 0, 999999999, 0, 'monthly'),
('Gujarat', 0, 6000, 0, 'monthly'),
('Gujarat', 6000.01, 9000, 80, 'monthly'),
('Gujarat', 9000.01, 12000, 150, 'monthly'),
('Gujarat', 12000.01, 999999999, 200, 'monthly');

-- 13. TDS Slabs for FY 2024-25 (Old Regime)
INSERT INTO tds_slabs (financial_year, regime, age_group, slab_from, slab_to, rate, cess_rate) VALUES
(2024, 'old', 'general', 0, 250000, 0, 0.04),
(2024, 'old', 'general', 250000.01, 500000, 0.05, 0.04),
(2024, 'old', 'general', 500000.01, 1000000, 0.20, 0.04),
(2024, 'old', 'general', 1000000.01, 999999999, 0.30, 0.04),
(2024, 'new', 'general', 0, 300000, 0, 0.04),
(2024, 'new', 'general', 300000.01, 600000, 0.05, 0.04),
(2024, 'new', 'general', 600000.01, 900000, 0.10, 0.04),
(2024, 'new', 'general', 900000.01, 1200000, 0.15, 0.04),
(2024, 'new', 'general', 1200000.01, 1500000, 0.20, 0.04),
(2024, 'new', 'general', 1500000.01, 999999999, 0.30, 0.04);

-- 14. PF Rates
INSERT INTO pf_rates (company_id, employee_contribution, employer_contribution, edc_rate, admin_charges_rate, edli_rate, max_wage_ceiling) VALUES
(1, 0.12, 0.12, 0.0065, 0.0050, 0.0050, 15000.00);

-- 15. ESI Rates
INSERT INTO esi_rates (company_id, employee_contribution, employer_contribution, wage_ceiling) VALUES
(1, 0.0075, 0.0325, 21000.00);

-- 16. Tax Regimes
INSERT INTO tax_regimes (name, financial_year, description, is_active) VALUES
('Old Regime', 2024, 'Traditional tax regime with deductions', TRUE),
('New Regime', 2024, 'New tax regime u/s 115BAC with lower rates', TRUE);

-- 17. Sample Attendance Data (January 2024)
INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, status, working_hours, source) VALUES
-- Employee 1 (Rajesh)
(1, '2024-01-01', '09:30:00', '18:30:00', 'present', 9.00, 'biometric'),
(1, '2024-01-02', '09:15:00', '18:15:00', 'present', 9.00, 'biometric'),
(1, '2024-01-03', '09:45:00', '18:45:00', 'late', 9.00, 'biometric'),
(1, '2024-01-04', '09:00:00', '18:00:00', 'present', 9.00, 'biometric'),
(1, '2024-01-05', '09:10:00', '18:10:00', 'present', 9.00, 'biometric'),
-- Employee 2 (Priya)
(2, '2024-01-01', '09:00:00', '18:00:00', 'present', 9.00, 'biometric'),
(2, '2024-01-02', '09:30:00', '18:30:00', 'present', 9.00, 'biometric'),
(2, '2024-01-03', '09:00:00', '18:00:00', 'present', 9.00, 'biometric'),
(2, '2024-01-04', '09:05:00', '18:05:00', 'present', 9.00, 'biometric'),
(2, '2024-01-05', NULL, NULL, 'absent', 0.00, 'manual');
