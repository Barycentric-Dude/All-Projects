<?php
class BaseController {
    protected $db;
    protected $viewData = [];

    public function __construct() {
        $this->db = Database::getInstance();
        $this->init();
    }

    protected function init() {
        Session::init();
        $this->viewData['app_name'] = APP_NAME;
        $this->viewData['app_version'] = APP_VERSION;
        $this->viewData['site_name'] = SITE_NAME;
        $this->viewData['current_year'] = date('Y');
        $this->viewData['base_url'] = APP_URL;
        $this->viewData['csrf_token'] = Security::getCSRFToken();
        $this->viewData['csrf_field'] = Security::csrfField();
        $this->viewData['logged_in'] = Session::isLoggedIn();
        $this->viewData['user_name'] = Session::userName();
        $this->viewData['user_email'] = Session::userEmail();
        $this->viewData['user_role'] = Session::userRole();
        $this->viewData['user_id'] = Session::userId();
        $this->viewData['user_role_name'] = getUserRoleName(Session::userRole());
        $this->viewData['settings'] = $this->loadSettings();
    }

    protected function loadSettings() {
        try {
            $settings = $this->db->query("SELECT * FROM settings")->resultSet();
            $result = [];
            foreach ($settings as $s) {
                $result[$s->setting_key] = $s->setting_value;
            }
            return $result;
        } catch (Exception $e) {
            return [];
        }
    }

    protected function view($view, $data = []) {
        $data = array_merge($this->viewData, $data);
        extract($data);
        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }
        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once $viewPath;
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }

    protected function viewSimple($view, $data = []) {
        $data = array_merge($this->viewData, $data);
        extract($data);
        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }
        require_once $viewPath;
    }

    protected function adminView($view, $data = []) {
        $data = array_merge($this->viewData, $data);
        extract($data);
        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }
        require_once dirname(__DIR__) . '/views/layouts/admin_header.php';
        require_once $viewPath;
        require_once dirname(__DIR__) . '/views/layouts/admin_footer.php';
    }

    protected function authView($view, $data = []) {
        $data = array_merge($this->viewData, $data);
        extract($data);
        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }
        require_once dirname(__DIR__) . '/views/layouts/auth_header.php';
        require_once $viewPath;
        require_once dirname(__DIR__) . '/views/layouts/auth_footer.php';
    }

    protected function requireAuth() {
        if (!Session::isLoggedIn()) {
            showWarning('Please login to continue');
            redirect('login');
        }
    }

    protected function requireRole($roleId) {
        $this->requireAuth();
        if (Session::userRole() != $roleId && Session::userRole() != ROLE_SUPER_ADMIN) {
            showError('Access denied');
            redirect('dashboard');
        }
    }

    protected function requireAdmin() {
        $this->requireAuth();
        if (!isAdmin()) {
            showError('Access denied. Admin privileges required.');
            redirect('dashboard');
        }
    }

    protected function json($data, $statusCode = 200) {
        jsonResponse($data, $statusCode);
    }

    protected function jsonSuccess($data = null, $message = 'Success') {
        jsonSuccess($data, $message);
    }

    protected function jsonError($message = 'Error', $statusCode = 400) {
        jsonError($message, $statusCode);
    }

    protected function jsonValidationError($errors) {
        jsonValidationError($errors);
    }

    protected function getPost($key = null, $default = null) {
        if ($key === null) return $_POST;
        return isset($_POST[$key]) ? Security::sanitizeInput($_POST[$key]) : $default;
    }

    protected function getGet($key = null, $default = null) {
        if ($key === null) return $_GET;
        return isset($_GET[$key]) ? Security::sanitizeInput($_GET[$key]) : $default;
    }

    protected function getRequest($key = null, $default = null) {
        if ($key === null) return $_REQUEST;
        return isset($_REQUEST[$key]) ? Security::sanitizeInput($_REQUEST[$key]) : $default;
    }

    protected function validateCSRF() {
        $token = $this->getPost('csrf_token');
        if (!$token || !Security::validateCSRFToken($token)) {
            if (isAjaxRequest()) {
                $this->jsonError('Invalid security token');
            }
            showError('Invalid security token. Please try again.');
            return false;
        }
        return true;
    }

    protected function paginate($query, $countQuery, $params = [], $perPage = null) {
        $perPage = $perPage ?: PAGINATION_LIMIT;
        $page = max(1, intval($this->getGet('page', 1)));
        $offset = ($page - 1) * $perPage;
        $total = $this->db->query($countQuery);
        foreach ($params as $key => $val) {
            $total->bind($key + 1, $val);
        }
        $totalItems = $total->single()->count;
        $pagination = paginate($totalItems, $page, $perPage);
        $dataQuery = $this->db->query($query . " LIMIT ? OFFSET ?");
        foreach ($params as $key => $val) {
            $dataQuery->bind($key + 1, $val);
        }
        $dataQuery->bind(count($params) + 1, $perPage, PDO::PARAM_INT);
        $dataQuery->bind(count($params) + 2, $offset, PDO::PARAM_INT);
        $items = $dataQuery->resultSet();
        return ['items' => $items, 'pagination' => $pagination];
    }
}
