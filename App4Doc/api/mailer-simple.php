<?php
function sendEmail($to, $subject, $body) {
    $apppwd = "guiflahesdqyysfd";
    
    $from = "drappointment.noreply@gmail.com";
    
    $sock = fsockopen("smtp.gmail.com", 587, $eno, $estr, 10);
    if(!$sock) {
        file_put_contents(__DIR__ . '/smtp-error.log', "Connect failed: $estr($eno)\n", FILE_APPEND);
        return false;
    }
    
    $resp = fgets($sock, 515);
    if(substr($resp, 0, 3) != "220") {
        fclose($sock);
        return false;
    }
    
    fputs($sock, "EHLO localhost\r\n");
    while(fgets($sock, 515)) {}
    
    fputs($sock, "STARTTLS\r\n");
    $resp = fgets($sock, 515);
    
    if(!stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($sock);
        return false;
    }
    
    fputs($sock, "EHLO localhost\r\n");
    while(fgets($sock, 515)) {}
    
    fputs($sock, "AUTH LOGIN\r\n");
    fgets($sock, 515);
    
    fputs($sock, base64_encode($from) . "\r\n");
    fgets($sock, 515);
    
    fputs($sock, base64_encode($apppwd) . "\r\n");
    $resp = fgets($sock, 515);
    
    if(substr($resp, 0, 3) != "235") {
        file_put_contents(__DIR__ . '/smtp-error.log', "Auth failed: $resp\n", FILE_APPEND);
        fclose($sock);
        return false;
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
?>