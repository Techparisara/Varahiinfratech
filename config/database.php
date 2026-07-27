<?php
class Database {
    private static $instance = null;
    private $host = 'localhost';
    private $db_name = 'u215960797_varahi';
    private $username = 'u215960797_varahi';
    private $password = 'Bharath8867';
    private $charset = 'utf8mb4';
    private $conn;

    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    public static function prepare($sql) {
        return self::getInstance()->getConnection()->prepare($sql);
    }

    public static function lastInsertId() {
        return self::getInstance()->getConnection()->lastInsertId();
    }
}
