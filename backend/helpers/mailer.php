<?php
/**
 * Lightweight Zero-Dependency SMTP Mailer (Gmail App Password Support)
 */

require_once BACKEND_PATH . '/helpers/content.php';

/**
 * Send an email over SMTP (STARTTLS on port 587) using Gmail App Password.
 *
 * @return array{success: bool, error: string}
 */
function sendSmtpEmail(string $toEmail, string $subject, string $htmlBody, string $smtpEmail, string $appPassword): array
{
    $rcptList = array_values(array_unique(array_filter(
        array_map('trim', preg_split('/[\s,;]+/', $toEmail) ?: []),
        static fn (string $addr): bool => (bool) filter_var($addr, FILTER_VALIDATE_EMAIL)
    )));

    $smtpEmail   = trim($smtpEmail);
    $appPassword = preg_replace('/\s+/', '', trim($appPassword));

    if (empty($rcptList) || $smtpEmail === '' || $appPassword === '') {
        return ['success' => false, 'error' => 'Valid recipient email(s), SMTP email, or App Password is missing.'];
    }

    $host = 'smtp.gmail.com';
    $port = 587;
    $timeout = 12;

    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ],
    ]);

    $socket = @stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
        return ['success' => false, 'error' => "SMTP connection failed: {$errstr} ({$errno})"];
    }

    stream_set_timeout($socket, $timeout);

    $readResp = static function () use ($socket): string {
        $data = '';
        while (($line = fgets($socket, 515)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };

    $sendCmd = static function (string $cmd, string $expectCode) use ($socket, $readResp): array {
        fwrite($socket, $cmd . "\r\n");
        $resp = $readResp();
        $ok = str_starts_with(trim($resp), $expectCode);
        return ['ok' => $ok, 'resp' => trim($resp)];
    };

    $greet = $readResp();
    if (!str_starts_with(trim($greet), '220')) {
        fclose($socket);
        return ['success' => false, 'error' => 'SMTP greeting failed: ' . trim($greet)];
    }

    $ehlo = $sendCmd('EHLO localhost', '250');
    if (!$ehlo['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'EHLO failed: ' . $ehlo['resp']];
    }

    $startTls = $sendCmd('STARTTLS', '220');
    if (!$startTls['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'STARTTLS failed: ' . $startTls['resp']];
    }

    if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($socket);
        return ['success' => false, 'error' => 'TLS encryption negotiation failed.'];
    }

    $ehlo2 = $sendCmd('EHLO localhost', '250');
    if (!$ehlo2['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'EHLO after TLS failed: ' . $ehlo2['resp']];
    }

    $auth = $sendCmd('AUTH LOGIN', '334');
    if (!$auth['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'AUTH LOGIN failed: ' . $auth['resp']];
    }

    $userRes = $sendCmd(base64_encode($smtpEmail), '334');
    if (!$userRes['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'SMTP username rejected: ' . $userRes['resp']];
    }

    $passRes = $sendCmd(base64_encode($appPassword), '235');
    if (!$passRes['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'SMTP App Password rejected: ' . $passRes['resp']];
    }

    $fromRes = $sendCmd("MAIL FROM:<{$smtpEmail}>", '250');
    if (!$fromRes['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'MAIL FROM failed: ' . $fromRes['resp']];
    }

    foreach ($rcptList as $rcpt) {
        $rcptRes = $sendCmd("RCPT TO:<{$rcpt}>", '250');
        if (!$rcptRes['ok']) {
            fclose($socket);
            return ['success' => false, 'error' => "RCPT TO ({$rcpt}) failed: " . $rcptRes['resp']];
        }
    }

    $dataRes = $sendCmd('DATA', '354');
    if (!$dataRes['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'DATA command failed: ' . $dataRes['resp']];
    }

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $toHeader = implode(', ', array_map(static fn (string $r): string => "<{$r}>", $rcptList));
    $headers = [
        'From: ' . APP_NAME . " <{$smtpEmail}>",
        "To: {$toHeader}",
        "Subject: {$encodedSubject}",
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Date: ' . date('r'),
    ];

    $safeBody = str_replace("\n.", "\n..", str_replace("\r\n", "\n", $htmlBody));
    $safeBody = str_replace("\n", "\r\n", $safeBody);

    fwrite($socket, implode("\r\n", $headers) . "\r\n\r\n" . $safeBody . "\r\n.\r\n");
    $sendResp = $readResp();
    $sendCmd('QUIT', '221');
    fclose($socket);

    if (!str_starts_with(trim($sendResp), '250')) {
        return ['success' => false, 'error' => 'Message send failed: ' . trim($sendResp)];
    }

    return ['success' => true, 'error' => ''];
}

/**
 * Send lead notification email if enabled in Site Settings.
 */
function sendLeadNotificationEmail(array $lead): void
{
    try {
        $settings = getSiteSettings();
        if (empty($settings['leadNotifyEnabled'])) {
            return;
        }

        $smtpEmail   = trim($settings['smtpEmail'] ?? '');
        $appPassword = trim($settings['smtpAppPassword'] ?? '');
        $toEmail     = trim($settings['leadNotifyToEmail'] ?? '') ?: $smtpEmail;

        if ($smtpEmail === '' || $appPassword === '' || $toEmail === '') {
            return;
        }

        $name     = htmlspecialchars($lead['name'] ?? '', ENT_QUOTES, 'UTF-8');
        $email    = htmlspecialchars($lead['email'] ?? '', ENT_QUOTES, 'UTF-8');
        $phone    = htmlspecialchars($lead['phone'] ?? '', ENT_QUOTES, 'UTF-8');
        $interest = htmlspecialchars($lead['interest'] ?? 'General Inquiry', ENT_QUOTES, 'UTF-8');
        $message  = nl2br(htmlspecialchars($lead['message'] ?? '-', ENT_QUOTES, 'UTF-8'));
        $time     = date('d M Y, h:i A');

        $subject = "New Lead: {$lead['name']} ({$interest})";
        $html = "
        <div style='font-family:Arial,sans-serif;max-width:560px;margin:0 auto;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden;'>
            <div style='background:#2563eb;color:#ffffff;padding:18px 22px;'>
                <h2 style='margin:0;font-size:18px;'>New Website Lead Received</h2>
                <p style='margin:4px 0 0;font-size:12px;opacity:0.9;'>{$time}</p>
            </div>
            <div style='padding:20px 22px;background:#ffffff;color:#0f172a;font-size:14px;line-height:1.6;'>
                <p style='margin:0 0 8px;'><strong>Name:</strong> {$name}</p>
                <p style='margin:0 0 8px;'><strong>Phone:</strong> {$phone}</p>
                <p style='margin:0 0 8px;'><strong>Email:</strong> {$email}</p>
                <p style='margin:0 0 8px;'><strong>Interested In:</strong> {$interest}</p>
                <p style='margin:0;'><strong>Message:</strong><br>{$message}</p>
            </div>
        </div>";

        sendSmtpEmail($toEmail, $subject, $html, $smtpEmail, $appPassword);
    } catch (Throwable $e) {
        // Non-blocking: lead is already saved in MySQL
    }
}
