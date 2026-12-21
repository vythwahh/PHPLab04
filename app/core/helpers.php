<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key): mixed
{
    static $config = null;
    $config ??= require BASE_PATH . '/config/config.php';
    return $config[$key] ?? null;
}

function url(string $path = '/'): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('/' . ltrim($path, '/'));
}

function money(int $amount): string
{
    return number_format($amount, 0, ',', '.') . ' đ';
}

function format_datetime_vn(string $datetime): string
{
    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $datetime);
    return $dt ? $dt->format('d/m/Y H:i') : $datetime;
}

function abort(int $code, string $message = ''): never
{
    $titles = [
        403 => 'Không có quyền truy cập',
        404 => 'Không tìm thấy trang',
        405 => 'Phương thức không được phép',
        422 => 'Dữ liệu không hợp lệ',
        500 => 'Lỗi hệ thống',
    ];
    http_response_code($code);
    echo View::render('errors/error', [
        'title'   => $titles[$code] ?? 'Lỗi',
        'code'    => $code,
        'message' => $message,
    ]);
    exit;
}

function detect_base_url(): string
{
    if (PHP_SAPI === 'cli-server') {
        return '';
    }
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($base !== '' && !str_starts_with($path, $base . '/') && $path !== $base && str_ends_with($base, '/public')) {
        $base = substr($base, 0, -strlen('/public'));
    }
    return $base === '/' ? '' : $base;
}
