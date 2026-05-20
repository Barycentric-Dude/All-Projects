<?php
function asset($path) {
    return ASSETS_URL . '/' . ltrim($path, '/');
}

function uploadUrl($path) {
    return UPLOADS_URL . '/' . ltrim($path, '/');
}

function url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

function old($key, $default = '') {
    return $_POST[$key] ?? $default;
}

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function formatDate($date, $format = 'd-m-Y') {
    if (!$date || $date == '0000-00-00') return '-';
    return date($format, strtotime($date));
}

function formatDateTime($datetime, $format = 'd-m-Y h:i A') {
    if (!$datetime) return '-';
    return date($format, strtotime($datetime));
}

function formatMoney($amount) {
    return '₹ ' . number_format($amount ?? 0, 2);
}

function statusBadge($status) {
    $colors = [
        'active' => 'success',
        'inactive' => 'secondary',
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        'open' => 'info',
        'assigned' => 'primary',
        'in_progress' => 'warning',
        'resolved' => 'success',
        'closed' => 'secondary',
        'paid' => 'success',
        'unpaid' => 'danger',
        'partial' => 'warning',
        'overdue' => 'danger',
        'draft' => 'secondary',
        'generated' => 'info',
        'published' => 'success',
        'archived' => 'secondary',
        'available' => 'success',
        'allocated' => 'warning',
        'reserved' => 'info',
        'received' => 'info',
        'delivered' => 'success',
        'returned' => 'warning',
        'present' => 'success',
        'absent' => 'danger',
        'leave' => 'warning',
        'verified' => 'success',
        'not_required' => 'secondary',
        'owner' => 'primary',
        'tenant' => 'info',
        'vacant' => 'secondary',
        'owned' => 'primary',
        'rented' => 'info',
        'normal' => 'secondary',
        'important' => 'warning',
        'urgent' => 'danger',
        'low' => 'info',
        'medium' => 'warning',
        'high' => 'danger',
    ];
    $color = $colors[$status] ?? 'secondary';
    return "<span class='badge bg-{$color}'>{$status}</span>";
}

function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function getMonths() {
    return [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
    ];
}

function getMonthName($monthNumber) {
    $months = getMonths();
    return $months[(int)$monthNumber] ?? '-';
}

function generateBillNo($societyId, $month, $flatId) {
    return 'BILL-' . str_pad($societyId, 3, '0', STR_PAD_LEFT) . '-' . 
           date('Ym', strtotime($month)) . '-' . str_pad($flatId, 4, '0', STR_PAD_LEFT);
}

function generateReceiptNo($societyId) {
    return 'RCP-' . str_pad($societyId, 3, '0', STR_PAD_LEFT) . '-' . date('Ymd') . '-' . rand(1000, 9999);
}

function generateVoucherNo($societyId, $type) {
    $prefix = strtoupper(substr($type, 0, 3));
    return $prefix . '-' . str_pad($societyId, 3, '0', STR_PAD_LEFT) . '-' . date('Ymd') . '-' . rand(100, 999);
}
