<?php
class View
{
    public static function make(string $view, array $data = [], ?string $layout = null): string
    {
        extract($data, EXTR_SKIP);
        ob_start();

        $viewPath = VIEW_PATH . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "<!-- View not found: {$view} -->";
        }

        $content = ob_get_clean();

        if ($layout) {
            $layoutPath = VIEW_PATH . 'layouts/' . $layout . '.php';
            if (file_exists($layoutPath)) {
                ob_start();
                require $layoutPath;
                return ob_get_clean();
            }
        }

        return $content;
    }

    public static function makeRaw(string $rawContent, ?string $layout = null): string
    {
        if ($layout) {
            ob_start();
            $content = $rawContent;
            $layoutPath = VIEW_PATH . 'layouts/' . $layout . '.php';
            if (file_exists($layoutPath)) {
                require $layoutPath;
                return ob_get_clean();
            }
        }
        return $rawContent;
    }

    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        echo self::make($view, $data, $layout);
    }

    public static function component(string $name, array $data = []): void
    {
        $compPath = VIEW_PATH . 'components/' . $name . '.php';
        if (file_exists($compPath)) {
            extract($data, EXTR_SKIP);
            require $compPath;
        }
    }

    public static function asset(string $path): string
    {
        return BASE_URL . 'public/assets/' . ltrim($path, '/');
    }

    public static function upload(string $path): string
    {
        return BASE_URL . 'public/uploads/' . ltrim($path, '/');
    }
}
