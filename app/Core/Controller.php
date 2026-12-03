<?php

declare(strict_types=1);

abstract class Controller
{
    public function __construct(protected array $config, protected Storage $storage)
    {
    }

    protected function render(string $view, array $data = []): void
    {
        View::render($view, $data + [
            'config' => $this->config,
            'siteData' => $data['siteData'] ?? $this->storage->all(),
        ]);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $this->url($path));
        exit;
    }

    protected function url(string $path): string
    {
        return rtrim($this->config['base_url'], '/') . $path;
    }

    protected function input(string $key, string $default = ''): string
    {
        return trim((string) ($_POST[$key] ?? $_GET[$key] ?? $default));
    }

    protected function renderError(int $statusCode, string $title, string $message): void
    {
        View::renderError($statusCode, $this->config, $this->storage, $title, $message);
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!Session::validateCsrf(is_string($token) ? $token : null)) {
            $this->renderError(
                403,
                'انتهت صلاحية الجلسة أو رمز التحقق',
                'رمز التحقق الأمني (CSRF) غير صالح أو منتهي الصلاحية. يرجى العودة وتحديث الصفحة ثم إعادة المحاولة.'
            );
            exit;
        }
    }
}
