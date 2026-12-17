<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function csrf_token(): string
{
    static $token = null;
    if ($token !== null) return $token;
    $token = $_COOKIE['unidesk_csrf'] ?? '';
    if ($token === '') {
        $token = bin2hex(random_bytes(32));
        setcookie('unidesk_csrf', $token, ['expires' => time() + SESSION_TIMEOUT, 'path' => '/', 'httponly' => false, 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
    }
    return $token;
}

function verify_csrf(): void
{
    if (!hash_equals($_COOKIE['unidesk_csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid security token. Please refresh and try again.');
    }
}

function auth_cookie_value(array $user): string
{
    $payload = base64_encode(json_encode(['user' => $user, 'exp' => time() + SESSION_TIMEOUT], JSON_THROW_ON_ERROR));
    $signature = hash_hmac('sha256', $payload, env_value('APP_KEY', 'local-development-key-change-me'));
    return $payload . '.' . $signature;
}

function set_authenticated_user(array $user): void
{
    setcookie('unidesk_auth', auth_cookie_value($user), ['expires' => time() + SESSION_TIMEOUT, 'path' => '/', 'httponly' => true, 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
}

function current_user(): ?array
{
    // Use the in-memory session during the current request immediately after
    // login; the signed cookie becomes available on the following request.
    if (isset($_SESSION['user']) && is_array($_SESSION['user'])) return $_SESSION['user'];
    $parts = explode('.', $_COOKIE['unidesk_auth'] ?? '', 2);
    if (count($parts) !== 2) return null;
    [$payload, $signature] = $parts;
    $expected = hash_hmac('sha256', $payload, env_value('APP_KEY', 'local-development-key-change-me'));
    if (!hash_equals($expected, $signature)) return null;
    $decoded = json_decode(base64_decode($payload), true);
    if (!is_array($decoded) || ($decoded['exp'] ?? 0) < time()) return null;
    return $decoded['user'] ?? null;
}

function is_logged_in(): bool { return current_user() !== null; }

function require_login(): void
{
    if (!is_logged_in()) { header('Location: /?page=login'); exit; }
    if (time() - ($_SESSION['last_activity'] ?? time()) > SESSION_TIMEOUT) {
        session_destroy(); header('Location: /?page=login&timeout=1'); exit;
    }
    // Authentication state is carried by the signed cookie in serverless deployments.
}

function require_role(string ...$roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) { http_response_code(403); exit('Access denied.'); }
}
