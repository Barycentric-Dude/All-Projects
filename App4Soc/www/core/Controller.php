<?php
class Controller {
    protected $db;
    protected $viewData = [];
    protected $layout = 'main';

    public function __construct() {
        $this->db = Database::getInstance();
        $this->init();
    }

    protected function init() {}

    protected function render($view, $data = []) {
        $this->viewData = array_merge($this->viewData, $data);
        $this->viewData['content'] = $this->renderView($view, $this->viewData);

        if ($this->layout) {
            $layoutPath = BASE_PATH . 'views' . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . $this->layout . '.php';
            if (file_exists($layoutPath)) {
                extract($this->viewData);
                require $layoutPath;
            } else {
                echo $this->viewData['content'];
            }
        } else {
            echo $this->viewData['content'];
        }
    }

    protected function renderView($view, $data = []) {
        $viewPath = BASE_PATH . 'views' . DIRECTORY_SEPARATOR . str_replace('.', DIRECTORY_SEPARATOR, $view) . '.php';
        if (file_exists($viewPath)) {
            extract($data);
            ob_start();
            require $viewPath;
            return ob_get_clean();
        }
        return "View not found: {$view}";
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url) {
        header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
        exit;
    }

    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function getPost($key = null, $default = null) {
        if ($key === null) return $_POST;
        return $_POST[$key] ?? $default;
    }

    protected function getQuery($key = null, $default = null) {
        if ($key === null) return $_GET;
        return $_GET[$key] ?? $default;
    }

    protected function getFile($key) {
        return $_FILES[$key] ?? null;
    }

    protected function uploadFile($file, $subdir = '') {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];

        if (!in_array($ext, $allowed)) return null;

        $uploadDir = UPLOADS_PATH . ($subdir ? $subdir . DIRECTORY_SEPARATOR : '');
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $filename = uniqid() . '_' . time() . '.' . $ext;
        $dest = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return ($subdir ? $subdir . '/' : '') . $filename;
        }
        return null;
    }

    protected function setFlash($key, $value) {
        Session::setFlash($key, $value);
    }

    protected function getFlash($key, $default = null) {
        return Session::getFlash($key, $default);
    }

    protected function paginate($sql, $params = [], $perPage = 20) {
        $page = max(1, intval($this->getQuery('page', 1)));
        $countSql = "SELECT COUNT(*) as total FROM ({$sql}) as t";
        $total = $this->db->fetch($countSql, $params)['total'];
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;

        $data = $this->db->fetchAll($sql . " LIMIT {$perPage} OFFSET {$offset}", $params);

        return [
            'data' => $data,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_next' => $page < $totalPages,
            'has_prev' => $page > 1,
        ];
    }
}
