<?php

namespace App\Framework;

class View {
    protected static $viewPath = __DIR__ . '/../../views/';

    public static function render($view, $data = []) {
        $viewFile = self::$viewPath . $view . '.php';

        if (!file_exists($viewFile)) {
            die("Lỗi: View '$view' không tồn tại.");
        }

        extract($data);
        require $viewFile;
    }
}
