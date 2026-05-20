<?php
header("Content-Type: application/json; charset=UTF-8");
require_once 'database.php';

$db = new Database();
$conn = $db->getConnection();

try {
    $conn->exec("CREATE TABLE IF NOT EXISTS treatment_categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        icon VARCHAR(50) DEFAULT 'fa-stethoscope',
        is_active TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $conn->exec("CREATE TABLE IF NOT EXISTS treatment_protocols (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        step_number INT NOT NULL,
        step_name VARCHAR(200) NOT NULL,
        description TEXT,
        amount DECIMAL(10,2) DEFAULT 0.00,
        is_active TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES treatment_categories(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $conn->exec("CREATE TABLE IF NOT EXISTS patient_treatments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        patient_id INT NOT NULL,
        category_id INT NOT NULL,
        appointment_id INT DEFAULT NULL,
        diagnosis_notes TEXT,
        status ENUM('active','completed','cancelled') DEFAULT 'active',
        total_amount DECIMAL(10,2) DEFAULT 0.00,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (category_id) REFERENCES treatment_categories(id) ON DELETE CASCADE,
        FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $conn->exec("CREATE TABLE IF NOT EXISTS patient_treatment_steps (
        id INT AUTO_INCREMENT PRIMARY KEY,
        patient_treatment_id INT NOT NULL,
        protocol_id INT NOT NULL,
        status ENUM('pending','completed','skipped') DEFAULT 'pending',
        paid_amount DECIMAL(10,2) DEFAULT 0.00,
        completed_at DATETIME DEFAULT NULL,
        notes TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_treatment_id) REFERENCES patient_treatments(id) ON DELETE CASCADE,
        FOREIGN KEY (protocol_id) REFERENCES treatment_protocols(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    echo json_encode(["success" => true, "message" => "Treatment tables created"]);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
