<?php
/**
 * Leads & Quote Inquiries Storage Helpers (MySQL + JSON fallback)
 */

require_once BACKEND_PATH . '/config/database.php';

define('LEADS_STORAGE_PATH', BACKEND_PATH . '/storage/leads.json');

/**
 * Load all submitted leads (newest first).
 */
function getLeads(): array
{
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        $stmt = $pdo->query("SELECT `id`, `name`, `email`, `phone`, `interest`, `message`, `status`, `assigned_to`, `created_at` FROM `leads` ORDER BY `created_at` DESC");
        return $stmt->fetchAll() ?: [];
    }

    if (!file_exists(LEADS_STORAGE_PATH)) {
        return [];
    }

    $raw = file_get_contents(LEADS_STORAGE_PATH);
    $decoded = json_decode($raw ?: '', true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Persist leads array to JSON fallback storage.
 */
function saveAllLeads(array $leads): bool
{
    $dir = dirname(LEADS_STORAGE_PATH);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $json = json_encode($leads, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return $json !== false && file_put_contents(LEADS_STORAGE_PATH, $json, LOCK_EX) !== false;
}

/**
 * Add a new lead inquiry.
 */
function addLead(array $input): bool
{
    $id        = bin2hex(random_bytes(6));
    $name      = trim($input['name'] ?? '');
    $email     = trim($input['email'] ?? '');
    $phone     = trim($input['phone'] ?? '');
    $interest  = trim($input['interest'] ?? '');
    $message   = trim($input['message'] ?? '');
    $createdAt = date('Y-m-d H:i:s');

    $pdo = getDb();
    if ($pdo instanceof PDO) {
        $stmt = $pdo->prepare("
            INSERT INTO `leads` (`id`, `name`, `email`, `phone`, `interest`, `message`, `status`, `assigned_to`, `created_at`)
            VALUES (:id, :name, :email, :phone, :interest, :message, 'new', '', :created_at)
        ");
        return $stmt->execute([
            ':id'         => $id,
            ':name'       => $name,
            ':email'      => $email,
            ':phone'      => $phone,
            ':interest'   => $interest,
            ':message'    => $message,
            ':created_at' => $createdAt,
        ]);
    }

    $leads = getLeads();
    array_unshift($leads, [
        'id'          => $id,
        'name'        => $name,
        'email'       => $email,
        'phone'       => $phone,
        'interest'    => $interest,
        'message'     => $message,
        'status'      => 'new',
        'assigned_to' => '',
        'created_at'  => $createdAt,
    ]);

    return saveAllLeads($leads);
}

/**
 * Update lead status and assignee by ID.
 */
function updateLeadById(string $id, array $fields): bool
{
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        $sets = [];
        $params = [':id' => $id];
        if (array_key_exists('status', $fields)) {
            $sets[] = '`status` = :status';
            $params[':status'] = trim((string) $fields['status']);
        }
        if (array_key_exists('assigned_to', $fields)) {
            $sets[] = '`assigned_to` = :assigned_to';
            $params[':assigned_to'] = trim((string) $fields['assigned_to']);
        }
        if (empty($sets)) {
            return false;
        }
        $stmt = $pdo->prepare("UPDATE `leads` SET " . implode(', ', $sets) . " WHERE `id` = :id");
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    $leads = getLeads();
    $updated = false;
    foreach ($leads as &$lead) {
        if (($lead['id'] ?? '') === $id) {
            if (array_key_exists('status', $fields)) {
                $lead['status'] = trim((string) $fields['status']);
            }
            if (array_key_exists('assigned_to', $fields)) {
                $lead['assigned_to'] = trim((string) $fields['assigned_to']);
            }
            $updated = true;
            break;
        }
    }
    unset($lead);

    return $updated ? saveAllLeads($leads) : false;
}

/**
 * Delete a lead by ID.
 */
function deleteLeadById(string $id): bool
{
    $pdo = getDb();
    if ($pdo instanceof PDO) {
        $stmt = $pdo->prepare("DELETE FROM `leads` WHERE `id` = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    $leads = array_values(array_filter(getLeads(), static function (array $lead) use ($id): bool {
        return ($lead['id'] ?? '') !== $id;
    }));

    return saveAllLeads($leads);
}
