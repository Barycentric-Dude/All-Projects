<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=DrAppointment", "root", "!!April@2026!!");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS clinic_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    $defaults = [
        'clinic_name' => 'Dr. Karve\'s Psychiatric Clinic',
        'clinic_email' => 'udaykarve@gmail.com',
        'clinic_phone' => '',
        'clinic_address' => '',
        'facebook' => '',
        'instagram' => '',
        'twitter' => '',
        'youtube' => '',
        'whatsapp_number' => '',
        'whatsapp_notify' => '1'
    ];
    
    foreach ($defaults as $key => $value) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO clinic_settings (setting_key, setting_value) VALUES (:key, :val)");
        $stmt->bindParam(":key", $key);
        $stmt->bindParam(":val", $value);
        $stmt->execute();
    }
    
    echo "clinic_settings table created with defaults!";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>