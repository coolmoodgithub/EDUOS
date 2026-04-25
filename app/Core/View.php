<?php

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        $viewFile = base_path('app/Views/' . str_replace('.', '/', $view) . '.php');

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View not found: {$view}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = base_path('app/Views/layouts/' . $layout . '.php');

            if (!file_exists($layoutFile)) {
                throw new RuntimeException("Layout not found: {$layout}");
            }

            require $layoutFile;
            return;
        }

        echo $content;
    }
}