<?php

$defaultSessionPath = trim((string) (ini_get('session.save_path') ?: ''));
if (str_contains($defaultSessionPath, ';')) {
    $parts = explode(';', $defaultSessionPath);
    $defaultSessionPath = trim((string) end($parts));
}
if ($defaultSessionPath === '') {
    $defaultSessionPath = is_dir('C:/laragon/tmp') ? 'C:/laragon/tmp' : sys_get_temp_dir();
}

return [
    'home_url' => env('DINEEASE_HOME_URL', 'http://localhost/DineEase-BTPR2113/index.php'),
    'php_session_path' => env('PHP_SESSION_PATH', $defaultSessionPath),
    'php_session_cookie' => env('PHP_SESSION_COOKIE', 'PHPSESSID'),
];
