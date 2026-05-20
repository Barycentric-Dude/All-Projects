<?php
require_once '../config.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'appointments':
        session_start();
        if (!isAdmin()) {
            response(false, 'Admin access required');
        }
        
        $appointments = getJson(APPOINTMENTS_FILE);
        
        usort($appointments, function($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });
        
        response(true, '', ['appointments' => $appointments]);
        break;
        
    case 'users':
        session_start();
        if (!isAdmin()) {
            response(false, 'Admin access required');
        }
        
        $users = getJson(USERS_FILE);
        response(true, '', ['users' => $users]);
        break;
        
    case 'stats':
        session_start();
        if (!isAdmin()) {
            response(false, 'Admin access required');
        }
        
        $appointments = getJson(APPOINTMENTS_FILE);
        $users = getJson(USERS_FILE);
        
        $stats = [
            'total_users' => count($users),
            'total_appointments' => count($appointments),
            'today_appointments' => 0,
            'upcoming_appointments' => 0
        ];
        
        $today = date('Y-m-d');
        
        foreach ($appointments as $apt) {
            if ($apt['date'] === $today) {
                $stats['today_appointments']++;
            }
            if ($apt['date'] >= $today) {
                $stats['upcoming_appointments']++;
            }
        }
        
        response(true, '', ['stats' => $stats]);
        break;
        
    default:
        response(false, 'Invalid action');
}