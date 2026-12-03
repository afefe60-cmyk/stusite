<?php

declare(strict_types=1);

/**
 * Simple file-backed sliding-window rate limiter stored in storage/rate_limits.
 */
final class RateLimiter
{
    private static function storageDir(): string
    {
        $dir = __DIR__ . '/../../storage/rate_limits';
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        return $dir;
    }

    private static function filePath(string $key): string
    {
        return self::storageDir() . DIRECTORY_SEPARATOR . hash('sha256', $key) . '.json';
    }

    public static function clientIp(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public static function tooManyAttempts(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $attempts = self::pruneOldAttempts(self::readAttempts($key), $decaySeconds);
        return count($attempts) >= $maxAttempts;
    }

    public static function remainingSeconds(string $key, int $decaySeconds): int
    {
        $attempts = self::pruneOldAttempts(self::readAttempts($key), $decaySeconds);
        if ($attempts === []) {
            return 0;
        }
        $oldest = min($attempts);
        return max(1, ($oldest + $decaySeconds) - time());
    }

    public static function hit(string $key, int $decaySeconds): int
    {
        $attempts = self::pruneOldAttempts(self::readAttempts($key), $decaySeconds);
        $attempts[] = time();
        self::writeAttempts($key, $attempts);
        return count($attempts);
    }

    public static function clear(string $key): void
    {
        $path = self::filePath($key);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** @return int[] */
    private static function readAttempts(string $key): array
    {
        $path = self::filePath($key);
        if (!is_file($path)) {
            return [];
        }
        $raw = @file_get_contents($path);
        if (!is_string($raw) || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        return array_values(array_filter(array_map('intval', $decoded), static fn (int $ts): bool => $ts > 0));
    }

    /** @param int[] $attempts */
    private static function writeAttempts(string $key, array $attempts): void
    {
        $path = self::filePath($key);
        @file_put_contents($path, json_encode(array_values($attempts)), LOCK_EX);
    }

    /**
     * @param int[] $attempts
     * @return int[]
     */
    private static function pruneOldAttempts(array $attempts, int $decaySeconds): array
    {
        $cutoff = time() - $decaySeconds;
        return array_values(array_filter($attempts, static fn (int $ts): bool => $ts > $cutoff));
    }
}
