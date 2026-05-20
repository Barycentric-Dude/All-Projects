<?php
namespace App\Controllers\Api;

use App\Core\Controller;

class ApiController extends Controller
{
    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function error(string $message, int $status = 400): void
    {
        $this->json(['error' => $message, 'status' => $status], $status);
    }

    protected function success($data = null, string $message = 'OK'): void
    {
        $this->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ]);
    }

    protected function getJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            if (!empty($raw)) {
                file_put_contents(LOG_PATH . '/api_debug.log', date('Y-m-d H:i:s') . " RAW=[" . bin2hex($raw) . "] JSON_ERROR=" . json_last_error_msg() . "\n", FILE_APPEND);
            }
        }

        return is_array($data) ? $data : [];
    }
}
