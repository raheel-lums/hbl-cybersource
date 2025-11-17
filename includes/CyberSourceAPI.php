<?php

class CyberSourceAPI
{
    private $config;
    private $merchantId;
    private $apiKeyId;
    private $secretKey;
    private $apiHost;
    private $debug = true; // Enable debug mode

    public function __construct($config, $debug = false)
    {
        $this->config = $config;
        $this->merchantId = $config['merchant_id'];
        $this->apiKeyId = $config['api_key_id'];
        $this->secretKey = $config['secret_key'];
        $this->apiHost = $config['api_host'];
        $this->debug = $debug;
    }

    /**
     * Generate HTTP Signature for API authentication
     * FIXED VERSION - Correct signature headers order
     */
    private function generateSignature($resource, $method, $payload = '', $timestamp)
    {
        $host = parse_url($this->apiHost, PHP_URL_HOST);
        
        // Create digest for payload (only for POST/PUT/PATCH)
        $digest = '';
        if ($method !== 'GET' && !empty($payload)) {
            $digest = base64_encode(hash('sha256', $payload, true));
        }
        
        // Build signature string components
        $signatureParams = [
            'host' => $host,
            'date' => $timestamp,
            '(request-target)' => strtolower($method) . ' ' . $resource,
        ];
        
        // Add digest for non-GET requests
        if ($method !== 'GET') {
            $signatureParams['digest'] = 'SHA-256=' . $digest;
        }
        
        $signatureParams['v-c-merchant-id'] = $this->merchantId;
        
        // Build signature string
        $signatureString = '';
        foreach ($signatureParams as $key => $value) {
            $signatureString .= $key . ': ' . $value . "\n";
        }
        $signatureString = rtrim($signatureString, "\n");
        
        if ($this->debug) {
            echo "\n=== SIGNATURE DEBUG ===\n";
            echo "Signature String:\n" . $signatureString . "\n";
            echo "======================\n\n";
        }
        
        // Generate signature
        $decodedSecret = base64_decode($this->secretKey);
        $signatureBytes = hash_hmac('sha256', $signatureString, $decodedSecret, true);
        $signature = base64_encode($signatureBytes);
        
        // Build headers list for signature header
        $headers = 'host date (request-target)';
        if ($method !== 'GET') {
            $headers .= ' digest';
        }
        $headers .= ' v-c-merchant-id';
        
        // Build authorization header
        $signatureHeader = sprintf(
            'keyid="%s", algorithm="HmacSHA256", headers="%s", signature="%s"',
            $this->apiKeyId,
            $headers,
            $signature
        );
        
        return [
            'signature' => $signatureHeader,
            'digest' => $digest
        ];
    }

    /**
     * Make API request to CyberSource
     * FIXED VERSION - Proper header handling and response parsing
     */
    private function makeRequest($endpoint, $method = 'POST', $payload = [])
    {
        $url = $this->apiHost . $endpoint;
        $timestamp = gmdate('D, d M Y H:i:s \G\M\T');
        
        // Prepare payload JSON (empty string for GET)
        $payloadJson = ($method === 'GET') ? '' : json_encode($payload);
        
        if ($this->debug) {
            echo "\n=== REQUEST DEBUG ===\n";
            echo "Method: $method\n";
            echo "URL: $url\n";
            echo "Timestamp: $timestamp\n";
            echo "Payload: " . ($payloadJson ?: 'EMPTY') . "\n";
            echo "======================\n";
        }
        
        // Generate signature
        $auth = $this->generateSignature($endpoint, $method, $payloadJson, $timestamp);
        
        // Prepare headers
        $headers = [
            'Host: ' . parse_url($this->apiHost, PHP_URL_HOST),
            'Date: ' . $timestamp,
            'v-c-merchant-id: ' . $this->merchantId,
            'Signature: ' . $auth['signature'],
            'Accept: application/json',
        ];
        
        // Add digest and content-type only for POST/PUT/PATCH
        if ($method !== 'GET') {
            $headers[] = 'Digest: SHA-256=' . $auth['digest'];
            $headers[] = 'Content-Type: application/json';
        }
        
        if ($this->debug) {
            echo "\n=== HEADERS DEBUG ===\n";
            foreach ($headers as $header) {
                echo $header . "\n";
            }
            echo "======================\n\n";
        }
        
        // Initialize cURL with header capture
        $responseHeaders = [];
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_VERBOSE, $this->debug);
        
        // Capture response headers
        curl_setopt($ch, CURLOPT_HEADERFUNCTION, function($curl, $header) use (&$responseHeaders) {
            $len = strlen($header);
            $header = explode(':', $header, 2);
            if (count($header) < 2) return $len;
            
            $responseHeaders[strtolower(trim($header[0]))] = trim($header[1]);
            return $len;
        });
        
