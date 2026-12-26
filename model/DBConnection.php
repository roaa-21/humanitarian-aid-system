<?php
/** Singleton: one shared connection to the MySQL database. */
class DBConnection
{
    private static ?DBConnection $instance = null;
    private PDO $connection;

    // Private constructor: no other class can use "new DBConnection()".
    private function __construct()
    {
        $this->connection = new PDO(
            'mysql:host=localhost;dbname=aid_system;charset=utf8mb4',
            'root',   // default XAMPP user
            '',       // default XAMPP password (empty)
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public static function getInstance(): DBConnection
    {
        if (self::$instance === null) {
            self::$instance = new DBConnection();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /** Releases the connection; the next getInstance() opens a new one. */
    public function close(): void
    {
        self::$instance = null;
    }
}
