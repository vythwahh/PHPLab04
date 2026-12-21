<?php
declare(strict_types=1);

final class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [];

    public function get(string $pattern, array $action): void
    {
        $this->routes['GET'][$pattern] = $action;
    }

    public function post(string $pattern, array $action): void
    {
        $this->routes['POST'][$pattern] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->path($uri);
        $allowed = [];

        foreach ($this->routes as $routeMethod => $routes) {
            foreach ($routes as $pattern => [$class, $action]) {
                $regex = preg_replace_callback('#\{(\w+)\}#', static function (array $m): string {
                    return $m[1] === 'id' ? '(\d+)' : '([^/]+)';
                }, $pattern);
                if (!preg_match('#^' . $regex . '$#', $path, $params)) {
                    continue;
                }
                if ($routeMethod !== $method) {
                    $allowed[] = $routeMethod;
                    continue;
                }
                array_shift($params);
                (new $class())->$action(...$params);
                return;
            }
        }

        if ($allowed) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            abort(405, "URL này không nhận phương thức {$method}.");
        }
        abort(404, 'Không có route nào khớp với ' . $path);
    }

    private function path(string $uri): string
    {
        $path = rawurldecode(parse_url($uri, PHP_URL_PATH) ?: '/');
        if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
            $path = substr($path, strlen(BASE_URL));
        }
        return '/' . trim($path, '/');
    }
}
