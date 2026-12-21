<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        echo View::render($view, $data);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path), true, 303);
        exit;
    }

    protected function toId(string $raw): ?int
    {
        $id = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? null : $id;
    }
}
