-- EduSphere ERP Complete Database Schema
-- MySQL 8+ Compatible

CREATE DATABASE IF NOT EXISTS edusphere_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edusphere_db;

-- ============================================================
-- CORE & AUTHENTICATION TABLES
-- ============================================================

CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    is_system TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    module VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE role_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_role_perm (role_id, permission_id)
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role_id INT NOT NULL DEFAULT 5,
    full_name VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    avatar VARCHAR(500),
    gender ENUM('male','female','other') DEFAULT NULL,
    date_of_birth DATE DEFAULT NULL,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'US',
    zipcode VARCHAR(20),
    is_active TINYINT(1) DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    verification_token VARCHAR(255),
    last_login_at TIMESTAMP NULL,
    remember_token VARCHAR(255),
    password_reset_token VARCHAR(255),
    password_reset_expires DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    INDEX idx_users_email (email),
    INDEX idx_users_role (role_id),
    INDEX idx_users_active (is_active)
) ENGINE=InnoDB;

-- ============================================================
-- SETTINGS & CONFIGURATION
-- ============================================================

CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(200) NOT NULL UNIQUE,
    setting_value LONGTEXT,
    setting_group VARCHAR(100) DEFAULT 'general',
    description TEXT,
    is_system TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_settings_group (setting_group),
    INDEX idx_settings_key (setting_key)
) ENGINE=InnoDB;

-- ============================================================
-- ACADEMIC STRUCTURE
-- ============================================================

CREATE TABLE academic_years (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE class_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    academic_year_id INT NOT NULL,
    category_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    section VARCHAR(50) DEFAULT NULL,
    code VARCHAR(50) UNIQUE,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (category_id) REFERENCES class_categories(id) ON DELETE SET NULL,
    INDEX idx_classes_year (academic_year_id),
    INDEX idx_classes_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE divisions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    code VARCHAR(50),
    capacity INT DEFAULT 30,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    INDEX idx_divisions_class (class_id)
) ENGINE=InnoDB;

CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT DEFAULT NULL,
    name VARCHAR(200) NOT NULL,
    code VARCHAR(50) UNIQUE,
    type ENUM('core','elective','language','practical','co-curricular') DEFAULT 'core',
    description TEXT,
    total_marks DECIMAL(10,2) DEFAULT 100.00,
    pass_marks DECIMAL(10,2) DEFAULT 33.00,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL,
    INDEX idx_subjects_class (class_id),
    INDEX idx_subjects_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE chapters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT NOT NULL,
    name VARCHAR(300) NOT NULL,
    chapter_number INT DEFAULT NULL,
    description TEXT,
    estimated_hours DECIMAL(5,2) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    INDEX idx_chapters_subject (subject_id)
) ENGINE=InnoDB;

-- ============================================================
-- STUDENT MANAGEMENT
-- ============================================================

CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT DEFAULT NULL,
    academic_year_id INT NOT NULL,
    class_id INT NOT NULL,
    division_id INT DEFAULT NULL,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE DEFAULT NULL,
    gender ENUM('male','female','other') DEFAULT NULL,
    blood_group VARCHAR(10),
    religion VARCHAR(50),
    caste VARCHAR(50),
    nationality VARCHAR(100) DEFAULT 'American',
    mother_tongue VARCHAR(50),
    email VARCHAR(200),
    phone VARCHAR(50),
    mobile VARCHAR(50),
    address_line1 TEXT,
    address_line2 TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'US',
    zipcode VARCHAR(20),
    photo VARCHAR(500),
    status ENUM('active','inactive','pending','graduated','transferred','suspended','alumni') DEFAULT 'active',
    admission_date DATE DEFAULT NULL,
    admission_number VARCHAR(50),
    roll_number VARCHAR(50),
    enrollment_date DATE DEFAULT NULL,
    leaving_date DATE DEFAULT NULL,
    transfer_certificate TEXT,
    is_hostel TINYINT(1) DEFAULT 0,
    is_transport TINYINT(1) DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL,
    INDEX idx_students_class (class_id),
    INDEX idx_students_division (division_id),
    INDEX idx_students_status (status),
    INDEX idx_students_name (first_name, last_name),
    INDEX idx_students_roll (roll_number)
) ENGINE=InnoDB;

