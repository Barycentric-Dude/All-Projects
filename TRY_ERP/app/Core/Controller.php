<?php
// ============================================================
// TRY ERP - Base Controller
// ============================================================

namespace App\Core;

class Controller
{
    protected $db;
    protected $view;
    protected $auth;

    public function __construct()
    {
        $this->db = \App::getInstance()->getDatabase();
        $this->view = new View();
        $this->auth = Auth::getInstance();
    }

    protected function render($view, $data = [])
    {
        $data['auth'] = $this->auth;
        $data['flash'] = $this->getFlash();

        // Add current user data
        if ($this->auth->check()) {
            $data['currentUser'] = $this->auth->user();
            $data['currentEntityId'] = $this->auth->getCurrentEntityId();
            $data['currentEntity'] = $this->auth->getCurrentEntity();
            $data['permissions'] = $this->auth->getPermissions();
        }

        $this->view->render($view, $data);
    }

    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url)
    {
        session_write_close();
        header('Location: ' . $url);
        exit;
    }

    protected function back()
    {
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/dashboard');
    }

    protected function setFlash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function getFlash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    protected function validate($data, $rules)
    {
        $validator = new Validator();
        return $validator->validate($data, $rules);
    }

    protected function csrfField()
    {
        return Security::csrfField();
    }

    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isGet()
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    protected function getInput($key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function getPost($key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    protected function getQuery($key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }
}