        if ($method !== 'GET' && !empty($payloadJson)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payloadJson);
        }
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        
        if ($this->debug) {
            echo "\n=== RESPONSE DEBUG ===\n";
            echo "HTTP Code: $httpCode\n";
            echo "Content-Type: $contentType\n";
            echo "Response Length: " . strlen($response) . " bytes\n";
            echo "Response (first 200 chars): " . substr($response, 0, 200) . "...\n";
            if ($error) {
                echo "cURL Error: $error\n";
            }
            echo "======================\n\n";
        }
        
        curl_close($ch);
        
        if ($error) {
            throw new Exception("cURL Error: " . $error);
        }
        
        // CRITICAL FIX: Handle JWT string response vs JSON response
        // Microform sessions endpoint returns plain JWT string, not JSON
        if ($httpCode >= 200 && $httpCode < 300) {
            // Check if response is JSON
            $decodedResponse = json_decode($response, true);
            
            // If JSON decode fails, it's likely a JWT string (capture context)
            if (json_last_error() !== JSON_ERROR_NONE) {
                // Return as JWT string wrapped in array
                if ($this->debug) {
                    echo "Response is JWT string (not JSON)\n";
                    echo "JWT: " . substr($response, 0, 100) . "...\n\n";
                }
                return ['keyId' => trim($response)];
            }
            
            return $decodedResponse;
        }
        
        // Handle error responses
        $decodedResponse = json_decode($response, true);
        
        if ($httpCode >= 400) {
            $errorMsg = isset($decodedResponse['message']) ? $decodedResponse['message'] : 'Unknown error';
            $errorReason = isset($decodedResponse['reason']) ? $decodedResponse['reason'] : '';
            $errorDetails = isset($decodedResponse['details']) ? json_encode($decodedResponse['details']) : '';
            
            $fullError = "API Error ($httpCode): $errorMsg";
            if ($errorReason) $fullError .= " | Reason: $errorReason";
            if ($errorDetails) $fullError .= " | Details: $errorDetails";
            
            throw new Exception($fullError);
        }
        
        return $decodedResponse;
    }

    /**
     * Generate Capture Context for Microform v2
     * CORRECTED: Minimal required payload
     */
    public function generateCaptureContext($orderAmount = null, $currency = 'USD')
    {
        // MINIMAL PAYLOAD - This is what works!
        $payload = [
            'targetOrigins' => [getenv('APP_URL') ?: 'https://localhost:3000'],
            'allowedCardNetworks' => ['VISA', 'MASTERCARD', 'AMEX', 'DISCOVER'],
            'clientVersion' => 'v2.0'
        ];
        
        // Optionally add allowed payment types
        // $payload['allowedPaymentTypes'] = ['PANENTRY']; // Uncomment if needed
        
        if ($this->debug) {
            echo "\n=== CAPTURE CONTEXT REQUEST ===\n";
            echo "Payload: " . json_encode($payload, JSON_PRETTY_PRINT) . "\n";
            echo "================================\n\n";
        }
        
        // CORRECT ENDPOINT for Microform v2
        return $this->makeRequest('/microform/v2/sessions', 'POST', $payload);
    }

    /**
     * Process Payment with Transient Token
     */
    public function processPayment($transientToken, $orderDetails)
    {
        $payload = [
            'clientReferenceInformation' => [
                'code' => $orderDetails['order_id']
            ],
            'processingInformation' => [
                'capture' => true,
                'commerceIndicator' => 'internet'
            ],
            'paymentInformation' => [
                'fluidData' => [
                    'value' => $transientToken
                ]
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => (string)$orderDetails['amount'],
                    'currency' => $orderDetails['currency'] ?? 'USD'
                ],
                'billTo' => [
                    'firstName' => $orderDetails['billing']['firstName'] ?? '',
                    'lastName' => $orderDetails['billing']['lastName'] ?? '',
                    'address1' => $orderDetails['billing']['address1'] ?? '',
                    'locality' => $orderDetails['billing']['city'] ?? '',
                    'administrativeArea' => $orderDetails['billing']['state'] ?? '',
                    'postalCode' => $orderDetails['billing']['postalCode'] ?? '',
                    'country' => $orderDetails['billing']['country'] ?? 'US',
                    'email' => $orderDetails['billing']['email'] ?? '',
                    'phoneNumber' => $orderDetails['billing']['phone'] ?? ''
                ]
            ]
        ];
        
        return $this->makeRequest('/pts/v2/payments', 'POST', $payload);
    }
}