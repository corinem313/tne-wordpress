<?php

class APNsTokenAuth {
    private $keyId;
    private $teamId;
    private $bundleId;
    private $keyPath;
    private $environment; // 'production' or 'sandbox'
    
    public function __construct($keyId, $teamId, $bundleId, $keyPath, $environment = 'production') {
        $this->keyId = $keyId;
        $this->teamId = $teamId;
        $this->bundleId = $bundleId;
        $this->keyPath = $keyPath;
        $this->environment = $environment === 'sandbox' ? 'sandbox' : 'production';
    }
    
    private function generateToken() {
        $header = [
            'alg' => 'ES256',
            'kid' => $this->keyId
        ];
        
        $payload = [
            'iss' => $this->teamId,
            'iat' => time()
        ];
        
        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        
        $signature = '';
        openssl_sign(
            $headerEncoded . '.' . $payloadEncoded,
            $signature,
            file_get_contents($this->keyPath),
            'SHA256'
        );
        
        $signatureEncoded = $this->base64UrlEncode($signature);
        
        return $headerEncoded . '.' . $payloadEncoded . '.' . $signatureEncoded;
    }
    
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    public function sendNotification($deviceToken, $title, $body, $data = []) {
        $token = $this->generateToken();
        
        $host = ($this->environment === 'sandbox')
            ? 'https://api.sandbox.push.apple.com'
            : 'https://api.push.apple.com';
        $url = $host . '/3/device/' . $deviceToken;
        
        $payload = [
            'aps' => [
                'alert' => [
                    'title' => $title,
                    'body' => $body
                ],
                'sound' => 'default',
                'badge' => 1
            ]
        ];

        // Add custom data outside of 'aps' if provided
        if (!empty($data) && is_array($data)) {
            foreach ($data as $key => $value) {
                // Prevent overwriting 'aps'
                if ($key !== 'aps') {
                    $payload[$key] = $value;
                }
            }
        }
        
        $headers = [
            'apns-topic: ' . $this->bundleId,
            'apns-push-type: alert',
            'apns-priority: 10',
            'authorization: bearer ' . $token,
            'Content-Type: application/json'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Force HTTP/2 as required by APNs
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_2_0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("APNs cURL Error: " . $error);
            return false;
        }
        
        if ($http_code !== 200) {
            error_log("APNs HTTP Error: " . $http_code . " - " . $response);
            return false;
        }
        
        return true;
    }
}