<?php
// includes/classes/ApiClient.php

class ApiClient {
    private $baseUrl;
    private $apiKey;
    private $defaultHeaders = [];
    private $timeout = 30;
    private $verifySSL = true;
    private $logFile = __DIR__ . '/../../logs/api.log';

    /**
     * Constructor
     * @param string|null $baseUrl  Base URL for the API (if not set, use config)
     * @param string|null $apiKey   API key (if not set, use config constant)
     */
    public function __construct($baseUrl = null, $apiKey = null) {
        $this->baseUrl = $baseUrl ?: (defined('API_BASE_URL') ? API_BASE_URL : '');
        $this->apiKey = $apiKey ?: (defined('API_KEY') ? API_KEY : '');
        $this->initLog();
    }

    /**
     * Ensure log directory exists
     */
    private function initLog() {
        $logDir = dirname($this->logFile);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
    }

    /**
     * Log a message
     */
    private function log($message, $level = 'INFO') {
        $log = date('Y-m-d H:i:s') . " [$level] $message" . PHP_EOL;
        error_log($log, 3, $this->logFile);
    }

    /**
     * Set default headers (e.g., Authorization)
     * @param array $headers Associative array of header => value
     */
    public function setDefaultHeaders(array $headers) {
        $this->defaultHeaders = array_merge($this->defaultHeaders, $headers);
    }

    /**
     * Set request timeout (seconds)
     */
    public function setTimeout($seconds) {
        $this->timeout = (int)$seconds;
    }

    /**
     * Enable/disable SSL verification (disable only for testing)
     */
    public function setVerifySSL($verify) {
        $this->verifySSL = (bool)$verify;
    }

    /**
     * Build full URL with query parameters
     */
    private function buildUrl($endpoint, $params = []) {
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        return $url;
    }

    /**
     * Execute a request
     * @param string $method HTTP method (GET, POST, PUT, DELETE)
     * @param string $endpoint API endpoint
     * @param array $data Request data (will be JSON encoded if $json=true, else form-encoded)
     * @param array $query Query parameters to append to URL
     * @param bool $json Whether to send as JSON (default true)
     * @return array|false Decoded response or false on error
     */
    public function request($method, $endpoint, $data = [], $query = [], $json = true) {
        $url = $this->buildUrl($endpoint, $query);
        $ch = curl_init();

        // Set common options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $this->verifySSL);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $this->verifySSL ? 2 : 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

        // Headers
        $headers = $this->defaultHeaders;
        if ($json && !empty($data)) {
            $headers[] = 'Content-Type: application/json';
            $postData = json_encode($data);
        } else {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            $postData = http_build_query($data);
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Set method and body
        switch (strtoupper($method)) {
            case 'GET':
                curl_setopt($ch, CURLOPT_HTTPGET, true);
                break;
            case 'POST':
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                break;
            case 'PUT':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                break;
            case 'DELETE':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
                break;
            default:
                curl_close($ch);
                $this->log("Invalid HTTP method: $method", 'ERROR');
                return false;
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            $this->log("cURL error for $method $url: $error", 'ERROR');
            return false;
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Not JSON, return raw string
            $decoded = $response;
        }

        $this->log("$method $url -> HTTP $httpCode", 'INFO');
        if ($httpCode >= 400) {
            $this->log("Error response: " . substr($response, 0, 500), 'WARNING');
        }

        return [
            'status' => $httpCode,
            'data' => $decoded,
            'raw' => $response
        ];
    }

    /**
     * Convenience methods
     */
    public function get($endpoint, $query = [], $data = []) {
        return $this->request('GET', $endpoint, $data, $query);
    }

    public function post($endpoint, $data = [], $query = [], $json = true) {
        return $this->request('POST', $endpoint, $data, $query, $json);
    }

    public function put($endpoint, $data = [], $query = [], $json = true) {
        return $this->request('PUT', $endpoint, $data, $query, $json);
    }

    public function delete($endpoint, $query = [], $data = []) {
        return $this->request('DELETE', $endpoint, $data, $query);
    }

    /**
     * Send a request with API key in Authorization header
     */
    public function authRequest($method, $endpoint, $data = [], $query = [], $json = true) {
        $this->setDefaultHeaders(['Authorization: Bearer ' . $this->apiKey]);
        return $this->request($method, $endpoint, $data, $query, $json);
    }

    /**
     * Send a request using Basic Authentication
     */
    public function basicAuthRequest($method, $endpoint, $username, $password, $data = [], $query = [], $json = true) {
        $auth = base64_encode("$username:$password");
        $this->setDefaultHeaders(['Authorization: Basic ' . $auth]);
        return $this->request($method, $endpoint, $data, $query, $json);
    }
}