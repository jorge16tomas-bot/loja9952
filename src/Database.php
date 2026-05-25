<?php
namespace App;

use PDO;
use PDOException;
use RuntimeException;

class Database {
    private static ?PDO $connection = null;

    public static function getConnection(): PDO {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = self::loadConfig();
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $config['DB_HOST'],
            $config['DB_PORT'],
            $config['DB_NAME']
        );

        try {
            self::$connection = new PDO($dsn, $config['DB_USER'], $config['DB_PASS'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('Erro ao ligar à base de dados.', 0, $e);
        }

        return self::$connection;
    }

    private static function loadConfig(): array {
        $defaults = [
            'DB_HOST' => '127.0.0.1',
            'DB_PORT' => '3306',
            'DB_NAME' => '',
            'DB_USER' => 'root',
            'DB_PASS' => '',
        ];

        $envPath = dirname(__DIR__) . '/.env';
        $env = is_file($envPath) ? parse_ini_file($envPath, false, INI_SCANNER_RAW) : [];

        if ($env === false) {
            $env = [];
        }

        $config = array_merge($defaults, $env);

        if ($config['DB_NAME'] === '') {
            throw new RuntimeException('DB_NAME não está definido no ficheiro .env.');
        }

        return $config;
    }
}
