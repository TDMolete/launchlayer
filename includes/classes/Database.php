<?php
class Database {
    private static $instance = null;
    private $pdo;
    private $debug = false; // Enable to log all queries
    private $logFile = __DIR__ . '/../../logs/db_queries.log';

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->logError("Connection failed: " . $e->getMessage());
            die("Database connection failed. Please check logs.");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

    /**
     * Enable query logging for debugging
     */
    public static function enableDebug() {
        self::$instance->debug = true;
    }

    /**
     * Log query with parameters for debugging
     */
    public function logQuery($sql, $params = []) {
        if (!$this->debug) return;
        $log = date('Y-m-d H:i:s') . " - SQL: " . $sql . " | Params: " . json_encode($params) . PHP_EOL;
        error_log($log, 3, $this->logFile);
    }

    private function logError($message) {
        error_log(date('Y-m-d H:i:s') . " - ERROR: " . $message . PHP_EOL, 3, $this->logFile);
    }
}