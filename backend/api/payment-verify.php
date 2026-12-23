<?php
/**
 * AJAX Endpoint: Verify Razorpay Payment Signature & Update MySQL Status
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once BACKEND_PATH . '/helpers/payments.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$settings  = getPaymentSettings();
$orderId   = trim($_POST['razorpay_order_id'] ?? '');
$paymentId = trim($_POST['razorpay_payment_id'] ?? '');
$signature = trim($_POST['razorpay_signature'] ?? '');
$failed    = !empty($_POST['failed']);

if ($failed && $orderId !== '') {
    markPaymentStatusByOrder($orderId, 'failed', $paymentId);
    echo json_encode(['success' => false, 'message' => 'Payment was cancelled or failed.']);
    exit;
}

if (!razorpayVerifySignature($orderId, $paymentId, $signature, trim($settings['razorpayKeySecret'] ?? ''))) {
    if ($orderId !== '') {
        markPaymentStatusByOrder($orderId, 'failed', $paymentId);
    }
    echo json_encode(['success' => false, 'message' => 'Payment signature verification failed.']);
    exit;
}

markPaymentStatusByOrder($orderId, 'paid', $paymentId);

echo json_encode([
    'success'    => true,
    'message'    => 'Payment verified successfully!',
    'order_id'   => $orderId,
    'payment_id' => $paymentId,
]);
