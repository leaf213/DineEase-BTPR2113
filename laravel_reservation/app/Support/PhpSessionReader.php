<?php

namespace App\Support;

use Illuminate\Http\Request;

class PhpSessionReader
{
    /**
     * Read native PHP authentication state from the shared PHPSESSID cookie.
     *
     * Never trusts query-string flags (e.g. ?logged_in=1 or ?from=admin) and
     * never starts a native PHP session or instantiates arbitrary classes.
     */
    public static function read(Request $request): array
    {
        $guest = [
            'is_logged_in' => false,
            'user_id' => null,
            'full_name' => '',
            'role' => '',
            'is_admin' => false,
            'is_customer' => false,
            'cart_count' => 0,
        ];

        $cookieName = (string) config('dineease.php_session_cookie', 'PHPSESSID');
        $sessionId = (string) ($request->cookie($cookieName) ?? $_COOKIE[$cookieName] ?? '');

        if ($sessionId === '' || !preg_match('/^[a-zA-Z0-9,-]{16,128}$/', $sessionId)) {
            return $guest;
        }

        $savePath = (string) config('dineease.php_session_path', '');
        if (str_contains($savePath, ';')) {
            $parts = explode(';', $savePath);
            $savePath = (string) end($parts);
        }
        $savePath = trim($savePath);
        if ($savePath === '') {
            $savePath = trim((string) (ini_get('session.save_path') ?: ''));
            if (str_contains($savePath, ';')) {
                $parts = explode(';', $savePath);
                $savePath = trim((string) end($parts));
            }
            if ($savePath === '') {
                $savePath = is_dir('C:/laragon/tmp') ? 'C:/laragon/tmp' : sys_get_temp_dir();
            }
        }

        $baseDir = realpath($savePath);
        if ($baseDir === false) {
            return $guest;
        }

        $sessionFile = realpath($baseDir . DIRECTORY_SEPARATOR . 'sess_' . $sessionId);
        if ($sessionFile === false || dirname($sessionFile) !== $baseDir || !is_file($sessionFile)) {
            return $guest;
        }

        $raw = @file_get_contents($sessionFile);
        if ($raw === false || $raw === '') {
            return $guest;
        }

        $data = self::parsePhpSession($raw);
        $userId = isset($data['user_id']) ? (int) $data['user_id'] : 0;
        if ($userId <= 0) {
            return $guest;
        }

        $role = strtolower(trim((string) ($data['role'] ?? '')));
        $fullName = trim((string) ($data['full_name'] ?? ''));
        if ($fullName === '') {
            $fullName = $role === 'admin' ? 'Admin' : 'Customer';
        }

        $cartCount = 0;
        if (isset($data['cart']) && is_array($data['cart'])) {
            foreach ($data['cart'] as $qty) {
                $qtyInt = (int) $qty;
                if ($qtyInt > 0) {
                    $cartCount += $qtyInt;
                }
            }
        }

        return [
            'is_logged_in' => true,
            'user_id' => $userId,
            'full_name' => $fullName,
            'role' => $role,
            'is_admin' => $role === 'admin',
            'is_customer' => $role !== 'admin',
            'cart_count' => $cartCount,
        ];
    }

    /**
     * Parse PHP's default "php" session serialization format (key|serialized_value).
     */
    private static function parsePhpSession(string $raw): array
    {
        $data = [];
        $offset = 0;
        $length = strlen($raw);

        while ($offset < $length) {
            $pipePos = strpos($raw, '|', $offset);
            if ($pipePos === false) {
                break;
            }

            $key = substr($raw, $offset, $pipePos - $offset);
            $offset = $pipePos + 1;
            $remaining = substr($raw, $offset);

            $value = @unserialize($remaining, ['allowed_classes' => false]);
            if ($value === false && !str_starts_with($remaining, 'b:0;')) {
                break;
            }

            $consumed = strlen(serialize($value));
            if ($consumed <= 0) {
                break;
            }

            $data[$key] = $value;
            $offset += $consumed;
        }

        return $data;
    }
}
