<?php
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function baseUrl($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

function assetUrl($path) {
    return baseUrl('assets/' . ltrim($path, '/'));
}

function uploadUrl($path) {
    return baseUrl('uploads/' . ltrim($path, '/'));
}

function adminUrl($path = '') {
    return baseUrl('admin/' . ltrim($path, '/'));
}

function apiUrl($path = '') {
    return baseUrl('api/' . ltrim($path, '/'));
}

function currentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

function isActive($path, $class = 'active') {
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return strpos($url, $path) !== false ? $class : '';
}

function isRoute($route, $class = 'active') {
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return trim($url, '/') === trim($route, '/') ? $class : '';
}

function old($field, $default = '') {
    return isset($_POST[$field]) ? Security::sanitizeInput($_POST[$field]) : $default;
}

function setOld($data) {
    $_SESSION['old_input'] = $data;
}

function getOld($field, $default = '') {
    $old = Session::get('old_input', []);
    return isset($old[$field]) ? $old[$field] : $default;
}

function clearOld() {
    Session::remove('old_input');
}

function showSuccess($message) {
    Session::setFlash('success', $message, 'success');
}

function showError($message) {
    Session::setFlash('error', $message, 'danger');
}

function showInfo($message) {
    Session::setFlash('info', $message, 'info');
}

function showWarning($message) {
    Session::setFlash('warning', $message, 'warning');
}

function displayFlash() {
    $types = ['success', 'error', 'info', 'warning'];
    $icons = ['success' => 'check-circle', 'error' => 'exclamation-circle', 'info' => 'info-circle', 'warning' => 'exclamation-triangle'];
    foreach ($types as $type) {
        $flash = Session::getFlash($type);
        if ($flash) {
            echo '<div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show" role="alert">
                    <i class="fas fa-' . $icons[$type] . ' me-2"></i>' . $flash['message'] . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
    }
}

function formatDate($date, $format = 'd M Y') {
    if (!$date || $date === '0000-00-00') return '';
    return date($format, strtotime($date));
}

function formatDateTime($datetime, $format = 'd M Y h:i A') {
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}

function formatMoney($amount, $symbol = true) {
    $currency = defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : '$';
    return ($symbol ? $currency : '') . number_format((float)$amount, 2);
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    $intervals = [
        31536000 => 'year', 2592000 => 'month',
        604800 => 'week', 86400 => 'day',
        3600 => 'hour', 60 => 'minute', 1 => 'second'
    ];
    foreach ($intervals as $secs => $label) {
        $count = floor($diff / $secs);
        if ($count >= 1) {
            return $count . ' ' . $label . ($count > 1 ? 's' : '') . ' ago';
        }
    }
    return 'just now';
}

function truncate($text, $length = 100, $ellipsis = '...') {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $ellipsis;
}

function slugify($text) {
    $text = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    return strtolower($text);
}

function generateCode($prefix = '', $length = 8) {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $prefix . $code;
}

function generateStudentId($year, $classId) {
    $db = Database::getInstance();
    $result = $db->query("SELECT COUNT(*) as count FROM students WHERE YEAR(created_at) = ?")->bind(1, $year)->single();
    $num = str_pad(($result->count + 1), 4, '0', STR_PAD_LEFT);
    return 'STU' . $year . $classId . $num;
}

function getStatusBadge($status) {
    $badges = [
        'active' => 'success', 'inactive' => 'secondary',
        'pending' => 'warning', 'approved' => 'success',
        'rejected' => 'danger', 'suspended' => 'danger',
        'graduated' => 'info', 'transferred' => 'primary',
        'paid' => 'success', 'unpaid' => 'danger',
        'partial' => 'warning', 'cancelled' => 'secondary',
    ];
    $class = isset($badges[$status]) ? $badges[$status] : 'primary';
    return '<span class="badge bg-' . $class . '">' . ucfirst($status) . '</span>';
}

function getInitials($name) {
    $words = explode(' ', $name);
    $initials = '';
    foreach ($words as $word) {
        if (!empty($word)) {
            $initials .= strtoupper($word[0]);
        }
    }
    return substr($initials, 0, 2);
}

function getAvatar($name, $size = 80) {
    $initials = getInitials($name);
    $colors = ['4e73df', '1cc88a', '36b9cc', 'f6c23e', 'e74a3b', '858796', '5a5c69', '2e59d9', '17a673', '2c9faf'];
    $color = $colors[crc32($name) % count($colors)];
    return 'https://ui-avatars.com/api/?name=' . urlencode($initials) . '&size=' . $size . '&background=' . $color . '&color=ffffff&font-size=0.4';
}

function getUserRoleName($roleId) {
    $roles = [1 => 'Super Admin', 2 => 'Admin', 3 => 'Teacher', 4 => 'Coordinator', 5 => 'Student', 6 => 'Staff', 7 => 'Parent'];
    return isset($roles[$roleId]) ? $roles[$roleId] : 'Unknown';
}

function canAccess($permission) {
    if (!Session::isLoggedIn()) return false;
    $roleId = Session::userRole();
    if ($roleId == ROLE_SUPER_ADMIN) return true;
    $permissions = Session::get('user_permissions', []);
    return in_array($permission, $permissions);
}

function requirePermission($permission) {
    if (!canAccess($permission)) {
        showError('You do not have permission to access this page');
        redirect('dashboard');
    }
}

function isSuperAdmin() {
    return Session::isRole(ROLE_SUPER_ADMIN);
}

function isAdmin() {
    return Session::isRole(ROLE_ADMIN) || Session::isRole(ROLE_SUPER_ADMIN);
}

function isTeacher() {
    return Session::isRole(ROLE_TEACHER);
}

function isStudent() {
    return Session::isRole(ROLE_STUDENT);
}

function isStaff() {
    return Session::isRole(ROLE_STAFF);
}

function isParent() {
    return Session::isRole(ROLE_PARENT);
}

function isCoordinator() {
    return Session::isRole(ROLE_COORDINATOR);
}

function getAcademicYears() {
    $db = Database::getInstance();
    return $db->query("SELECT * FROM academic_years ORDER BY is_current DESC, start_date DESC")->resultSet();
}

function getCurrentAcademicYear() {
    $db = Database::getInstance();
    return $db->query("SELECT * FROM academic_years WHERE is_current = 1 LIMIT 1")->single();
}

function getSetting($key, $default = '') {
    static $settings = null;
    if ($settings === null) {
        $db = Database::getInstance();
        $rows = $db->query("SELECT setting_key, setting_value FROM settings")->resultSet();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }
    }
    return isset($settings[$key]) ? $settings[$key] : $default;
}

function getFullSetting($key, $default = '') {
    $db = Database::getInstance();
    $result = $db->query("SELECT * FROM settings WHERE setting_key = ?")->bind(1, $key)->single();
    return $result ? $result->setting_value : $default;
}

function getThemeConfig($key, $default = '') {
    return getSetting('theme_' . $key, $default);
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function jsonSuccess($data = null, $message = 'Success') {
    return jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}

function jsonError($message = 'Error', $statusCode = 400) {
    return jsonResponse(['success' => false, 'message' => $message], $statusCode);
}

function jsonValidationError($errors) {
    return jsonResponse(['success' => false, 'message' => 'Validation Error', 'errors' => $errors], 422);
}

function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function getRequestData() {
    $data = json_decode(file_get_contents('php://input'), true);
    return $data ?: $_POST;
}

function uploadFile($file, $targetDir, $allowedTypes = null, $maxSize = null) {
    $maxSize = $maxSize ?: UPLOAD_MAX_SIZE;
    $allowedTypes = $allowedTypes ?: explode(',', ALLOWED_EXTENSIONS);
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error code: ' . $file['error']];
    }
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size exceeds limit'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }
    $targetDir = rtrim($targetDir, '/') . '/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $filename = time() . '_' . Security::sanitizeFilename($file['name']);
    $filepath = $targetDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $filepath, 'size' => $file['size'], 'type' => $ext];
    }
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

