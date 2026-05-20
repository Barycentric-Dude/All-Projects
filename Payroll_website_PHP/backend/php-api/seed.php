<?php
/**
 * Database seed script for PHP migration
 * Run: php seed.php
 */
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    echo "Running schema.sql...\n";
    $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');
    // Remove CREATE DATABASE and USE statements (already handled)
    $schema = preg_replace('/CREATE DATABASE.*?;/i', '', $schema);
    $schema = preg_replace('/USE.*?;/i', '', $schema);
    $pdo->exec($schema);
    echo "Schema created successfully.\n";

    // Generate PHP-compatible password hash
    $passwordHash = password_hash('Password@123', PASSWORD_BCRYPT);
    echo "Generated password hash: $passwordHash\n";

    // Run custom seed
    echo "Seeding data...\n";

    // Company
    $pdo->prepare("INSERT IGNORE INTO companies (id, name, pan, tan, gstin, address, city, state, pincode, phone, email) VALUES (1, 'TechCorp Solutions Pvt Ltd', 'AABCT1234C', 'MUMT12345A', '27AABCT1234C1Z5', 'Plot 123, MIDC Industrial Area, Andheri East', 'Mumbai', 'Maharashtra', '400093', '022-28345678', 'hr@techcorp.com')")->execute();

    // Locations
    $pdo->prepare("INSERT IGNORE INTO locations (id, company_id, name, address, city, state, pincode, pf_registration, esi_registration) VALUES (1, 1, 'Mumbai HQ', 'Plot 123, MIDC Industrial Area, Andheri East', 'Mumbai', 'Maharashtra', '400093', 'MH/BAN/123456/0/0/12345', '1234567890123456789')")->execute();
    $pdo->prepare("INSERT IGNORE INTO locations (id, company_id, name, address, city, state, pincode, pf_registration, esi_registration) VALUES (2, 1, 'Pune Branch', 'Survey No. 45, Hinjewadi Phase 2', 'Pune', 'Maharashtra', '411018', 'MH/PUN/789012/0/0/67890', '9876543210987654321')")->execute();

    // Departments
    $pdo->prepare("INSERT IGNORE INTO departments (id, company_id, name, code, description) VALUES (1, 1, 'Engineering', 'ENG', 'Software Development'), (2, 1, 'Human Resources', 'HR', 'HR Management'), (3, 1, 'Finance & Accounts', 'FIN', 'Finance and Accounting'), (4, 1, 'Sales & Marketing', 'S&M', 'Sales and Marketing'), (5, 1, 'Operations', 'OPS', 'Business Operations')")->execute();

    // Designations
    $pdo->prepare("INSERT IGNORE INTO designations (id, company_id, name, code, level, description) VALUES (1, 1, 'Software Engineer', 'SWE', 3, 'Software Development'), (2, 1, 'Senior Software Engineer', 'SSE', 4, 'Senior Software Development'), (3, 1, 'Tech Lead', 'TL', 5, 'Technical Leadership'), (4, 1, 'Engineering Manager', 'EM', 6, 'Engineering Management'), (5, 1, 'HR Executive', 'HRE', 3, 'HR Operations'), (6, 1, 'HR Manager', 'HRM', 5, 'HR Management'), (7, 1, 'Accountant', 'ACC', 3, 'Accounting'), (8, 1, 'Finance Manager', 'FM', 5, 'Finance Management'), (9, 1, 'Sales Executive', 'SE', 3, 'Sales Operations'), (10, 1, 'CEO', 'CEO', 10, 'Chief Executive Officer')")->execute();

    // Users (with PHP-compatible bcrypt hash)
    $pdo->prepare("INSERT IGNORE INTO users (id, username, email, password_hash, role, is_active) VALUES (1, 'admin', 'admin@techcorp.com', ?, 'admin', 1), (2, 'hr.manager', 'hr@techcorp.com', ?, 'hr_manager', 1)")->execute([$passwordHash, $passwordHash]);

    // Employees
    $pdo->prepare("INSERT IGNORE INTO employees (id, company_id, location_id, department_id, designation_id, employee_code, first_name, last_name, email, phone, date_of_birth, gender, marital_status, pan, aadhaar, uan, bank_name, account_number, ifsc_code, branch_name, date_of_joining, employment_type, status, ctc, current_city, current_state) VALUES 
    (1, 1, 1, 1, 10, 'EMP001', 'Rajesh', 'Kumar', 'rajesh@techcorp.com', '9876543210', '1985-03-15', 'male', 'married', 'ABCDE1234F', '1234-5678-9012', '123456789012', 'HDFC Bank', '50100123456789', 'HDFC0001234', 'Andheri East', '2020-01-15', 'permanent', 'active', 1200000.00, 'Mumbai', 'Maharashtra'),
    (2, 1, 1, 1, 3, 'EMP002', 'Priya', 'Sharma', 'priya@techcorp.com', '9876543211', '1990-07-22', 'female', 'single', 'FGHIJ5678K', '2345-6789-0123', '234567890123', 'ICICI Bank', '0123456789012', 'ICIC0001234', 'Andheri East', '2021-06-01', 'permanent', 'active', 800000.00, 'Mumbai', 'Maharashtra'),
    (3, 1, 1, 1, 1, 'EMP003', 'Amit', 'Patel', 'amit@techcorp.com', '9876543212', '1995-11-10', 'male', 'single', 'KLMNO9012P', '3456-7890-1234', '345678901234', 'SBI', '12345678901', 'SBIN0001234', 'Andheri East', '2022-03-15', 'permanent', 'active', 600000.00, 'Mumbai', 'Maharashtra'),
    (4, 1, 1, 2, 6, 'EMP004', 'Sneha', 'Desai', 'sneha@techcorp.com', '9876543213', '1988-05-18', 'female', 'married', 'QRSTU3456V', '4567-8901-2345', '456789012345', 'HDFC Bank', '50100987654321', 'HDFC0001234', 'Andheri East', '2020-08-01', 'permanent', 'active', 700000.00, 'Mumbai', 'Maharashtra'),
    (5, 1, 1, 3, 8, 'EMP005', 'Vikram', 'Singh', 'vikram@techcorp.com', '9876543214', '1987-09-25', 'male', 'married', 'WXYZA7890B', '5678-9012-3456', '567890123456', 'Axis Bank', '912345678901', 'UTIB0001234', 'Andheri East', '2020-04-01', 'permanent', 'active', 900000.00, 'Mumbai', 'Maharashtra')")->execute();

    // Link users to employees
    $pdo->exec("UPDATE users SET employee_id = 1 WHERE username = 'admin'");
    $pdo->exec("UPDATE users SET employee_id = 4 WHERE username = 'hr.manager'");

    // Leave Types
    $pdo->exec("INSERT IGNORE INTO leave_types (id, company_id, name, code, max_days_per_year, carry_forward_allowed, max_carry_forward_days, is_paid, requires_approval) VALUES 
    (1, 1, 'Casual Leave', 'CL', 12, 1, 5, 1, 1), (2, 1, 'Privilege Leave', 'PL', 15, 1, 10, 1, 1), (3, 1, 'Sick Leave', 'SL', 10, 1, 5, 1, 1),
    (4, 1, 'Maternity Leave', 'ML', 180, 0, 0, 1, 1), (5, 1, 'Paternity Leave', 'PTL', 15, 0, 0, 1, 1), (6, 1, 'Compensatory Off', 'CO', 0, 0, 0, 1, 1), (7, 1, 'Loss of Pay', 'LOP', 0, 0, 0, 0, 1)");

    // Leave Allocations
    for ($eid = 1; $eid <= 5; $eid++) {
        $pdo->prepare("INSERT IGNORE INTO leave_allocations (employee_id, leave_type_id, year, allocated_days) VALUES (?, 1, 2024, 12), (?, 2, 2024, 15), (?, 3, 2024, 10)")->execute([$eid, $eid, $eid]);
    }

    // Salary Components
    $pdo->exec("INSERT IGNORE INTO salary_components (id, company_id, name, code, type, category, formula, sequence_order, is_system_defined, is_mandatory, is_active) VALUES 
    (1, 1, 'Basic Salary', 'BASIC', 'earning', 'fixed', 'CTC * 0.40', 1, 1, 1, 1),
    (2, 1, 'House Rent Allowance', 'HRA', 'earning', 'allowance', 'BASIC * 0.50', 2, 1, 0, 1),
    (3, 1, 'Special Allowance', 'SPECIAL', 'earning', 'allowance', 'CTC - BASIC - HRA - CONVEYANCE - MEDICAL', 3, 1, 0, 1),
    (4, 1, 'Conveyance Allowance', 'CONVEYANCE', 'earning', 'allowance', '1600', 4, 0, 0, 1),
    (5, 1, 'Medical Allowance', 'MEDICAL', 'earning', 'allowance', '1250', 5, 0, 0, 1),
    (6, 1, 'Provident Fund', 'PF', 'deduction', 'statutory', 'MIN(BASIC * 0.12, 1800)', 6, 1, 1, 1),
    (7, 1, 'Employee State Insurance', 'ESI', 'deduction', 'statutory', 'IF(GROSS < 21000, GROSS * 0.0075, 0)', 7, 1, 0, 1),
    (8, 1, 'Professional Tax', 'PT', 'deduction', 'statutory', 'IF(state == \"Maharashtra\", IF(GROSS > 10000, 200, 0), 0)', 8, 1, 0, 1),
    (9, 1, 'Income Tax (TDS)', 'TDS', 'deduction', 'statutory', '0', 9, 1, 0, 1),
    (10, 1, 'Loan Deduction', 'LOAN', 'deduction', 'voluntary', 'LOAN_EMI', 10, 0, 0, 1)");

    // Holidays
    $pdo->exec("INSERT IGNORE INTO holidays (company_id, name, holiday_date, holiday_type) VALUES 
    (1, 'Republic Day', '2024-01-26', 'national'), (1, 'Mahashivratri', '2024-03-08', 'state'), (1, 'Holi', '2024-03-25', 'national'),
    (1, 'Good Friday', '2024-03-29', 'national'), (1, 'Dr. Ambedkar Jayanti', '2024-04-14', 'national'), (1, 'Maharashtra Day', '2024-05-01', 'state'),
    (1, 'Independence Day', '2024-08-15', 'national'), (1, 'Gandhi Jayanti', '2024-10-02', 'national'), (1, 'Diwali', '2024-11-01', 'national'),
    (1, 'Christmas', '2024-12-25', 'national')");

    // Reimbursement Types
    $pdo->exec("INSERT IGNORE INTO reimbursement_types (id, company_id, name, code, max_amount, requires_bill, is_active) VALUES 
    (1, 1, 'Medical Reimbursement', 'MED_REIMB', 15000, 1, 1), (2, 1, 'Travel Reimbursement', 'TRAVEL_REIMB', 50000, 1, 1),
    (3, 1, 'Internet & Phone', 'INTERNET_PHONE', 1000, 0, 1), (4, 1, 'Books & Periodicals', 'BOOKS', 5000, 1, 1)");

    // PT Rates
    $pdo->exec("INSERT IGNORE INTO pt_rates (state, slab_from, slab_to, amount, frequency) VALUES 
    ('Maharashtra', 0, 7500, 0, 'monthly'), ('Maharashtra', 7500.01, 10000, 175, 'monthly'), ('Maharashtra', 10000.01, 999999999, 200, 'monthly'),
    ('Karnataka', 0, 15000, 0, 'monthly'), ('Karnataka', 15000.01, 999999999, 200, 'monthly'),
    ('Tamil Nadu', 0, 21000, 150, 'monthly'), ('Tamil Nadu', 21000.01, 999999999, 200, 'monthly')");

    // Tax Regimes
    $pdo->exec("INSERT IGNORE INTO tax_regimes (name, financial_year, description, is_active) VALUES ('Old Regime', 2024, 'Traditional tax regime with deductions', 1), ('New Regime', 2024, 'New tax regime u/s 115BAC with lower rates', 1)");

    // PF/ESI Rates
    $pdo->exec("INSERT IGNORE INTO pf_rates (company_id, employee_contribution, employer_contribution, max_wage_ceiling) VALUES (1, 0.12, 0.12, 15000.00)");
    $pdo->exec("INSERT IGNORE INTO esi_rates (company_id, employee_contribution, employer_contribution, wage_ceiling) VALUES (1, 0.0075, 0.0325, 21000.00)");

    echo "Seed data inserted successfully.\n";
    echo "\nDefault login credentials:\n";
    echo "  Admin:     admin / Password@123\n";
    echo "  HR Manager: hr.manager / Password@123\n";
    echo "\nDone!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