CREATE TABLE student_parents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    father_name VARCHAR(200),
    father_phone VARCHAR(50),
    father_email VARCHAR(200),
    father_occupation VARCHAR(200),
    mother_name VARCHAR(200),
    mother_phone VARCHAR(50),
    mother_email VARCHAR(200),
    mother_occupation VARCHAR(200),
    guardian_name VARCHAR(200),
    guardian_relation VARCHAR(100),
    guardian_phone VARCHAR(50),
    guardian_email VARCHAR(200),
    guardian_address TEXT,
    parent_user_id INT DEFAULT NULL,
    family_income DECIMAL(12,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE student_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    document_type VARCHAR(100) NOT NULL,
    document_name VARCHAR(200),
    file_path VARCHAR(500) NOT NULL,
    file_size INT DEFAULT NULL,
    is_verified TINYINT(1) DEFAULT 0,
    verified_by INT DEFAULT NULL,
    verified_at TIMESTAMP NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE student_medical (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    blood_group VARCHAR(10),
    height DECIMAL(5,2),
    weight DECIMAL(5,2),
    allergies TEXT,
    medical_conditions TEXT,
    medications TEXT,
    emergency_contact_name VARCHAR(200),
    emergency_contact_phone VARCHAR(50),
    emergency_contact_relation VARCHAR(100),
    doctor_name VARCHAR(200),
    doctor_phone VARCHAR(50),
    insurance_provider VARCHAR(200),
    insurance_policy VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE student_academic_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    institution_name VARCHAR(200) NOT NULL,
    board VARCHAR(100),
    year_attended VARCHAR(20),
    grade_completed VARCHAR(50),
    percentage DECIMAL(5,2),
    certificate_file VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TEACHER & STAFF MANAGEMENT
-- ============================================================

CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    employee_id VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE,
    gender ENUM('male','female','other'),
    qualification TEXT,
    specialization VARCHAR(200),
    experience_years INT DEFAULT 0,
    joining_date DATE,
    employment_type ENUM('permanent','contract','visiting','probation') DEFAULT 'permanent',
    department VARCHAR(200),
    designation VARCHAR(200),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'US',
    zipcode VARCHAR(20),
    phone VARCHAR(50),
    alternate_phone VARCHAR(50),
    emergency_contact VARCHAR(50),
    emergency_name VARCHAR(200),
    bank_name VARCHAR(200),
    bank_account VARCHAR(100),
    bank_ifsc VARCHAR(50),
    pan_number VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_teachers_user (user_id),
    INDEX idx_teachers_active (is_active)
) ENGINE=InnoDB;

CREATE TABLE teacher_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    division_id INT DEFAULT NULL,
    is_class_teacher TINYINT(1) DEFAULT 0,
    academic_year_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    UNIQUE KEY unique_allocation (teacher_id, class_id, subject_id, division_id, academic_year_id)
) ENGINE=InnoDB;

CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    employee_id VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    department VARCHAR(200),
    designation VARCHAR(200),
    joining_date DATE,
    employment_type ENUM('permanent','contract','temporary','probation') DEFAULT 'permanent',
    phone VARCHAR(50),
    address TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- ATTENDANCE MANAGEMENT
-- ============================================================

CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    subject_id INT DEFAULT NULL,
    academic_year_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present','absent','late','half-day','holiday','leave') NOT NULL DEFAULT 'present',
    marked_by INT NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (marked_by) REFERENCES users(id),
    UNIQUE KEY unique_attendance (student_id, class_id, subject_id, attendance_date),
    INDEX idx_attendance_date (attendance_date),
    INDEX idx_attendance_status (status),
    INDEX idx_attendance_student (student_id)
) ENGINE=InnoDB;

CREATE TABLE staff_attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    check_in TIME,
    check_out TIME,
    status ENUM('present','absent','late','half-day','leave') DEFAULT 'present',
    remarks TEXT,
    marked_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_staff_attendance (user_id, attendance_date)
) ENGINE=InnoDB;

CREATE TABLE leaves (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    leave_type ENUM('sick','casual','earned','maternity','paternity','other') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending','approved','rejected','cancelled') DEFAULT 'pending',
    approved_by INT DEFAULT NULL,
    approved_at TIMESTAMP NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_leaves_status (status),
    INDEX idx_leaves_dates (start_date, end_date)
) ENGINE=InnoDB;

CREATE TABLE holidays (
    id INT PRIMARY KEY AUTO_INCREMENT,
    academic_year_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    date DATE NOT NULL,
    type ENUM('public','religious','institutional','break') DEFAULT 'public',
    is_optional TINYINT(1) DEFAULT 0,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    UNIQUE KEY unique_holiday (academic_year_id, date, name)
) ENGINE=InnoDB;

