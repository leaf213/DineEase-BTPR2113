<?php

return [
    'home_url' => env('DINEEASE_HOME_URL', 'http://localhost/DineEase-BTPR2113/index.php'),
    'php_session_path' => env('PHP_SESSION_PATH', ini_get('session.save_path') ?: 'C:/laragon/tmp'),
    'php_session_cookie' => env('PHP_SESSION_COOKIE', 'PHPSESSID'),
];
