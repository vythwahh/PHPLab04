<?php
declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $staticPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
    $candidate  = realpath(__DIR__ . $staticPath);
    if ($candidate !== false && str_starts_with($candidate, __DIR__ . DIRECTORY_SEPARATOR) && is_file($candidate)) {
        return false;
    }
}

define('BASE_PATH', dirname(__DIR__));
date_default_timezone_set('Asia/Ho_Chi_Minh');

spl_autoload_register(static function (string $class): void {
    foreach (['core', 'models', 'controllers', 'services', 'services/tickets'] as $dir) {
        $file = BASE_PATH . "/app/{$dir}/{$class}.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require BASE_PATH . '/app/core/helpers.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_name("CLUBHUB_SESSID");
session_start();

define('BASE_URL', detect_base_url());

$router = new Router();
require BASE_PATH . '/config/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