-- ============================================================
-- TIMETABLE
-- ============================================================

CREATE TABLE time_slots (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_break TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE timetable (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    division_id INT DEFAULT NULL,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    time_slot_id INT NOT NULL,
    day ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
    room VARCHAR(100),
    academic_year_id INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (time_slot_id) REFERENCES time_slots(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    UNIQUE KEY unique_timetable (class_id, division_id, time_slot_id, day, academic_year_id),
    INDEX idx_timetable_teacher (teacher_id),
    INDEX idx_timetable_day (day)
) ENGINE=InnoDB;

-- ============================================================
-- FEES & FINANCE
-- ============================================================

CREATE TABLE fee_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    is_mandatory TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE fee_structures (
    id INT PRIMARY KEY AUTO_INCREMENT,
    academic_year_id INT NOT NULL,
    class_id INT NOT NULL,
    fee_category_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    is_installment TINYINT(1) DEFAULT 0,
    installment_count INT DEFAULT 1,
    due_date DATE,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_category_id) REFERENCES fee_categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_fee (academic_year_id, class_id, fee_category_id)
) ENGINE=InnoDB;

CREATE TABLE fee_discounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    type ENUM('percentage','fixed') NOT NULL DEFAULT 'percentage',
    value DECIMAL(10,2) NOT NULL,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE student_fee_assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_structure_id INT NOT NULL,
    discount_id INT DEFAULT NULL,
    discount_amount DECIMAL(12,2) DEFAULT 0.00,
    total_amount DECIMAL(12,2) NOT NULL,
    paid_amount DECIMAL(12,2) DEFAULT 0.00,
    due_amount DECIMAL(12,2) DEFAULT 0.00,
    status ENUM('paid','partial','unpaid','overdue','waived') DEFAULT 'unpaid',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_structure_id) REFERENCES fee_structures(id),
    FOREIGN KEY (discount_id) REFERENCES fee_discounts(id) ON DELETE SET NULL,
    INDEX idx_fee_student (student_id),
    INDEX idx_fee_status (status)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_assignment_id INT DEFAULT NULL,
    receipt_number VARCHAR(50) NOT NULL UNIQUE,
    amount DECIMAL(12,2) NOT NULL,
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    payment_method ENUM('cash','card','cheque','online transfer','upi','bank deposit') DEFAULT 'cash',
    payment_mode ENUM('offline','online') DEFAULT 'offline',
    transaction_id VARCHAR(200),
    reference_number VARCHAR(200),
    bank_name VARCHAR(200),
    cheque_number VARCHAR(100),
    cheque_date DATE,
    notes TEXT,
    received_by INT DEFAULT NULL,
    is_verified TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_assignment_id) REFERENCES student_fee_assignments(id) ON DELETE SET NULL,
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_payments_student (student_id),
    INDEX idx_payments_date (payment_date),
    INDEX idx_payments_method (payment_method)
) ENGINE=InnoDB;

CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category VARCHAR(200) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    expense_date DATE NOT NULL,
    description TEXT,
    paid_to VARCHAR(200),
    receipt_number VARCHAR(100),
    payment_method ENUM('cash','card','cheque','bank transfer') DEFAULT 'cash',
    approved_by INT DEFAULT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_expenses_date (expense_date)
) ENGINE=InnoDB;

-- ============================================================
-- EXAMINATION & ASSESSMENT
-- ============================================================

CREATE TABLE exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    academic_year_id INT NOT NULL,
    class_id INT NOT NULL,
    title VARCHAR(300) NOT NULL,
    type ENUM('unit_test','mid_term','final','quiz','monthly','quarterly','half_yearly','annual','entrance','other') DEFAULT 'unit_test',
    description TEXT,
    max_marks DECIMAL(10,2) DEFAULT 100.00,
    pass_marks DECIMAL(10,2) DEFAULT 33.00,
    exam_date DATE,
    start_time TIME,
    end_time TIME,
    duration_minutes INT DEFAULT NULL,
    room VARCHAR(100),
    is_online TINYINT(1) DEFAULT 0,
    is_published TINYINT(1) DEFAULT 0,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_exams_class (class_id),
    INDEX idx_exams_date (exam_date),
    INDEX idx_exams_type (type)
) ENGINE=InnoDB;

