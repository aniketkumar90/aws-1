<?php
/**
 * Razorpay Payment Gateway & MySQL Payments Storage Helpers
 */

require_once BACKEND_PATH . '/config/database.php';
require_once BACKEND_PATH . '/helpers/content.php';

define('PAYMENTS_STORAGE_PATH', BACKEND_PATH . '/storage/payments.json');
define('PAYMENT_SETTINGS_STORAGE_PATH', BACKEND_PATH . '/storage/payment-settings.json');

function ensurePaymentsTable(PDO $pdo): void
{
    static $ready = false;
    if ($ready) {
        return;
    }
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS `payments` (
                `id` VARCHAR(32) NOT NULL PRIMARY KEY,
                `order_id` VARCHAR(80) NOT NULL DEFAULT '',
                `payment_id` VARCHAR(80) NOT NULL DEFAULT '',
                `name` VARCHAR(150) NOT NULL,
                `email` VARCHAR(150) NOT NULL,
                `phone` VARCHAR(60) DEFAULT '',
                `project_ref` VARCHAR(160) DEFAULT '',
                `amount_inr` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
                `status` VARCHAR(24) NOT NULL DEFAULT 'pending',
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_payments_status` (`status`),
                INDEX `idx_payments_order` (`order_id`),
                INDEX `idx_payments_created` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        $ready = true;
    } catch (Throwable $e) {
        // Silently ignore if DB lacks permission
    }
}

function getPaymentSettings(): array
{
    $defaults = [
        'razorpayEnabled'   => false,
        'mode'              => 'test',
        'razorpayKeyId'     => '',
        'razorpayKeySecret' => '',
        'businessName'      => APP_NAME,
        'description'       => 'Project / Invoice Payment',
        'currency'          => 'INR',
    ];

    $dbData = getDbContent('payment_settings');
    if (is_array($dbData)) {
        return array_merge($defaults, $dbData);
    }

    if (file_exists(PAYMENT_SETTINGS_STORAGE_PATH)) {
        $decoded = json_decode((string) file_get_contents(PAYMENT_SETTINGS_STORAGE_PATH), true);
        if (is_array($decoded)) {
            return array_merge($defaults, $decoded);
        }
    }

    return $defaults;
}

function savePaymentSettings(array $data): bool
{
    $savedDb = saveDbContent('payment_settings', $data);
    $dir = dirname(PAYMENT_SETTINGS_STORAGE_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $savedFile = $json !== false && file_put_contents(PAYMENT_SETTINGS_STORAGE_PATH, $json, LOCK_EX) !== false;
    return $savedDb || $savedFile;
}

function createPaymentRecord(array $payload): string
{
    $id = 'PAY' . strtoupper(bin2hex(random_bytes(5)));
    $record = [
        'id'          => $id,
        'order_id'    => (string) ($payload['order_id'] ?? ''),
        'payment_id'  => '',
        'name'        => trim((string) ($payload['name'] ?? '')),
        'email'       => trim((string) ($payload['email'] ?? '')),
        'phone'       => trim((string) ($payload['phone'] ?? '')),
        'project_ref' => trim((string) ($payload['project_ref'] ?? '')),
        'amount_inr'  => round((float) ($payload['amount_inr'] ?? 0), 2),
        'currency'    => strtoupper(trim((string) ($payload['currency'] ?? 'INR'))),
        'status'      => 'pending',
        'created_at'  => date('Y-m-d H:i:s'),
    ];

    $pdo = getDb();
    if ($pdo instanceof PDO) {
        ensurePaymentsTable($pdo);
        $stmt = $pdo->prepare("
            INSERT INTO `payments` (`id`, `order_id`, `payment_id`, `name`, `email`, `phone`, `project_ref`, `amount_inr`, `currency`, `status`, `created_at`)
            VALUES (:id, :order_id, :payment_id, :name, :email, :phone, :project_ref, :amount_inr, :currency, :status, :created_at)
        ");
        $stmt->execute([
            ':id'          => $record['id'],
            ':order_id'    => $record['order_id'],
            ':payment_id'  => $record['payment_id'],
            ':name'        => $record['name'],
            ':email'       => $record['email'],
            ':phone'       => $record['phone'],
            ':project_ref' => $record['project_ref'],
            ':amount_inr'  => $record['amount_inr'],
            ':currency'    => $record['currency'],
            ':status'      => $record['status'],
            ':created_at'  => $record['created_at'],
        ]);
        return $id;
    }

    $rows = getPaymentsFromJson();
    array_unshift($rows, $record);
    savePaymentsToJson($rows);
    return $id;
}

function markPaymentStatusByOrder(string $orderId, string $status, string $paymentId = ''): bool
{
    $status = in_array($status, ['paid', 'failed', 'pending', 'refunded'], true) ? $status : 'pending';
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        ensurePaymentsTable($pdo);
        $stmt = $pdo->prepare("
            UPDATE `payments`
            SET `status` = :status, `payment_id` = CASE WHEN :pid <> '' THEN :pid ELSE `payment_id` END
            WHERE `order_id` = :oid
        ");
        return $stmt->execute([
            ':status' => $status,
            ':pid'    => $paymentId,
            ':oid'    => $orderId,
        ]);
    }

    $rows = getPaymentsFromJson();
    $found = false;
    foreach ($rows as &$row) {
        if (($row['order_id'] ?? '') === $orderId) {
            $row['status'] = $status;
            if ($paymentId !== '') {
                $row['payment_id'] = $paymentId;
            }
            $found = true;
        }
    }
    unset($row);
    return $found ? savePaymentsToJson($rows) : false;
}

function getPayments(): array
{
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        ensurePaymentsTable($pdo);
        try {
            $stmt = $pdo->query("SELECT * FROM `payments` ORDER BY `created_at` DESC");
            return $stmt ? $stmt->fetchAll() : [];
        } catch (Throwable $e) {
            return [];
        }
    }
    return getPaymentsFromJson();
}

function deletePaymentById(string $id): bool
{
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        ensurePaymentsTable($pdo);
        $stmt = $pdo->prepare("DELETE FROM `payments` WHERE `id` = :id");
        return $stmt->execute([':id' => $id]);
    }

    $rows = array_values(array_filter(getPaymentsFromJson(), static fn (array $r): bool => ($r['id'] ?? '') !== $id));
    return savePaymentsToJson($rows);
}

function getPaymentsFromJson(): array
{
    if (!file_exists(PAYMENTS_STORAGE_PATH)) {
        return [];
    }
    $decoded = json_decode((string) file_get_contents(PAYMENTS_STORAGE_PATH), true);
    return is_array($decoded) ? $decoded : [];
}

function savePaymentsToJson(array $rows): bool
{
    $dir = dirname(PAYMENTS_STORAGE_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return $json !== false && file_put_contents(PAYMENTS_STORAGE_PATH, $json, LOCK_EX) !== false;
}

function razorpayCreateOrder(array $settings, float $amountInr, string $receipt, array $notes = []): array
{
    $keyId     = trim((string) ($settings['razorpayKeyId'] ?? ''));
    $keySecret = trim((string) ($settings['razorpayKeySecret'] ?? ''));

    if ($keyId === '' || $keySecret === '') {
        return ['success' => false, 'error' => 'Razorpay Key ID / Secret is not configured yet.'];
    }
    if (!function_exists('curl_init')) {
        return ['success' => false, 'error' => 'PHP cURL extension is required for Razorpay API calls.'];
    }

    $amountPaise = (int) round($amountInr * 100);
    $payload = json_encode([
        'amount'   => $amountPaise,
        'currency' => 'INR',
        'receipt'  => $receipt,
        'notes'    => $notes,
    ]);

    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 20,
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr !== '') {
        return ['success' => false, 'error' => 'Network error: ' . $curlErr];
    }

    $decoded = json_decode((string) $response, true);
    if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['id'])) {
        return ['success' => true, 'order' => $decoded];
    }

    $errMsg = $decoded['error']['description'] ?? 'Failed to create Razorpay order.';
    return ['success' => false, 'error' => $errMsg];
}

function razorpayVerifySignature(string $orderId, string $paymentId, string $signature, string $secret): bool
{
    if ($orderId === '' || $paymentId === '' || $signature === '' || $secret === '') {
        return false;
    }
    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
    return hash_equals($expected, $signature);
}

function refundPaymentByRecordId(string $recordId): array
{
    $settings  = getPaymentSettings();
    $keyId     = trim((string) ($settings['razorpayKeyId'] ?? ''));
    $keySecret = trim((string) ($settings['razorpayKeySecret'] ?? ''));
    if ($keyId === '' || $keySecret === '') {
        return ['success' => false, 'error' => 'Razorpay Key ID / Secret is not configured.'];
    }
    if (!function_exists('curl_init')) {
        return ['success' => false, 'error' => 'PHP cURL extension is required for refunds.'];
    }

    $record = null;
    foreach (getPayments() as $row) {
        if (($row['id'] ?? '') === $recordId) {
            $record = $row;
            break;
        }
    }
    if (!$record) {
        return ['success' => false, 'error' => 'Payment record not found.'];
    }
    if (($record['status'] ?? '') !== 'paid') {
        return ['success' => false, 'error' => 'Only paid transactions can be refunded.'];
    }
    $paymentId = trim((string) ($record['payment_id'] ?? ''));
    if ($paymentId === '') {
        return ['success' => false, 'error' => 'Missing Razorpay payment ID.'];
    }

    $amountPaise = (int) round(((float) ($record['amount_inr'] ?? 0)) * 100);
    $payload = json_encode([
        'amount' => $amountPaise,
        'notes'  => ['reason' => 'Admin initiated refund', 'record_id' => $recordId],
    ]);

    $ch = curl_init('https://api.razorpay.com/v1/payments/' . rawurlencode($paymentId) . '/refund');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 20,
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr !== '') {
        return ['success' => false, 'error' => 'Network error: ' . $curlErr];
    }

    $decoded = json_decode((string) $response, true);
    if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['id'])) {
        markPaymentStatusByOrder((string) ($record['order_id'] ?? ''), 'refunded', $paymentId);
        return ['success' => true, 'message' => 'Payment refunded successfully! Refund ID: ' . $decoded['id']];
    }

    return ['success' => false, 'error' => $decoded['error']['description'] ?? 'Razorpay refund failed.'];
}
