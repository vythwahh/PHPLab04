<?php
declare(strict_types=1);

final class View
{
    public static function render(string $_view, array $_vars = [], ?string $_layout = 'layouts/main'): string
    {
        $_file = BASE_PATH . "/app/views/{$_view}.php";
        if (!is_file($_file)) {
            throw new RuntimeException("Không tìm thấy view: {$_view}");
        }

        extract($_vars);
        ob_start();
        require $_file;
        $content = ob_get_clean();

        if ($_layout === null) {
            return $content;
        }

        ob_start();
        require BASE_PATH . "/app/views/{$_layout}.php";
        return ob_get_clean();
    }
}
