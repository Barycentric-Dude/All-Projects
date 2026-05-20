<?php
function sendEmail($to, $subject, $body) {
    $apppwd = "cuohbtwpwlprqlmi";
    $from = "doctorbhat949@gmail.com";
    
    $sock = @fsockopen("smtp.gmail.com", 587, $eno, $estr, 15);
    if(!$sock) {
        return logEmail($to, $subject, $body);
    }
    
    $resp = fgets($sock, 515);
    if(substr($resp, 0, 3) != "220") {
        fclose($sock);
        return logEmail($to, $subject, $body);
    }
    
    fputs($sock, "EHLO localhost\r\n");
    while($tmp = fgets($sock, 515)) {
        if(substr($tmp, 3, 1) == " ") break;
    }
    
    fputs($sock, "STARTTLS\r\n");
    $resp = fgets($sock, 515);
    
    if(!stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($sock);
        return logEmail($to, $subject, $body);
    }
    
    fputs($sock, "EHLO localhost\r\n");
    while($tmp = fgets($sock, 515)) {
        if(substr($tmp, 3, 1) == " ") break;
    }
    
    fputs($sock, "AUTH LOGIN\r\n");
    fgets($sock, 515);
    
    fputs($sock, base64_encode($from) . "\r\n");
    fgets($sock, 515);
    
    fputs($sock, base64_encode($apppwd) . "\r\n");
    $resp = fgets($sock, 515);
    
    if(substr($resp, 0, 3) != "235") {
        fclose($sock);
        return logEmail($to, $subject, $body);
    }
    
    fputs($sock, "MAIL FROM:<$from>\r\n");
    fgets($sock, 515);
    fputs($sock, "RCPT TO:<$to>\r\n");
    fgets($sock, 515);
    fputs($sock, "DATA\r\n");
    
    $msg = "From: $from\r\n";
    $msg .= "To: $to\r\n";
    $msg .= "Subject: $subject\r\n";
    $msg .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $msg .= $body . "\r\n.\r\n";
    
    fputs($sock, $msg);
    fgets($sock, 515);
    fputs($sock, "QUIT\r\n");
    fclose($sock);
    
    return true;
}

function logEmail($to, $subject, $body) {
    $log = "=== EMAIL ===\nTo: $to\nSubject: $subject\nTime: " . date('Y-m-d H:i:s') . "\n$body\n============\n\n";
    @file_put_contents(__DIR__ . '/email-log.txt', $log, FILE_APPEND);
    return true;
}

function sendAppointmentNotification($admin_emails, $patient_name, $date, $time_slot) {
    $subject = "New Appointment Booked - $patient_name";
    $body = "<h2>New Appointment Booking</h2>
             <p><strong>Patient:</strong> $patient_name</p>
             <p><strong>Date:</strong> $date</p>
             <p><strong>Time:</strong> $time_slot</p>
             <p>Please log in to the dashboard to view details.</p>";
    
    foreach ((array)$admin_emails as $email) {
        sendEmail($email, $subject, $body);
    }
}
?>