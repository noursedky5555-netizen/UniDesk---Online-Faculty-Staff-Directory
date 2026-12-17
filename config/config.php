<?php
declare(strict_types=1);

const APP_NAME = 'UniDesk';
const APP_TAGLINE = 'Online Faculty Staff Directory';
const SESSION_TIMEOUT = 1800;

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Africa/Cairo');

function env_value(string $key, string $default = ''): string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
