<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

final class DatabaseConnection
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $databaseUrl = env_value('DATABASE_URL');
            if ($databaseUrl !== '') {
                $parts = parse_url($databaseUrl);
                $scheme = strtolower($parts['scheme'] ?? '');
                if (in_array($scheme, ['postgres', 'postgresql'], true)) {
                    $host = $parts['host'] ?? 'localhost';
                    $port = $parts['port'] ?? 5432;
                    $db = ltrim($parts['path'] ?? '', '/');
                    $user = urldecode($parts['user'] ?? '');
                    $password = urldecode($parts['pass'] ?? '');
                    // Neon pooled hosts require the endpoint identifier for PHP/libpq SNI.
                    $endpoint = explode('.', $host)[0];
                    $endpoint = preg_replace('/-pooler$/', '', $endpoint);
                    // Older libpq builds used by PHP runtimes can route Neon via the
                    // password prefix when they do not support SNI endpoint options.
                    $password = 'endpoint=' . $endpoint . ';' . $password;
                    $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode=require";
                    self::$instance = new PDO($dsn, $user, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]);
                    return self::$instance;
                }
            }
            $host = env_value('DB_HOST', '127.0.0.1');
            $db = env_value('DB_NAME', 'online_faculty_staff_directory');
            $user = env_value('DB_USER', 'root');
            $password = env_value('DB_PASSWORD', '');
            $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
            self::$instance = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$instance;
    }
}
