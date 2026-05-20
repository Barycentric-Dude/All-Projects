<?php
class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = null): string
    {
        return View::make($view, $data, $layout);
    }

    protected function redirect(string $url): void
    {
        $url = (str_starts_with($url, 'http')) ? $url : BASE_URL . ltrim($url, '/');
        header('Location: ' . $url);
        exit;
    }

    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL . 'admin/dashboard';
        header('Location: ' . $referer);
        exit;
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function validate(array $data, array $rules): array
    {
        $validator = new Validator();
        return $validator->validate($data, $rules);
    }

    protected function requireAuth(): void
    {
        Auth::requireAuth();
    }

    protected function requireRole(string $role): void
    {
        $this->requireAuth();
        if (!Auth::hasRole($role)) {
            $this->redirect('admin/dashboard');
        }
    }
}
