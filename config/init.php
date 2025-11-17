<?php

// ============================================
// FILE 2: config/init.php
// ============================================

/**
 * Initialization and configuration
 */

// Load environment variables
function loadEnv($file) {
    if (!file_exists($file)) {
        die("Error: .env file not found");
    }
    
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value, '"\''));
        }
    }
}

// Load environment
loadEnv(__DIR__ . '/../.env');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load CyberSource API
require_once __DIR__ . '/../includes/CyberSourceAPI.php';

// Create API configuration
$config = [
    'merchant_id' => getenv('CYBERSOURCE_MERCHANT_ID'),
    'api_key_id' => getenv('CYBERSOURCE_API_KEY_ID'),
    'secret_key' => getenv('CYBERSOURCE_SECRET_KEY'),
    'api_host' => getenv('CYBERSOURCE_ENV') === 'production' 
        ? 'https://api.cybersource.com' 
        : 'https://apitest.cybersource.com'
];

// Initialize API client
$cybersource = new CyberSourceAPI($config);
?>