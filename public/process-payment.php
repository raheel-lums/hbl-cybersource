<?php
// ============================================
// FILE 4: public/process-payment.php
// ============================================

require_once __DIR__ . '/../config/init.php';

header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['transientToken'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing transient token']);
    exit;
}

try {
    // Get order details from session
    $orderId = $_SESSION['order_id'] ?? null;
    $orderAmount = $_SESSION['order_amount'] ?? null;
    $orderCurrency = $_SESSION['order_currency'] ?? 'USD';
    $billing = $_SESSION['billing'] ?? [];
    
    if (!$orderId || !$orderAmount) {
        throw new Exception('Invalid order session');
    }
    
    // Prepare order details
    $orderDetails = [
        'order_id' => $orderId,
        'amount' => $orderAmount,
        'currency' => $orderCurrency,
        'billing' => $billing
    ];
    
    // Process payment
    $paymentResult = $cybersource->processPayment($input['transientToken'], $orderDetails);
    
    // Check payment status
    if (in_array($paymentResult['status'], ['AUTHORIZED', 'AUTHORIZED_PENDING_REVIEW'])) {
        // Payment successful
        $_SESSION['payment_result'] = $paymentResult;
        $_SESSION['transaction_id'] = $paymentResult['id'];
        
        // TODO: Save order to database
        // TODO: Send confirmation email
        // TODO: Update inventory
        
        echo json_encode([
            'success' => true,
            'orderId' => $orderId,
            'transactionId' => $paymentResult['id']
        ]);
    } else {
        throw new Exception('Payment not authorized: ' . ($paymentResult['status'] ?? 'Unknown'));
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>