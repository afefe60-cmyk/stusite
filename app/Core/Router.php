<?php

declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function __construct(private array $config, private Storage $storage)
    {
    }

    public function get(string $path, array $action): void
    {
        $this->map('GET', $path, $action);
    }

    public function post(string $path, array $action): void
    {
        $this->map('POST', $path, $action);
    }

    private function map(string $method, string $path, array $action): void
    {
        $this->routes[$method][$path] = $action;
    }

    public function dispatch(string $method, string $path): void
    {
        $action = $this->routes[$method][$path] ?? null;
        $params = [];

        if ($action === null) {
            foreach ($this->routes[$method] ?? [] as $routePath => $routeAction) {
                if (str_contains($routePath, '{')) {
                    $pattern = '#^' . preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $routePath) . '$#';
                    if (preg_match($pattern, $path, $matches)) {
                        $action = $routeAction;
                        foreach ($matches as $key => $val) {
                            if (!is_numeric($key)) {
                                $params[$key] = $val;
                                $_GET[$key] = $val;
                            }
                        }
                        break;
                    }
                }
            }
        }

        if ($action === null) {
            View::renderError(
                404,
                $this->config,
                $this->storage,
                __t('الصفحة غير موجودة', 'Page Not Found'),
                __t('عذراً، الرابط الذي طلبته غير متاح أو قد تم نقله.', 'Sorry, the requested URL is unavailable or has been moved.')
            );
            return;
        }

        [$controllerClass, $controllerMethod] = $action;
        $controller = new $controllerClass($this->config, $this->storage);
        $controller->{$controllerMethod}($params);
    }
}
