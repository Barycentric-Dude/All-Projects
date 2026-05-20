<?php
require_once '../config.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'slots':
        $date = isset($_GET['date']) ? $_GET['date'] : '';
        
        if (!$date) {
            response(false, 'Date is required');
        }
        
        if ($date < CALENDAR_START || $date > CALENDAR_END) {
            response(false, 'Date out of allowed range');
        }
        
        $dayOfWeek = date('w', strtotime($date));
        if ($dayOfWeek == 0) {
            response(false, 'Sunday is not available');
        }
        
        $appointments = getJson(APPOINTMENTS_FILE);
        $bookedSlots = [];
        
        foreach ($appointments as $apt) {
            if ($apt['date'] === $date) {
                $bookedSlots[] = $apt['time'];
            }
        }
        
        $availableSlots = [];
        
        for ($hour = WORKING_START; $hour < WORKING_END; $hour++) {
            for ($min = 0; $min < 60; $min += SESSION_DURATION) {
                $time = sprintf('%02d:%02d', $hour, $min);
                if (!in_array($time, $bookedSlots)) {
                    $availableSlots[] = $time;
                }
            }
        }
        
        response(true, '', ['slots' => $availableSlots]);
        break;
        
    case 'book':
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || !isset($data['date']) || !isset($data['time'])) {
            response(false, 'Date and time are required');
        }
        
        session_start();
        if (!isset($_SESSION['user_id'])) {
            response(false, 'Please login to book an appointment');
        }
        
        $date = $data['date'];
        $time = $data['time'];
        
        if ($date < CALENDAR_START || $date > CALENDAR_END) {
            response(false, 'Date out of allowed range');
        }
        
        $dayOfWeek = date('w', strtotime($date));
        if ($dayOfWeek == 0) {
            response(false, 'Sunday is not available');
        }
        
        $appointments = getJson(APPOINTMENTS_FILE);
        
        foreach ($appointments as $apt) {
            if ($apt['date'] === $date && $apt['time'] === $time) {
                response(false, 'This slot is already booked');
            }
        }
        
        $newAppointment = [
            'id' => count($appointments) + 1,
            'user_id' => $_SESSION['user_id'],
            'user_name' => $_SESSION['user_name'],
            'user_email' => $_SESSION['user_email'],
            'date' => $date,
            'time' => $time,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $appointments[] = $newAppointment;
        saveJson(APPOINTMENTS_FILE, $appointments);
        
        response(true, 'Appointment booked successfully');
        break;
        
    case 'my':
        session_start();
        if (!isset($_SESSION['user_id'])) {
            response(false, 'Please login');
        }
        
        $appointments = getJson(APPOINTMENTS_FILE);
        $myAppointments = [];
        
        foreach ($appointments as $apt) {
            if ($apt['user_id'] == $_SESSION['user_id']) {
                $myAppointments[] = $apt;
            }
        }
        
        usort($myAppointments, function($a, $b) {
            return strcmp($a['date'] . $a['time'], $b['date'] . $b['time']);
        });
        
        response(true, '', ['appointments' => $myAppointments]);
        break;
        
    default:
        response(false, 'Invalid action');
}