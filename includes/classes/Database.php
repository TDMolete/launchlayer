<?php
// includes/classes/Database.php

class Database {
    private static $instance = null;
    private $pdo;
    private $logFile = __DIR__ . '/../../logs/db.log';

    private function __construct() {
        $this->ensureLogDirectory();
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            $this->log("Database connected successfully.");
        } catch (PDOException $e) {
            $this->log("Connection failed: " . $e->getMessage(), 'ERROR');
            die("Database connection failed. Check logs.");
        }
    }

    /**
     * Ensure the logs directory exists.
     */
    private function ensureLogDirectory() {
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    /**
     * Log a message to the database log file.
     */
    private function log($message, $level = 'INFO') {
        $log = date('Y-m-d H:i:s') . " [$level] $message" . PHP_EOL;
        error_log($log, 3, $this->logFile);
    }

    /**
     * Get the single instance of the PDO connection.
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

    /**
     * Execute a prepared statement with parameters and return the statement.
     * @param string $sql
     * @param array $params
     * @return PDOStatement|false
     */
    public static function execute($sql, $params = []) {
        try {
            $pdo = self::getInstance();
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $db = new Database(); // only to access log method (hack)
            $db->log("Query failed: $sql | Params: " . json_encode($params) . " | Error: " . $e->getMessage(), 'ERROR');
            return false;
        }
    }

    /**
     * Run a simple query (no parameters) and return the statement.
     * @param string $sql
     * @return PDOStatement|false
     */
    public static function query($sql) {
        return self::execute($sql);
    }

    /**
     * Fetch a single row from a query with parameters.
     * @param string $sql
     * @param array $params
     * @return array|false
     */
    public static function fetchOne($sql, $params = []) {
        $stmt = self::execute($sql, $params);
        return $stmt ? $stmt->fetch() : false;
    }

    /**
     * Fetch all rows from a query with parameters.
     * @param string $sql
     * @param array $params
     * @return array|false
     */
    public static function fetchAll($sql, $params = []) {
        $stmt = self::execute($sql, $params);
        return $stmt ? $stmt->fetchAll() : false;
    }

    /**
     * Get the last inserted ID.
     * @return string
     */
    public static function lastInsertId() {
        return self::getInstance()->lastInsertId();
    }
}