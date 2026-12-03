<?php

declare(strict_types=1);

final class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../Views/' . $view . '.php';
    }

    public static function renderError(
        int $statusCode,
        array $config,
        ?Storage $storage,
        string $title,
        string $message
    ): void {
        http_response_code($statusCode);
        $siteData = [];
        if ($storage !== null) {
            try {
                $siteData = $storage->all();
            } catch (\Throwable) {
                $siteData = [];
            }
        }

        self::render('errors/error', [
            'statusCode' => $statusCode,
            'title' => $title,
            'message' => $message,
            'config' => $config,
            'siteData' => $siteData,
        ]);
    }

    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return View::e($value);
    }
}
