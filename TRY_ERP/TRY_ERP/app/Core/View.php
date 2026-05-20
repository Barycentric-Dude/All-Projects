<?php
// ============================================================
// TRY ERP - View / Template Engine
// ============================================================

namespace App\Core;

class View
{
    private $layout = 'layouts/main';
    private $section = null;
    private $sections = [];

    public function render($view, $data = [])
    {
        extract($data);

        $viewPath = str_replace('.', DS, $view);
        $viewFile = VIEW_PATH . DS . $viewPath . '.php';

        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: {$viewFile}");
        }

        // Start output buffering for content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render with layout
        $layoutFile = VIEW_PATH . DS . $this->layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    public function renderPartial($view, $data = [])
    {
        extract($data);
        $viewPath = str_replace('.', DS, $view);
        $viewFile = VIEW_PATH . DS . $viewPath . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        }
    }

    public function setLayout($layout)
    {
        $this->layout = $layout;
    }

    public function startSection($name)
    {
        $this->section = $name;
        ob_start();
    }

    public function endSection()
    {
        $this->sections[$this->section] = ob_get_clean();
        $this->section = null;
    }

    public function section($name)
    {
        return $this->sections[$name] ?? '';
    }

    public function escape($value)
    {
        return Security::escape($value);
    }

    public function include($view, $data = [])
    {
        $this->renderPartial($view, $data);
    }
}
