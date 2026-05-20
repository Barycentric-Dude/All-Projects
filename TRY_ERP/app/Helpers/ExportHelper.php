<?php
namespace App\Helpers;

class ExportHelper
{
    public static function csv(array $rows, array $headers, string $filename): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for Excel UTF-8
        fputcsv($output, $headers, ',', '"', '');

        foreach ($rows as $row) {
            fputcsv($output, $row, ',', '"', '');
        }

        fclose($output);
        exit;
    }

    public static function renderPrint(string $view, array $data, string $title): void
    {
        extract($data);
        $appName = config('app.name');
        $entity = \App\Core\Auth::getInstance()->getCurrentEntity();

        include VIEW_PATH . '/partials/print-header.php';
        include VIEW_PATH . '/' . str_replace('.', '/', $view) . '.php';
        include VIEW_PATH . '/partials/print-footer.php';
        exit;
    }
}
