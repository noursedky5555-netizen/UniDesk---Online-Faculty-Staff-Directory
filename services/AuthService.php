<?php
declare(strict_types=1);
require_once __DIR__ . '/../dao/UserDAO.php';
final class AuthService
{
    public function login(string $username, string $password): bool
    {
        try {
            $user=(new UserDAO())->findByUsername(trim($username));
            if (!$user || !password_verify($password, $user['password_hash'])) return false;
            session_regenerate_id(true); unset($user['password_hash']); $_SESSION['user']=$user; $_SESSION['last_activity']=time(); set_authenticated_user($user); return true;
        } catch (Throwable $exception) {
            error_log('Authentication database error: ' . $exception->getMessage());
            return false;
        }
    }
    public function logout(): void { $_SESSION=[]; setcookie('unidesk_auth','',['expires'=>time()-42000,'path'=>'/','httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']); if(ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']); } session_destroy(); }
}
