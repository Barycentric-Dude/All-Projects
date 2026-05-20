<?php
try {
    $pdo = new PDO("mysql:host=localhost", "root", "!!April@2026!!");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS DrAppointment");
    $pdo->exec("USE DrAppointment");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_type ENUM('admin', 'superuser', 'visitor', 'guest') DEFAULT 'visitor',
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        is_active TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        visitor_id INT NOT NULL,
        booked_by INT NULL,
        booking_type ENUM('visitor', 'vip', 'auto') DEFAULT 'visitor',
        appointment_date DATE NOT NULL,
        time_slot TIME NOT NULL,
        status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
        notes TEXT,
        psychological_analysis TEXT,
        prescription TEXT,
        next_appointment_date DATE,
        next_time_slot TIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (visitor_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (booked_by) REFERENCES users(id) ON DELETE SET NULL
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS otp_verification (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(100) NOT NULL,
        otp_code VARCHAR(6) NOT NULL,
        expires_at DATETIME NOT NULL,
        is_used TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    $password = password_hash('password123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (user_type, full_name, email, phone, password) VALUES 
        ('admin', 'Dr. Uday Karve', 'udaykarve@gmail.com', '+91XXXXXXXXXX', '$password'),
        ('superuser', 'Admin Staff', 'karveUdayRavindra@gmail.com', '+91XXXXXXXXXX', '$password')");
    
    echo "Database 'DrAppointment' created successfully with MySQL!";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>