CREATE TABLE exam_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    subject_id INT NOT NULL,
    max_marks DECIMAL(10,2) DEFAULT 100.00,
    pass_marks DECIMAL(10,2) DEFAULT 33.00,
    exam_date DATE,
    start_time TIME,
    end_time TIME,
    duration_minutes INT,
    room VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    UNIQUE KEY unique_exam_subject (exam_id, subject_id)
) ENGINE=InnoDB;

CREATE TABLE exam_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    exam_subject_id INT DEFAULT NULL,
    student_id INT NOT NULL,
    total_marks DECIMAL(10,2) NOT NULL,
    max_marks DECIMAL(10,2) DEFAULT 100.00,
    percentage DECIMAL(5,2) GENERATED ALWAYS AS ((total_marks / max_marks) * 100) STORED,
    grade VARCHAR(10),
    grade_point DECIMAL(4,2),
    rank_position INT DEFAULT NULL,
    remarks TEXT,
    entered_by INT NOT NULL,
    is_published TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_subject_id) REFERENCES exam_subjects(id) ON DELETE SET NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (entered_by) REFERENCES users(id),
    UNIQUE KEY unique_result (exam_id, exam_subject_id, student_id),
    INDEX idx_results_student (student_id),
    INDEX idx_results_exam (exam_id)
) ENGINE=InnoDB;

CREATE TABLE grade_system (
    id INT PRIMARY KEY AUTO_INCREMENT,
    grade VARCHAR(10) NOT NULL,
    min_percentage DECIMAL(5,2) NOT NULL,
    max_percentage DECIMAL(5,2) NOT NULL,
    grade_point DECIMAL(4,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- QUESTION BANK
-- ============================================================

CREATE TABLE question_bank (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT NOT NULL,
    chapter_id INT DEFAULT NULL,
    question_type ENUM('mcq','true_false','descriptive','numerical','match','fill_blank','short_answer','long_answer') NOT NULL DEFAULT 'mcq',
    difficulty ENUM('easy','medium','hard','very_hard') DEFAULT 'medium',
    question TEXT NOT NULL,
    options JSON DEFAULT NULL,
    correct_answer TEXT,
    explanation TEXT,
    marks DECIMAL(5,2) DEFAULT 1.00,
    negative_marks DECIMAL(5,2) DEFAULT 0.00,
    is_active TINYINT(1) DEFAULT 1,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_qb_subject (subject_id),
    INDEX idx_qb_chapter (chapter_id),
    INDEX idx_qb_type (question_type),
    INDEX idx_qb_difficulty (difficulty)
) ENGINE=InnoDB;

-- ============================================================
-- ASSIGNMENTS
-- ============================================================

CREATE TABLE assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    title VARCHAR(300) NOT NULL,
    description TEXT,
    file_path VARCHAR(500),
    due_date DATE NOT NULL,
    max_marks DECIMAL(10,2) DEFAULT 100.00,
    pass_marks DECIMAL(10,2) DEFAULT 33.00,
    type ENUM('homework','classwork','project','practice_test','quiz') DEFAULT 'homework',
    is_published TINYINT(1) DEFAULT 1,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_assignments_class (class_id),
    INDEX idx_assignments_due (due_date)
) ENGINE=InnoDB;

CREATE TABLE assignment_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    submission_text TEXT,
    file_path VARCHAR(500),
    file_size INT,
    marks_obtained DECIMAL(10,2) DEFAULT NULL,
    feedback TEXT,
    status ENUM('submitted','graded','returned','late','resubmitted') DEFAULT 'submitted',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    graded_by INT DEFAULT NULL,
    graded_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (graded_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_submission (assignment_id, student_id)
) ENGINE=InnoDB;

-- ============================================================
-- ONLINE EXAM SYSTEM
-- ============================================================

CREATE TABLE online_exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT DEFAULT NULL,
    title VARCHAR(300) NOT NULL,
    description TEXT,
    duration_minutes INT NOT NULL DEFAULT 60,
    total_questions INT DEFAULT 0,
    max_marks DECIMAL(10,2) DEFAULT 100.00,
    pass_marks DECIMAL(10,2) DEFAULT 33.00,
    shuffle_questions TINYINT(1) DEFAULT 1,
    shuffle_options TINYINT(1) DEFAULT 1,
    allow_review TINYINT(1) DEFAULT 0,
    show_result TINYINT(1) DEFAULT 0,
    negative_marking TINYINT(1) DEFAULT 0,
    random_question_count INT DEFAULT NULL,
    valid_from DATETIME,
    valid_to DATETIME,
    is_active TINYINT(1) DEFAULT 1,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_online_active (is_active),
    INDEX idx_online_dates (valid_from, valid_to)
) ENGINE=InnoDB;

