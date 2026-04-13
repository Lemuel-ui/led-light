<?php
/**
 * ============================================================
 *  ESP32 LED Dashboard — Update LED Status
 *  File: update_status.php
 *
 *  Called by: Dashboard (when user clicks ON/OFF button)
 *             ESP32 (to confirm its state)
 *  Method: POST
 *
 *  POST Parameters:
 *    led_status  → "ON" or "OFF"
 *    source      → "Dashboard" | "ESP32" | "System"
 *    ip          → IP address of caller (optional)
 *
 *  Returns: JSON success/failure response
 * ============================================================
 */

require_once 'config.php';

// ─── Only accept POST requests ───────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

// ─── Validate input ──────────────────────────────────────────
$ledStatus = strtoupper(trim($_POST['led_status'] ?? ''));
$source    = trim($_POST['source'] ?? 'Dashboard');
$ip        = trim($_POST['ip'] ?? $_SERVER['REMOTE_ADDR']);

// Sanitize source — only allow safe values
$allowedSources = ['Dashboard', 'ESP32', 'System'];
if (!in_array($source, $allowedSources)) {
    $source = 'Dashboard';
}

// Validate LED status — must be exactly "ON" or "OFF"
if ($ledStatus !== 'ON' && $ledStatus !== 'OFF') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error'   => 'Invalid led_status. Must be "ON" or "OFF".'
    ]);
    exit;
}

// ─── Update database ─────────────────────────────────────────
$db = getDB();

try {
    $db->beginTransaction();

    // 1. Update the current state in led_control (only 1 row)
    $updateStmt = $db->prepare("
        UPDATE led_control
        SET led_status = :status
        WHERE id = 1
    ");
    $updateStmt->execute([':status' => $ledStatus]);

    // 2. Only log to history if source is Dashboard
    //    (Avoids ESP32 confirmation calls creating duplicate history entries)
    if ($source !== 'ESP32') {
        $insertStmt = $db->prepare("
            INSERT INTO led_history (led_status, source, ip_address)
            VALUES (:status, :source, :ip)
        ");
        $insertStmt->execute([
            ':status' => $ledStatus,
            ':source' => $source,
            ':ip'     => $ip
        ]);
    }

    $db->commit();

    echo json_encode([
        'success'    => true,
        'message'    => "LED turned $ledStatus successfully",
        'led_status' => $ledStatus,
        'source'     => $source
    ]);

} catch (PDOException $e) {
    $db->rollBack();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Database error: ' . $e->getMessage()
    ]);
}
