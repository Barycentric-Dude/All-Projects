-- =============================================================
-- Dr. Appointment System - Database Generation Script
-- Database : DrAppointment
-- Password : !!April@2026!!
-- =============================================================

CREATE DATABASE IF NOT EXISTS DrAppointment
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE DrAppointment;

-- =============================================================
-- USERS TABLE
-- =============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_type ENUM('admin', 'superuser', 'visitor', 'guest') NOT NULL DEFAULT 'visitor',
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_type (user_type),
    INDEX idx_email (email),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- APPOINTMENTS TABLE
-- =============================================================
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT NOT NULL,
    booked_by INT DEFAULT NULL,
    booking_type ENUM('visitor', 'vip', 'auto') NOT NULL DEFAULT 'visitor',
    appointment_date DATE NOT NULL,
    time_slot TIME NOT NULL,
    status ENUM('scheduled', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
    notes TEXT DEFAULT NULL,
    psychological_analysis TEXT DEFAULT NULL,
    prescription TEXT DEFAULT NULL,
    next_appointment_date DATE DEFAULT NULL,
    next_time_slot TIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_time_slot (time_slot),
    INDEX idx_visitor_id (visitor_id),
    INDEX idx_status (status),
    INDEX idx_date_slot (appointment_date, time_slot),
    FOREIGN KEY (visitor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (booked_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- OTP VERIFICATION TABLE
-- =============================================================
CREATE TABLE IF NOT EXISTS otp_verification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    otp_code VARCHAR(6) NOT NULL,
    expires_at DATETIME NOT NULL,
    is_used TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_otp_code (otp_code),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- INSERT DEFAULT ADMIN & SUPERUSER ACCOUNTS
-- Password for both : password123
-- Hash generated with PHP password_hash('password123', PASSWORD_DEFAULT)
-- =============================================================
INSERT INTO users (user_type, full_name, email, phone, password, is_active) VALUES
('admin',     'Dr. Uday Karve',        'udaykarve@gmail.com',        '+91XXXXXXXXXX', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('superuser', 'Admin Staff',           'karveUdayRavindra@gmail.com', '+91XXXXXXXXXX', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1)
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), phone = VALUES(phone);

-- =============================================================
-- VERIFICATION QUERIES
-- =============================================================
-- SELECT 'Database DrAppointment created successfully!' AS status;
-- SELECT CONCAT('Users inserted: ', COUNT(*)) AS result FROM users;
-- SELECT user_type, full_name, email, is_active FROM users;