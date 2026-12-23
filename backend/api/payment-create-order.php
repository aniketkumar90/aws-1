<?php
/**
 * AJAX Endpoint: Create Razorpay Order & Record Pending Payment
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once BACKEND_PATH . '/helpers/payments.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$settings = getPaymentSettings();
if (empty($settings['razorpayEnabled']) || trim($settings['razorpayKeyId']) === '' || trim($settings['razorpayKeySecret']) === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Online payments are not activated yet. Please contact us or add Razorpay keys in Admin → Payments.',
    ]);
    exit;
}

$name       = trim($_POST['name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$projectRef = trim($_POST['project_ref'] ?? '');
$amountInr  = (float) ($_POST['amount'] ?? 0);

if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid name and email address.']);
    exit;
}
if ($amountInr < 1) {
    echo json_encode(['success' => false, 'message' => 'Amount must be at least ₹1.']);
    exit;
}

$receipt = 'ADDY-' . time() . '-' . rand(100, 999);
$res = razorpayCreateOrder($settings, $amountInr, $receipt, [
    'name'        => $name,
    'email'       => $email,
    'project_ref' => $projectRef,
]);

if (!$res['success']) {
    echo json_encode(['success' => false, 'message' => $res['error']]);
    exit;
}

$order = $res['order'];
$recordId = createPaymentRecord([
    'order_id'    => $order['id'],
    'name'        => $name,
    'email'       => $email,
    'phone'       => $phone,
    'project_ref' => $projectRef,
    'amount_inr'  => $amountInr,
    'currency'    => 'INR',
]);

echo json_encode([
    'success'      => true,
    'record_id'    => $recordId,
    'order_id'     => $order['id'],
    'amount'       => $order['amount'],
    'currency'     => $order['currency'] ?? 'INR',
    'key_id'       => trim($settings['razorpayKeyId']),
    'business'     => $settings['businessName'] ?: APP_NAME,
    'description'  => $projectRef !== '' ? $projectRef : ($settings['description'] ?: 'Project / Invoice Payment'),
    'prefill'      => [
        'name'    => $name,
        'email'   => $email,
        'contact' => $phone,
    ],
]);
