<?php
// ============================================
// FILE 3: public/checkout.php
// ============================================

require_once __DIR__ . '/../config/init.php';

// Sample order data (replace with your cart data)
$orderAmount = 99.99;
$currency = 'USD';
$orderId = 'ORDER-' . time();

// Store order in session
$_SESSION['order_id'] = $orderId;
$_SESSION['order_amount'] = $orderAmount;
$_SESSION['order_currency'] = $currency;

// Store sample billing info (replace with actual customer data)
$_SESSION['billing'] = [
    'firstName' => 'John',
    'lastName' => 'Doe',
    'address1' => '123 Main St',
    'city' => 'San Francisco',
    'state' => 'CA',
    'postalCode' => '94107',
    'country' => 'US',
    'email' => 'john.doe@example.com',
    'phone' => '4155551234'
];

try {
    // Generate capture context
    $captureContext = $cybersource->generateCaptureContext();
    $jwt = $captureContext['keyId'];
} catch (Exception $e) {
    die('Error generating capture context: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .checkout-container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 28px; margin-bottom: 8px; }
        .header p { opacity: 0.9; font-size: 16px; }
        .content { padding: 40px; }
        
        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        .order-summary h2 { 
            font-size: 18px; 
            margin-bottom: 15px; 
            color: #333; 
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .order-item:last-child { 
            border-bottom: none; 
            font-weight: bold; 
            font-size: 20px;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
        }
        
        .payment-form h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .form-row {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
            font-size: 14px;
        }
        
        /* Microform field containers */
        .field-container {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 16px;
            background: white;
            transition: all 0.3s ease;
            min-height: 46px;
        }
        
        .field-container:focus-within {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .field-container.error {
            border-color: #dc3545;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .pay-button {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 20px;
        }
        
        .pay-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .pay-button:active {
            transform: translateY(0);
        }
        
        .pay-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        
        .message.error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
            display: block;
        }
        
        .message.success {
            background: #efe;
            color: #060;
            border: 1px solid #cfc;
            display: block;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 13px;
            color: #666;
        }
        
        .security-badge svg {
            width: 20px;
            height: 20px;
            fill: #4CAF50;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="header">
            <h1>🔒 Secure Checkout</h1>
            <p>Complete your purchase securely</p>
        </div>
        
        <div class="content">
            <div class="order-summary">
                <h2>Order Summary</h2>
                <div class="order-item">
                    <span>Order ID:</span>
                    <span><?php echo htmlspecialchars($orderId); ?></span>
                </div>
                <div class="order-item">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($orderAmount - 5, 2); ?></span>
                </div>
                <div class="order-item">
                    <span>Shipping:</span>
                    <span>$5.00</span>
                </div>
                <div class="order-item">
                    <span>Total:</span>
                    <span>$<?php echo number_format($orderAmount, 2); ?></span>
                </div>
            </div>

            <div id="message" class="message"></div>

            <div class="payment-form">
                <h3>Payment Information</h3>
                
                <div class="form-row">
                    <label for="card-number">Card Number</label>
                    <div id="card-number" class="field-container"></div>
                </div>
                
                <div class="form-grid">
                    <div class="form-row">
                        <label for="expiry">Expiration Date</label>
                        <div id="expiry" class="field-container"></div>
                    </div>
                    
                    <div class="form-row">
                        <label for="cvv">CVV</label>
                        <div id="cvv" class="field-container"></div>
                    </div>
                </div>

                <button id="pay-button" class="pay-button">
                    Pay $<?php echo number_format($orderAmount, 2); ?>
                </button>
                
                <div class="security-badge">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                    </svg>
                    Your payment is secured with 256-bit SSL encryption
                </div>
            </div>
        </div>
    </div>

    <!-- Load Microform Library -->
    <script src="https://flex.cybersource.com/cybersource/assets/microform/0.11/flex-microform.min.js"></script>
    
    <script>
        // Capture context JWT from PHP
        const captureContext = <?php echo json_encode($jwt); ?>;
        
        // Initialize Microform
        let microform = null;
        
        function initializeMicroform() {
            try {
                const flex = new Flex(captureContext);
                microform = flex.microform();
                
                // Card number field
                const cardNumber = microform.createField('number', {
                    placeholder: '•••• •••• •••• ••••'
                });
                cardNumber.load('#card-number');
                
                // Expiration date field
                /*const expiry = microform.createField('expirationDate', {
                    placeholder: 'MM / YY'
                });
                expiry.load('#expiry');*/
                
                // CVV field
                const cvv = microform.createField('securityCode', {
                    placeholder: '•••'
                });
                cvv.load('#cvv');
                
                console.log('✓ Microform initialized successfully');
                
            } catch (error) {
                console.error('Microform initialization error:', error);
                showMessage('Failed to load payment form. Please refresh the page.', 'error');
            }
        }
        
        // Handle payment button click
        document.getElementById('pay-button').addEventListener('click', function() {
            const button = this;
            
            if (!microform) {
                showMessage('Payment form not ready. Please wait...', 'error');
                return;
            }
            
            // Disable button and show loading
            button.disabled = true;
            button.textContent = 'Processing...';
            
            // Create token
            microform.createToken({}, function(err, token) {
                if (err) {
                    console.error('Token creation error:', err);
                    showMessage('Payment failed: ' + (err.message || 'Invalid card details'), 'error');
                    button.disabled = false;
                    button.textContent = 'Pay $<?php echo number_format($orderAmount, 2); ?>';
                    return;
                }
                
                console.log('✓ Token created:', token);
                
                // Send token to server for processing
                fetch('process-payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        transientToken: token
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage('Payment successful! Redirecting...', 'success');
                        setTimeout(() => {
                            window.location.href = 'thank-you.php?order=' + data.orderId;
                        }, 1000);
                    } else {
                        showMessage('Payment failed: ' + data.message, 'error');
                        button.disabled = false;
                        button.textContent = 'Pay $<?php echo number_format($orderAmount, 2); ?>';
                    }
                })
                .catch(error => {
                    console.error('Payment processing error:', error);
                    showMessage('An error occurred. Please try again.', 'error');
                    button.disabled = false;
                    button.textContent = 'Pay $<?php echo number_format($orderAmount, 2); ?>';
                });
            });
        });
        
        // Show message to user
        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = 'message ' + type;
            messageDiv.style.display = 'block';
            
            // Auto-hide success messages
            if (type === 'success') {
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 5000);
            }
        }
        
        // Initialize when page loads
        window.addEventListener('DOMContentLoaded', initializeMicroform);
    </script>
</body>
</html>