CREATE TABLE online_exam_questions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    online_exam_id INT NOT NULL,
    question_bank_id INT DEFAULT NULL,
    question TEXT NOT NULL,
    question_type ENUM('mcq','true_false','descriptive','numerical','match','fill_blank') DEFAULT 'mcq',
    options JSON DEFAULT NULL,
    correct_answer TEXT,
    marks DECIMAL(5,2) DEFAULT 1.00,
    negative_marks DECIMAL(5,2) DEFAULT 0.00,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (online_exam_id) REFERENCES online_exams(id) ON DELETE CASCADE,
    FOREIGN KEY (question_bank_id) REFERENCES question_bank(id) ON DELETE SET NULL,
    INDEX idx_oeq_exam (online_exam_id)
) ENGINE=InnoDB;

CREATE TABLE online_exam_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    online_exam_id INT NOT NULL,
    student_id INT NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME DEFAULT NULL,
    total_marks_obtained DECIMAL(10,2) DEFAULT NULL,
    total_marks DECIMAL(10,2) DEFAULT NULL,
    percentage DECIMAL(5,2) DEFAULT NULL,
    status ENUM('in_progress','completed','timed_out','abandoned') DEFAULT 'in_progress',
    ip_address VARCHAR(50),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (online_exam_id) REFERENCES online_exams(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attempt (online_exam_id, student_id),
    INDEX idx_attempts_status (status)
) ENGINE=InnoDB;

CREATE TABLE online_exam_answers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    attempt_id INT NOT NULL,
    question_id INT NOT NULL,
    answer TEXT,
    marks_obtained DECIMAL(5,2) DEFAULT NULL,
    is_correct TINYINT(1) DEFAULT NULL,
    time_taken_seconds INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (attempt_id) REFERENCES online_exam_attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES online_exam_questions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_answer (attempt_id, question_id)
) ENGINE=InnoDB;

-- ============================================================
-- LESSON PLANS & LMS
-- ============================================================

CREATE TABLE lesson_plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    chapter_id INT DEFAULT NULL,
    title VARCHAR(300) NOT NULL,
    objectives TEXT,
    materials TEXT,
    activities TEXT,
    assessment_method TEXT,
    notes TEXT,
    planned_date DATE,
    status ENUM('draft','published','completed','cancelled') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE SET NULL,
    INDEX idx_lp_teacher (teacher_id),
    INDEX idx_lp_date (planned_date)
) ENGINE=InnoDB;

CREATE TABLE uploaded_materials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT NOT NULL,
    class_id INT DEFAULT NULL,
    uploaded_by INT NOT NULL,
    title VARCHAR(300) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(50),
    file_size INT,
    material_type ENUM('notes','presentation','video','reference','worksheet','other') DEFAULT 'notes',
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL,
    FOREIGN KEY (uploaded_by) REFERENCES users(id),
    INDEX idx_um_subject (subject_id),
    INDEX idx_um_type (material_type)
) ENGINE=InnoDB;

CREATE TABLE syllabus_tracking (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    chapter_id INT NOT NULL,
    status ENUM('not_started','in_progress','completed','revised') DEFAULT 'not_started',
    start_date DATE,
    completion_date DATE,
    hours_spent DECIMAL(5,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    UNIQUE KEY unique_syllabus (teacher_id, subject_id, class_id, chapter_id)
) ENGINE=InnoDB;

-- ============================================================
-- COMMUNICATION & NOTIFICATIONS
-- ============================================================

CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    subject VARCHAR(300),
    body TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    read_at TIMESTAMP NULL,
    parent_id INT DEFAULT NULL,
    has_attachments TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES messages(id) ON DELETE SET NULL,
    INDEX idx_messages_sender (sender_id),
    INDEX idx_messages_receiver (receiver_id),
    INDEX idx_messages_read (is_read)
) ENGINE=InnoDB;

