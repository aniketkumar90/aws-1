<?php
/**
 * AJAX Endpoint: Admin Forgot Password (6-digit OTP via Gmail SMTP + Reset)
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once BACKEND_PATH . '/helpers/auth.php';
require_once BACKEND_PATH . '/helpers/content.php';
require_once BACKEND_PATH . '/helpers/mailer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (!verifyCsrfToken($token)) {
    echo json_encode(['success' => false, 'message' => 'Invalid session token. Please refresh the page.']);
    exit;
}

$action = trim($_POST['action'] ?? '');

if ($action === 'request_otp') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid admin email address.']);
        exit;
    }

    $settings  = getSiteSettings();
    $smtpEmail = trim((string) ($settings['smtpEmail'] ?? ''));
    $smtpPass  = trim((string) ($settings['smtpAppPassword'] ?? ''));

    // Collect saved Forgot Password Recovery Emails
    $savedRecovery = [];
    foreach (preg_split('/[\s,;]+/', trim((string) ($settings['forgotPasswordEmails'] ?? ''))) ?: [] as $addr) {
        $addr = strtolower(trim($addr));
        if ($addr !== '' && filter_var($addr, FILTER_VALIDATE_EMAIL)) {
            $savedRecovery[] = $addr;
        }
    }
    $savedRecovery = array_values(array_unique($savedRecovery));

    $isAdminEmail    = isValidAdminEmail($email);
    $isRecoveryEmail = in_array($email, $savedRecovery, true);

    if (!$isAdminEmail && !$isRecoveryEmail) {
        echo json_encode(['success' => false, 'message' => 'This email is not registered as an admin or recovery email.']);
        exit;
    }

    // Account whose password will actually be reset
    $targetAdminEmail = $isAdminEmail ? $email : ADMIN_EMAIL;

    // If user typed a specific saved recovery email, send OTP directly to it; otherwise send to all saved recovery emails (or fallback)
    if ($isRecoveryEmail) {
        $recipients = [$email];
    } elseif (!empty($savedRecovery)) {
        $recipients = $savedRecovery;
    } else {
        $rawFallback = trim((string) ($settings['leadNotifyToEmail'] ?? ''));
        if ($rawFallback === '' && $smtpEmail !== '') {
            $rawFallback = $smtpEmail;
        }
        $recipients = [];
        foreach (preg_split('/[\s,;]+/', $rawFallback) ?: [] as $addr) {
            $addr = trim($addr);
            if ($addr !== '' && filter_var($addr, FILTER_VALIDATE_EMAIL)) {
                $recipients[] = $addr;
            }
        }
        $recipients = array_values(array_unique($recipients));
    }

    if (empty($recipients)) {
        echo json_encode([
            'success' => false,
            'message' => 'No recovery email is saved yet. Add Forgot Password Recovery Emails in Admin → Settings.',
        ]);
        exit;
    }

    $otp = (string) random_int(100000, 999999);
    $_SESSION['admin_pwd_reset'] = [
        'email'      => $targetAdminEmail,
        'otp_hash'   => password_hash($otp, PASSWORD_DEFAULT),
        'expires_at' => time() + 900, // 15 minutes
        'attempts'   => 0,
    ];

    $subject = 'Password Reset OTP - ' . APP_NAME;
    $html = '<div style="font-family:Arial,sans-serif;max-width:480px;margin:0 auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;">'
          . '<h2 style="margin:0 0 8px;color:#0f172a;">Admin Password Reset</h2>'
          . '<p style="color:#475569;font-size:14px;">Use the 6-digit OTP below to reset your password for <strong>' . htmlspecialchars($email) . '</strong>. It expires in 15 minutes.</p>'
          . '<div style="margin:20px 0;padding:16px;text-align:center;background:#0f172a;color:#e2ff3d;font-size:28px;font-weight:bold;letter-spacing:8px;border-radius:10px;">' . $otp . '</div>'
          . '<p style="color:#64748b;font-size:12px;">If you did not request this reset, you can safely ignore this email.</p>'
          . '</div>';

    $sentCount = 0;
    $lastError = '';
    if ($smtpEmail !== '' && $smtpPass !== '') {
        // Primary: Gmail SMTP (best inbox delivery)
        $res = sendSmtpEmail(implode(', ', $recipients), $subject, $html, $smtpEmail, $smtpPass);
        if ($res['success']) {
            $sentCount = count($recipients);
        } else {
            $lastError = $res['error'] ?? 'SMTP failed.';
        }
    } else {
        // Fallback: Built-in PHP mail() (works on live cPanel/Hostinger hosting without connecting Gmail)
        $host = preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $from = 'noreply@' . ($host !== '' ? $host : 'addymize.in');
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: " . APP_NAME . " <" . $from . ">\r\n";
        foreach ($recipients as $rcpt) {
            if (@mail($rcpt, $subject, $html, $headers)) {
                $sentCount++;
            } else {
                $lastError = 'Server mail() is disabled on localhost. Connect Gmail SMTP in Admin → Settings or test on live hosting.';
            }
        }
    }

    if ($sentCount === 0) {
        echo json_encode(['success' => false, 'message' => 'Could not send OTP email: ' . $lastError]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'A 6-digit OTP has been sent to ' . implode(', ', $recipients) . '. Enter it below to set a new password.',
    ]);
    exit;
}

if ($action === 'reset_password') {
    $otp      = trim($_POST['otp'] ?? '');
    $newPass  = (string) ($_POST['new_password'] ?? '');
    $confPass = (string) ($_POST['confirm_password'] ?? '');

    $reset = $_SESSION['admin_pwd_reset'] ?? null;
    if (!is_array($reset) || empty($reset['otp_hash']) || empty($reset['email'])) {
        echo json_encode(['success' => false, 'message' => 'Please request an OTP first.']);
        exit;
    }
    if (time() > (int) ($reset['expires_at'] ?? 0)) {
        unset($_SESSION['admin_pwd_reset']);
        echo json_encode(['success' => false, 'message' => 'OTP expired. Please request a new one.']);
        exit;
    }
    if ((int) ($reset['attempts'] ?? 0) >= 5) {
        unset($_SESSION['admin_pwd_reset']);
        echo json_encode(['success' => false, 'message' => 'Too many invalid attempts. Please request a new OTP.']);
        exit;
    }
    if (!password_verify($otp, $reset['otp_hash'])) {
        $_SESSION['admin_pwd_reset']['attempts'] = (int) ($reset['attempts'] ?? 0) + 1;
        echo json_encode(['success' => false, 'message' => 'Invalid OTP code. Please try again.']);
        exit;
    }
    if (strlen($newPass) < 6) {
        echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters.']);
        exit;
    }
    if ($newPass !== $confPass) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        exit;
    }

    if (!updateAdminPassword($reset['email'], $newPass)) {
        echo json_encode(['success' => false, 'message' => 'Failed to update password.']);
        exit;
    }

    unset($_SESSION['admin_pwd_reset']);
    echo json_encode([
        'success' => true,
        'message' => 'Password reset successfully! You can now sign in with your new password.',
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unknown action.']);
