<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function patch(string $path, array $handler, array $middleware = []): void
    {
        $this->add('PATCH', $path, $handler, $middleware);
    }

    public function delete(string $path, array $handler, array $middleware = []): void
    {
        $this->add('DELETE', $path, $handler, $middleware);
    }

    private function add(string $method, string $path, array $handler, array $middleware): void
    {
        $pattern = '#^' . preg_replace('/\{(\w+)\}/', '(\d+)', $path) . '$#';
        $this->routes[] = compact('method', 'pattern', 'handler', 'middleware');
    }

    public function dispatch(string $method, string $path): void
    {
        if ($method === 'HEAD') {
            $method = 'GET';
        }
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['pattern'], $path, $matches)) {
                continue;
            }
            // CSRF is enforced for every request that changes data.
            if ($method !== 'GET' && !Csrf::isValid()) {
                Response::error(419, 'Invalid or missing CSRF token.', $path);
                return;
            }
            foreach ($route['middleware'] as $middleware) {
                if (!$middleware->handle($path)) {
                    return;
                }
            }
            [$class, $action] = $route['handler'];
            (new $class())->$action(...array_map('intval', array_slice($matches, 1)));
            return;
        }
        Response::error(404, 'Page not found.', $path);
    }
}
