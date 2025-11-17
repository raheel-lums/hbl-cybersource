<?php
require_once("includes/CyberSourceAPI.php");

// ============================================
// PART 2: CREDENTIAL VERIFICATION SCRIPT
// ============================================

function loadEnvFile($filePath)
{
    if (!file_exists($filePath)) {
        die("Error: .env file not found at: $filePath\n");
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) continue;
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

// ============================================
// PART 3: COMPREHENSIVE DEBUG TEST
// ============================================

echo '<pre>';

echo "=======================================================\n";
echo "  CYBERSOURCE UNIFIED CHECKOUT DEBUG SCRIPT\n";
echo "=======================================================\n\n";

// Load environment variables
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    loadEnvFile($envPath);
    echo "✓ Environment file loaded\n\n";
} else {
    echo "⚠ Warning: .env file not found at: $envPath\n";
    echo "Please create .env file with your credentials\n\n";
}

// Step 1: Verify credentials
echo "STEP 1: Verifying Credentials\n";
echo "----------------------------------------\n";

$merchantId = getenv('CYBERSOURCE_MERCHANT_ID');
$keyId = getenv('CYBERSOURCE_API_KEY_ID');
$secretKey = getenv('CYBERSOURCE_SECRET_KEY');
$environment = getenv('CYBERSOURCE_ENV') ?: 'test';
$appUrl = getenv('APP_URL') ?: 'https://localhost:3000';

echo "Merchant ID: " . ($merchantId ?: '❌ MISSING') . "\n";
echo "API Key ID: " . ($keyId ?: '❌ MISSING') . "\n";
echo "Secret Key: " . ($secretKey ? '✓ Present (length: ' . strlen($secretKey) . ')' : '❌ MISSING') . "\n";
echo "Environment: $environment\n";
echo "App URL: $appUrl\n\n";

if (!$merchantId || !$keyId || !$secretKey) {
    die("❌ ERROR: Missing required credentials in .env file\n\n" .
        "Please add the following to your .env file:\n" .
        "CYBERSOURCE_MERCHANT_ID=your_merchant_id\n" .
        "CYBERSOURCE_API_KEY_ID=your_key_id\n" .
        "CYBERSOURCE_SECRET_KEY=your_secret_key\n" .
        "CYBERSOURCE_ENV=test\n" .
        "APP_URL=https://localhost:3000\n");
}

// Step 2: Verify secret key format
echo "STEP 2: Verifying Secret Key Format\n";
echo "----------------------------------------\n";

$decodedSecret = base64_decode($secretKey, true);
if ($decodedSecret === false) {
    echo "❌ ERROR: Secret key is not valid base64\n";
    echo "Your secret key should be base64 encoded string from CyberSource EBC Portal\n\n";
    die();
} else {
    echo "✓ Secret key is valid base64 encoded\n";
    echo "Decoded length: " . strlen($decodedSecret) . " bytes\n\n";
}

// Step 3: Test API Configuration
echo "STEP 3: Testing API Configuration\n";
echo "----------------------------------------\n";

$config = [
    'merchant_id' => $merchantId,
    'api_key_id' => $keyId,
    'secret_key' => $secretKey,
    'environment' => $environment,
    'api_host' => $environment === 'production' 
        ? 'https://api.cybersource.com' 
        : 'https://apitest.cybersource.com'
];

echo "API Host: " . $config['api_host'] . "\n";
echo "Testing connection...\n\n";

// Step 4: Test Capture Context Generation
echo "STEP 4: Testing Capture Context Generation\n";
echo "========================================\n\n";

