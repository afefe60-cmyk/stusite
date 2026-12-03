<?php

declare(strict_types=1);

/**
 * Cryptographic HMAC-SHA256 signer/verifier for STU Pass QR payloads.
 */
final class StuPassSigner
{
    private const KEY_FILE = __DIR__ . '/../../storage/.app_key';

    public static function resolveKey(array $config = []): string
    {
        $configured = trim((string) ($config['app_key'] ?? getenv('APP_KEY') ?: ''));
        if ($configured !== '') {
            return $configured;
        }

        if (is_file(self::KEY_FILE)) {
            $stored = trim((string) file_get_contents(self::KEY_FILE));
            if ($stored !== '') {
                return $stored;
            }
        }

        $dir = dirname(self::KEY_FILE);
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }

        $generated = bin2hex(random_bytes(32));
        @file_put_contents(self::KEY_FILE, $generated, LOCK_EX);
        return $generated;
    }

    public static function sign(string $cardCode, string $studentNumber, array $config = []): string
    {
        $payload = self::base64UrlEncode($cardCode . '|' . $studentNumber);
        $mac = hash_hmac('sha256', $payload, self::resolveKey($config), true);
        return $payload . '.' . self::base64UrlEncode($mac);
    }

    /**
     * @return array{card_code: string, student_number: string}|null
     */
    public static function verify(string $token, array $config = []): ?array
    {
        $parts = explode('.', trim($token), 2);
        if (count($parts) !== 2) {
            return null;
        }

        [$payload, $sig] = $parts;
        if ($payload === '' || $sig === '') {
            return null;
        }

        $expectedSig = self::base64UrlEncode(
            hash_hmac('sha256', $payload, self::resolveKey($config), true)
        );
        if (!hash_equals($expectedSig, $sig)) {
            return null;
        }

        $decoded = self::base64UrlDecode($payload);
        if ($decoded === null || !str_contains($decoded, '|')) {
            return null;
        }

        [$cardCode, $studentNumber] = explode('|', $decoded, 2);
        if ($cardCode === '' || $studentNumber === '') {
            return null;
        }

        return [
            'card_code' => $cardCode,
            'student_number' => $studentNumber,
        ];
    }

    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): ?string
    {
        $padded = strtr($data, '-_', '+/');
        $rem = strlen($padded) % 4;
        if ($rem > 0) {
            $padded .= str_repeat('=', 4 - $rem);
        }
        $decoded = base64_decode($padded, true);
        return is_string($decoded) ? $decoded : null;
    }
}
