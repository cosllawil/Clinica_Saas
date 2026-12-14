<?php

declare(strict_types=1);

final class Database
{
    private static ?PDO $instance = null;

    public static function settings(): array
    {
        $read = static function (string $key, string $default): string {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
            return $value === false || $value === null ? $default : (string)$value;
        };
        return [
            'host' => $read('DB_HOST', '127.0.0.1'),
            'port' => $read('DB_PORT', '3306'),
            'database' => $read('DB_DATABASE', 'clinisaas'),
            'username' => $read('DB_USERNAME', 'root'),
            'password' => $read('DB_PASSWORD', ''),
        ];
    }

    public static function connect(array $config): PDO
    {
        return new PDO('mysql:host='.$config['host'].';port='.$config['port'].';dbname='.$config['database'].';charset=utf8mb4', $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]);
    }

    public static function connection(): PDO
    {
        return self::$instance ??= self::connect(self::settings());
    }
}