CREATE TABLE message_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message_id INT NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_name VARCHAR(200),
    file_size INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (message_id) REFERENCES messages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type VARCHAR(50) DEFAULT 'info',
    title VARCHAR(300) NOT NULL,
    body TEXT,
    link VARCHAR(500),
    is_read TINYINT(1) DEFAULT 0,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notif_user (user_id),
    INDEX idx_notif_read (is_read),
    INDEX idx_notif_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    body TEXT NOT NULL,
    type ENUM('notice','event','alert','holiday','achievement','general') DEFAULT 'general',
    target_roles VARCHAR(255) DEFAULT NULL,
    target_classes VARCHAR(255) DEFAULT NULL,
    is_published TINYINT(1) DEFAULT 1,
    publish_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_announcements_type (type),
    INDEX idx_announcements_publish (publish_date)
) ENGINE=InnoDB;

-- ============================================================
-- CMS & PUBLIC WEBSITE
-- ============================================================

CREATE TABLE cms_pages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    slug VARCHAR(300) NOT NULL UNIQUE,
    content LONGTEXT,
    meta_title VARCHAR(300),
    meta_description TEXT,
    meta_keywords TEXT,
    og_image VARCHAR(500),
    template VARCHAR(100) DEFAULT 'default',
    status ENUM('draft','published','archived') DEFAULT 'draft',
    sort_order INT DEFAULT 0,
    created_by INT NOT NULL,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_cms_slug (slug),
    INDEX idx_cms_status (status)
) ENGINE=InnoDB;

CREATE TABLE cms_menus (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(100) DEFAULT 'header',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE cms_menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    menu_id INT NOT NULL,
    parent_id INT DEFAULT NULL,
    title VARCHAR(200) NOT NULL,
    url VARCHAR(500),
    page_id INT DEFAULT NULL,
    target ENUM('_self','_blank') DEFAULT '_self',
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (menu_id) REFERENCES cms_menus(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES cms_menu_items(id) ON DELETE SET NULL,
    FOREIGN KEY (page_id) REFERENCES cms_pages(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE cms_news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    slug VARCHAR(300) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT,
    featured_image VARCHAR(500),
    category VARCHAR(100) DEFAULT 'general',
    is_featured TINYINT(1) DEFAULT 0,
    status ENUM('draft','published','archived') DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_news_slug (slug),
    INDEX idx_news_status (status),
    INDEX idx_news_published (published_at)
) ENGINE=InnoDB;

CREATE TABLE cms_events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    slug VARCHAR(300) NOT NULL UNIQUE,
    description TEXT,
    venue VARCHAR(300),
    start_date DATETIME NOT NULL,
    end_date DATETIME,
    is_all_day TINYINT(1) DEFAULT 0,
    featured_image VARCHAR(500),
    category VARCHAR(100) DEFAULT 'general',
    status ENUM('draft','published','cancelled','completed') DEFAULT 'draft',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_events_dates (start_date, end_date),
    INDEX idx_events_status (status)
) ENGINE=InnoDB;

CREATE TABLE cms_testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    designation VARCHAR(200),
    content TEXT NOT NULL,
    photo VARCHAR(500),
    rating INT DEFAULT 5,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE cms_gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(300),
    slug VARCHAR(300) NOT NULL UNIQUE,
    description TEXT,
    type ENUM('image','video','album') DEFAULT 'image',
    album_id INT DEFAULT NULL,
    file_path VARCHAR(500) NOT NULL,
    thumbnail_path VARCHAR(500),
    embed_url VARCHAR(500),
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    status ENUM('draft','published') DEFAULT 'published',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (album_id) REFERENCES cms_gallery(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_gallery_type (type),
    INDEX idx_gallery_album (album_id)
) ENGINE=InnoDB;

CREATE TABLE cms_enquiries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(200) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(300),
    message TEXT NOT NULL,
    type ENUM('admission','general','complaint','suggestion','other') DEFAULT 'general',
    is_read TINYINT(1) DEFAULT 0,
    replied_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_enquiries_read (is_read),
    INDEX idx_enquiries_type (type)
) ENGINE=InnoDB;

CREATE TABLE newsletter_subscribers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(200) NOT NULL UNIQUE,
    is_active TINYINT(1) DEFAULT 1,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- ============================================================
-- AUDIT LOGGING
-- ============================================================

