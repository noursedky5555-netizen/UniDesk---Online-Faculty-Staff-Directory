<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid security token. Please refresh and try again.');
    }
}

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_logged_in(): bool { return current_user() !== null; }

function require_login(): void
{
    if (!is_logged_in()) { header('Location: /?page=login'); exit; }
    if (time() - ($_SESSION['last_activity'] ?? time()) > SESSION_TIMEOUT) {
        session_destroy(); header('Location: /?page=login&timeout=1'); exit;
    }
    $_SESSION['last_activity'] = time();
}

function require_role(string ...$roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) { http_response_code(403); exit('Access denied.'); }
}
