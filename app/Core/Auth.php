<?php

declare(strict_types=1);

final class Auth
{
    private static string $baseUrl = '';
    private static ?array $appConfig = null;
    private static ?Storage $appStorage = null;

    public static function setBaseUrl(string $url): void
    {
        self::$baseUrl = rtrim($url, '/');
    }

    public static function setContext(array $config, Storage $storage): void
    {
        self::$appConfig = $config;
        self::$appStorage = $storage;
    }

    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function attempt(Storage $storage, string $username, string $password): bool
    {
        $user = $storage->findUserByUsername($username);

        if ($user !== null && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            unset($user['password']);
            Session::put('user', $user);
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        Session::forget('user');
        Session::forget('_csrf_token');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function requireLogin(): array
    {
        $user = self::user();

        if ($user === null) {
            $redirectUrl = (self::$baseUrl !== '' ? self::$baseUrl : '') . '/login';
            header('Location: ' . $redirectUrl);
            exit;
        }

        return $user;
    }

    public static function requireRole(string $role): array
    {
        $user = self::requireLogin();

        if (($user['role'] ?? '') !== $role) {
            View::renderError(
                403,
                self::$appConfig ?? ['base_url' => self::$baseUrl],
                self::$appStorage,
                __t('غير مصرح بالوصول', 'Access Denied'),
                __t('ليس لديك الصلاحية اللازمة للوصول إلى هذه الصفحة.', 'You do not have permission to access this page.')
            );
            exit;
        }

        return $user;
    }
}
