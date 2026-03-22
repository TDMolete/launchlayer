<?php
class ApiClient {
    /**
     * Send HTTP request to external API
     * @param string $url
     * @param string $method
     * @param array|null $data
     * @param array $headers
     * @return string|false
     */
    public function sendRequest($url, $method = 'GET', $data = null, $headers = []) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            }
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            }
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            error_log("API Client Error: $error");
            return false;
        }
        return $response;
    }

    /**
     * Send GET request
     */
    public function get($url, $headers = []) {
        return $this->sendRequest($url, 'GET', null, $headers);
    }

    /**
     * Send POST request
     */
    public function post($url, $data, $headers = []) {
        return $this->sendRequest($url, 'POST', $data, $headers);
    }

    /**
     * Send PUT request
     */
    public function put($url, $data, $headers = []) {
        return $this->sendRequest($url, 'PUT', $data, $headers);
    }

    /**
     * Send DELETE request
     */
    public function delete($url, $headers = []) {
        return $this->sendRequest($url, 'DELETE', null, $headers);
    }
}