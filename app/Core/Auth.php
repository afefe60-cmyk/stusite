<?php

declare(strict_types=1);

final class Auth
{
    private static string $baseUrl = '';

    public static function setBaseUrl(string $url): void
    {
        self::$baseUrl = rtrim($url, '/');
    }

    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function attempt(Storage $storage, string $username, string $password): bool
    {
        $user = $storage->findUserByUsername($username);

        if ($user !== null && password_verify($password, $user['password'])) {
            Session::put('user', $user);
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        Session::forget('user');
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
            http_response_code(403);
            echo '403';
            exit;
        }

        return $user;
    }
}
