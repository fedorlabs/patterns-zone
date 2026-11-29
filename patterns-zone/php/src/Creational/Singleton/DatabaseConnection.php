<?php

declare(strict_types=1);

namespace PatternsZone\Creational\Singleton;

/**
 * Singleton Pattern - Database Connection.
 *
 * Обеспечивает единственный экземпляр подключения к базе данных
 * в рамках всего приложения для экономии ресурсов.
 */
class DatabaseConnection
{
    private static ?DatabaseConnection $instance = null;

    private string $host;

    private string $database;

    private string $username;

    private string $password;

    private ?\PDO $connection = null;

    private function __construct(string $host, string $database, string $username, string $password)
    {
        $this->host = $host;
        $this->database = $database;
        $this->username = $username;
        $this->password = $password;
    }

    // Предотвращаем клонирование
    private function __clone()
    {
    }

    // Предотвращаем десериализацию
    public function __wakeup()
    {
        throw new \Exception('Cannot unserialize singleton');
    }

    public static function getInstance(string $host = 'localhost', string $database = 'ecommerce', string $username = 'root', string $password = ''): self
    {
        if (self::$instance === null) {
            self::$instance = new self($host, $database, $username, $password);
        }

        return self::$instance;
    }

    public function getConnection(): \PDO
    {
        if ($this->connection === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";
                $this->connection = new \PDO($dsn, $this->username, $this->password, [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]);
            } catch (\PDOException $e) {
                throw new \Exception('Database connection failed: ' . $e->getMessage());
            }
        }

        return $this->connection;
    }
}
