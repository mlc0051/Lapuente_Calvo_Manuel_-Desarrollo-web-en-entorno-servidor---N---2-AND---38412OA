<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        // 1) Intento por constantes (lo más habitual en DAW)
        $host = defined('DB_HOST') ? DB_HOST : null;
        $name = defined('DB_NAME') ? DB_NAME : null;
        $user = defined('DB_USER') ? DB_USER : null;
        $pass = defined('DB_PASS') ? DB_PASS : null;
        $charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';

        // 2) Si no hay constantes, intento por config/env.php (array)
        if (!$host || !$name || !$user) {
            $envFile = __DIR__ . '/../config/env.php';
            if (is_file($envFile)) {
                $cfg = require $envFile;

                // formatos posibles:
                // $cfg['db']['host']...
                // o $cfg['host']...
                if (is_array($cfg)) {
                    $db = $cfg['db'] ?? $cfg;

                    $host = $host ?: ($db['host'] ?? null);
                    $name = $name ?: ($db['name'] ?? ($db['database'] ?? null));
                    $user = $user ?: ($db['user'] ?? ($db['username'] ?? null));
                    $pass = $pass ?: ($db['pass'] ?? ($db['password'] ?? ''));
                    $charset = $charset ?: ($db['charset'] ?? 'utf8mb4');
                }
            }
        }

        if (!$host || !$name || !$user) {
            throw new RuntimeException('No se ha podido leer la configuración de BD (DB_* o app/config/env.php).');
        }

        $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";

        self::$pdo = new PDO(
            $dsn,
            (string) $user,
            (string) $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );

        return self::$pdo;
    }
}
