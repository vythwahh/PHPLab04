<?php
declare(strict_types=1);

final class HelloController
{
    public function index(): void
    {
        echo 'Router hoạt động! Đây là HelloController@index';
    }

    public function greet(string $name): void
    {
        echo 'Xin chào ' . e($name) . ' — tham số {name} lấy từ URL';
    }
}
