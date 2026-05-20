<?php
/**
 * WhatsApp Notification Service
 * 
 * Current implementation: Logs to file (works immediately, no API key needed)
 * 
 * To enable REAL WhatsApp sending via Twilio:
 * 1. Sign up at https://www.twilio.com/whatsapp
 * 2. Get Account SID, Auth Token, and a WhatsApp-enabled number
 * 3. Uncomment the Twilio section below and fill in credentials
 * 
 * To enable REAL WhatsApp sending via Meta Cloud API:
 * 1. Create a Meta Business Account: https://business.facebook.com
 * 2. Set up WhatsApp Business Account
 * 3. Generate a permanent token
 * 4. Uncomment the Meta section below
 */

function sendWhatsApp($to, $message) {
    $log = "=== WHATSAPP ===\nTo: $to\nTime: " . date('Y-m-d H:i:s') . "\n$message\n===============\n\n";
    @file_put_contents(__DIR__ . '/whatsapp-log.txt', $log, FILE_APPEND);
    
    /* --- Twilio API (uncomment and fill in to enable) ---
    $sid = "your_twilio_account_sid";
    $token = "your_twilio_auth_token";
    $from = "whatsapp:+14155238886"; // Twilio WhatsApp number
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.twilio.com/2010-04-01/Accounts/$sid/Messages.json");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        "From" => $from,
        "To" => "whatsapp:$to",
        "Body" => $message
    ]));
    curl_setopt($ch, CURLOPT_USERPWD, "$sid:$token");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resp = curl_exec($ch);
    curl_close($ch);
    return $resp;
    --- End Twilio --- */
    
    /* --- Meta Cloud API (uncomment and fill in to enable) ---
    $token = "your_meta_permanent_token";
    $phone_number_id = "your_phone_number_id";
    
    $data = [
        "messaging_product" => "whatsapp",
        "to" => $to,
        "type" => "text",
        "text" => ["body" => $message]
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://graph.facebook.com/v17.0/$phone_number_id/messages");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resp = curl_exec($ch);
    curl_close($ch);
    return $resp;
    --- End Meta --- */
    
    return true;
}

function sendAppointmentAlert($admin_whatsapp, $patient_name, $patient_phone, $date, $time_slot) {
    if (empty($admin_whatsapp)) return false;
    
    $msg = " New Appointment Booking\n"
         . "Patient: $patient_name\n"
         . "Phone: " . ($patient_phone ?: 'N/A') . "\n"
         . "Date: $date\n"
         . "Time: $time_slot\n"
         . "Please check the dashboard for details.";
    
    return sendWhatsApp($admin_whatsapp, $msg);
}
?>