try {
    $cybersource = new CyberSourceAPI($config, true); // Enable debug mode
    
    echo "Attempting to generate capture context...\n\n";
    
    $result = $cybersource->generateCaptureContext(100.00, 'USD');
    
    echo "\n✅ SUCCESS! Capture context generated\n\n";
    echo "Response Keys: " . implode(', ', array_keys($result)) . "\n\n";
    
    if (isset($result['keyId'])) {
        $jwt = $result['keyId'];
        echo "JWT Token (first 50 chars): " . substr($jwt, 0, 50) . "...\n\n";
        
        // Decode JWT to see contents
        $jwtParts = explode('.', $jwt);
        if (count($jwtParts) === 3) {
            $header = json_decode(base64_decode($jwtParts[0]), true);
            $payload = json_decode(base64_decode($jwtParts[1]), true);
            
            echo "JWT Header:\n";
            echo json_encode($header, JSON_PRETTY_PRINT) . "\n\n";
            
            echo "JWT Payload (first 500 chars):\n";
            echo substr(json_encode($payload, JSON_PRETTY_PRINT), 0, 500) . "...\n\n";
        }
        
        echo "✅ ALL TESTS PASSED!\n";
        echo "You can now use this in your checkout page.\n\n";
        
    } else {
        echo "⚠ Warning: 'keyId' not found in response\n";
        echo "Full response:\n";
        echo json_encode($result, JSON_PRETTY_PRINT) . "\n\n";
    }
    
} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n\n";
    
    // Common error solutions
    echo "TROUBLESHOOTING TIPS:\n";
    echo "----------------------------------------\n";
    echo "1. Verify credentials in CyberSource EBC Portal:\n";
    echo "   - Log in to: https://ebc2test.cybersource.com\n";
    echo "   - Go to: Payment Configuration > Key Management\n";
    echo "   - Ensure the API Key is active and has correct permissions\n\n";
    
    echo "2. Check Merchant ID format:\n";
    echo "   - Should NOT have any spaces or special characters\n";
    echo "   - Example format: merchantname_123456789\n\n";
    
    echo "3. Verify Secret Key:\n";
    echo "   - Copy the ENTIRE secret key from EBC Portal\n";
    echo "   - It should be a long base64 string\n";
    echo "   - Do NOT include any line breaks or spaces\n\n";
    
    echo "4. Enable Microform/Unified Checkout:\n";
    echo "   - In EBC Portal: Payment Configuration > Unified Checkout\n";
    echo "   - Ensure it's enabled for your merchant account\n\n";
    
    echo "5. Target Origin:\n";
    echo "   - Make sure APP_URL matches your actual domain\n";
    echo "   - Must use HTTPS (http:// will not work)\n";
    echo "   - Include port if using non-standard port\n\n";
}

echo "=======================================================\n";
echo "  DEBUG SCRIPT COMPLETE\n";
echo "=======================================================\n\n";

// ============================================
// PART 4: QUICK SETUP GUIDE
// ============================================

echo "\n\nQUICK SETUP CHECKLIST:\n";
echo "----------------------------------------\n";
echo "□ 1. Create .env file with credentials\n";
echo "□ 2. Get credentials from: https://ebc2test.cybersource.com\n";
echo "□ 3. Navigate to: Payment Configuration > Key Management\n";
echo "□ 4. Create/Copy REST API credentials\n";
echo "□ 5. Enable Unified Checkout in merchant settings\n";
echo "□ 6. Set APP_URL to your domain (must be HTTPS)\n";
echo "□ 7. Run this debug script: php debug-cybersource.php\n";
echo "□ 8. Once successful, use the CyberSourceAPI class in your app\n\n";

echo "SAMPLE .env FILE:\n";
echo "----------------------------------------\n";
echo "CYBERSOURCE_MERCHANT_ID=yourmerchantsandbox_123456\n";
echo "CYBERSOURCE_API_KEY_ID=12345678-1234-1234-1234-123456789012\n";
echo "CYBERSOURCE_SECRET_KEY=YourBase64EncodedSecretKeyHere==\n";
echo "CYBERSOURCE_ENV=test\n";
echo "APP_URL=https://localhost:3000\n";
echo "----------------------------------------\n\n";