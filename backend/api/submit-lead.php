<?php
/**
 * AJAX Lead / Quote Submission Endpoint
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once BACKEND_PATH . '/helpers/leads.php';
require_once BACKEND_PATH . '/helpers/mailer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$interest = trim($_POST['interest'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '') {
    echo json_encode(['success' => false, 'message' => 'Please fill in your name and email address.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

$leadPayload = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'interest' => $interest,
    'message' => $message,
];

if (addLead($leadPayload)) {
    sendLeadNotificationEmail($leadPayload);
    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your quote request has been received. We will contact you shortly.',
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Could not save your request. Please try again.',
    ]);
}