function deleteFile($filepath) {
    if (file_exists($filepath) && is_file($filepath)) {
        return unlink($filepath);
    }
    return false;
}

function sendEmail($to, $subject, $body, $attachments = []) {
    if (MAIL_DRIVER === 'smtp' && !empty(MAIL_HOST)) {
        require_once dirname(__DIR__) . '/libs/PHPMailer/PHPMailer.php';
        require_once dirname(__DIR__) . '/libs/PHPMailer/SMTP.php';
        require_once dirname(__DIR__) . '/libs/PHPMailer/Exception.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = MAIL_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = MAIL_USERNAME;
            $mail->Password = MAIL_PASSWORD;
            $mail->SMTPSecure = MAIL_ENCRYPTION;
            $mail->Port = MAIL_PORT;
            $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            foreach ($attachments as $attachment) {
                $mail->addAttachment($attachment);
            }
            return $mail->send();
        } catch (Exception $e) {
            error_log('Mail Error: ' . $e->getMessage());
            return false;
        }
    }
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM_ADDRESS . ">\r\n";
    return mail($to, $subject, $body, $headers);
}

function sendSMS($number, $message) {
    $provider = getSetting('sms_provider', 'twilio');
    if ($provider === 'twilio') {
        $sid = getSetting('twilio_sid');
        $token = getSetting('twilio_token');
        $from = getSetting('twilio_from');
        if ($sid && $token) {
            $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";
            $data = ['From' => $from, 'To' => $number, 'Body' => $message];
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_USERPWD, "{$sid}:{$token}");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);
            return $response;
        }
    }
    return false;
}

function logMessage($message, $type = 'info') {
    $logDir = dirname(__DIR__) . '/logs';
    if (!is_dir($logDir)) mkdir($logDir, 0777, true);
    $logFile = $logDir . '/app_' . date('Y-m-d') . '.log';
    $entry = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($type) . '] ' . $message . PHP_EOL;
    file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

function debugLog($data) {
    $logDir = dirname(__DIR__) . '/logs';
    if (!is_dir($logDir)) mkdir($logDir, 0777, true);
    $logFile = $logDir . '/debug.log';
    $entry = '[' . date('Y-m-d H:i:s') . '] ' . print_r($data, true) . PHP_EOL . str_repeat('-', 80) . PHP_EOL;
    file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

function paginate($totalItems, $currentPage, $perPage, $url = '') {
    $totalPages = ceil($totalItems / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $pagination = [
        'total' => $totalItems,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => ($currentPage - 1) * $perPage,
        'prev' => $currentPage > 1 ? $currentPage - 1 : null,
        'next' => $currentPage < $totalPages ? $currentPage + 1 : null,
    ];
    return $pagination;
}

function renderPagination($pagination, $url) {
    if ($pagination['total_pages'] <= 1) return '';
    $html = '<nav><ul class="pagination justify-content-center">';
    $html .= '<li class="page-item ' . ($pagination['current_page'] <= 1 ? 'disabled' : '') . '">';
    $html .= '<a class="page-link" href="' . $url . '?page=' . ($pagination['current_page'] - 1) . '">Previous</a></li>';
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i == $pagination['current_page'] ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>';
    }
    $html .= '<li class="page-item ' . ($pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : '') . '">';
    $html .= '<a class="page-link" href="' . $url . '?page=' . ($pagination['current_page'] + 1) . '">Next</a></li>';
    $html .= '</ul></nav>';
    return $html;
}
