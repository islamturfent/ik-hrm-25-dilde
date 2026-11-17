<?php
/**
 * Database — PDO Singleton
 * Access via: Database::getInstance()
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
class Database
{
    private static ?PDO $connection = null;

    public static function getInstance(): PDO
    {
        if (self::$connection === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ];

            try {
                self::$connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Show a friendly error page in production
                if (APP_ENV === 'production') {
                    http_response_code(500);
                    die('<h1>Service temporarily unavailable.</h1>');
                }
                throw new RuntimeException('Database connection failed: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }

    /** Run a raw SQL string (for migrations / seeds) */
    /** Alias for getInstance() */
    public static function connect(): PDO
    {
        return self::getInstance();
    }

    public static function raw(string $sql): bool
    {
        return self::getInstance()->exec($sql) !== false;
    }

    /** Prevent cloning */
    private function __clone() {}
}
