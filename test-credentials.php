<?php
// test-credentials.php
require_once 'config/cybersource.php';
require_once 'includes/CyberSourceAPI.php';

$config = require 'config/cybersource.php';
$cybersource = new CyberSourceAPI($config);

try {
    echo "Testing capture context generation...\n";
    $result = $cybersource->generateCaptureContext(10.00, 'USD');
    echo "✓ Success! Capture context generated\n";
    echo "Response: " . json_encode($result, JSON_PRETTY_PRINT) . "\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}