CREATE TABLE audit_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    module VARCHAR(100) NOT NULL,
    record_id INT DEFAULT NULL,
    details TEXT,
    ip_address VARCHAR(50),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_user (user_id),
    INDEX idx_audit_action (action),
    INDEX idx_audit_module (module),
    INDEX idx_audit_created (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- BACKUP TRACKING
-- ============================================================

CREATE TABLE backups (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT DEFAULT NULL,
    type ENUM('manual','scheduled','auto') DEFAULT 'manual',
    status ENUM('running','completed','failed') DEFAULT 'completed',
    notes TEXT,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TRANSPORT & HOSTEL (OPTIONAL MODULES)
-- ============================================================

CREATE TABLE transport_routes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    route_details TEXT,
    fee DECIMAL(10,2) DEFAULT 0.00,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE student_transport (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    route_id INT NOT NULL,
    pickup_point VARCHAR(200),
    drop_point VARCHAR(200),
    fee DECIMAL(10,2),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (route_id) REFERENCES transport_routes(id)
) ENGINE=InnoDB;

CREATE TABLE hostel_rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    room_number VARCHAR(50) NOT NULL,
    capacity INT DEFAULT 4,
    occupied INT DEFAULT 0,
    fee DECIMAL(10,2) DEFAULT 0.00,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE student_hostel (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE DEFAULT NULL,
    fee DECIMAL(10,2),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES hostel_rooms(id)
) ENGINE=InnoDB;

-- ============================================================
-- LIBRARY MANAGEMENT
-- ============================================================

CREATE TABLE library_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(300) NOT NULL,
    author VARCHAR(200),
    isbn VARCHAR(50) UNIQUE,
    publisher VARCHAR(200),
    publish_year YEAR,
    category VARCHAR(100),
    quantity INT DEFAULT 1,
    available INT DEFAULT 1,
    rack_number VARCHAR(50),
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE library_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    book_id INT NOT NULL,
    student_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('issued','returned','overdue','lost') DEFAULT 'issued',
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    fine_paid TINYINT(1) DEFAULT 0,
    issued_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES library_books(id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (issued_by) REFERENCES users(id),
    INDEX idx_lib_status (status),
    INDEX idx_lib_dates (issue_date, due_date)
) ENGINE=InnoDB;

-- ============================================================
-- INVENTORY MANAGEMENT
-- ============================================================

CREATE TABLE inventory_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE inventory_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT DEFAULT NULL,
    name VARCHAR(300) NOT NULL,
    sku VARCHAR(100) UNIQUE,
    quantity INT DEFAULT 0,
    unit VARCHAR(50),
    unit_price DECIMAL(10,2) DEFAULT 0.00,
    reorder_level INT DEFAULT 10,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES inventory_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- STUDENT PROMOTION HISTORY
-- ============================================================

CREATE TABLE student_promotions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    from_class_id INT NOT NULL,
    to_class_id INT NOT NULL,
    from_academic_year_id INT NOT NULL,
    to_academic_year_id INT NOT NULL,
    promoted_date DATE NOT NULL,
    remarks TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (from_class_id) REFERENCES classes(id),
    FOREIGN KEY (to_class_id) REFERENCES classes(id),
    FOREIGN KEY (from_academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (to_academic_year_id) REFERENCES academic_years(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- ============================================================
-- MULTI-CAMPUS SUPPORT
-- ============================================================

CREATE TABLE campuses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    code VARCHAR(50) UNIQUE,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100) DEFAULT 'US',
    phone VARCHAR(50),
    email VARCHAR(200),
    is_main TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

ALTER TABLE classes ADD COLUMN campus_id INT DEFAULT NULL AFTER id;
ALTER TABLE classes ADD FOREIGN KEY (campus_id) REFERENCES campuses(id) ON DELETE SET NULL;
ALTER TABLE students ADD COLUMN campus_id INT DEFAULT NULL AFTER id;
ALTER TABLE students ADD FOREIGN KEY (campus_id) REFERENCES campuses(id) ON DELETE SET NULL;
ALTER TABLE users ADD COLUMN campus_id INT DEFAULT NULL AFTER id;
ALTER TABLE users ADD FOREIGN KEY (campus_id) REFERENCES campuses(id) ON DELETE SET NULL;

CREATE TABLE exam_seating (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    student_id INT NOT NULL,
    seat_number VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_seat (exam_id, seat_number),
    UNIQUE KEY unique_student_exam (exam_id, student_id)
) ENGINE=InnoDB;

-- ============================================================
-- ACTIVITY LOG TRIGGER (applied during installation, not in schema file)
-- ============================================================
-- Trigger is created by the installer after schema import.
