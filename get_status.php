<?php
/**
 * ============================================================
 *  ESP32 LED Dashboard — Get LED Status
 *  File: get_status.php
 *
 *  Called by: ESP32 (every 2 seconds) AND the Dashboard (JS)
 *  Method: GET
 *  Returns: JSON with current LED status and recent history
 *
 *  Example response:
 *  {
 *    "success": true,
 *    "led_status": "ON",
 *    "updated_at": "2024-01-15 10:30:00",
 *    "history": [...]
 *  }
 * ============================================================
 */

require_once 'config.php';

$db = getDB();

// ─── Get current LED state ───────────────────────────────────
$stmt = $db->query("SELECT led_status, updated_at FROM led_control LIMIT 1");
$current = $stmt->fetch();

// ─── Get last 20 history entries ────────────────────────────
$historyStmt = $db->query("
    SELECT led_status, source, ip_address, created_at
    FROM led_history
    ORDER BY created_at DESC
    LIMIT 20
");
$history = $historyStmt->fetchAll();

// ─── Send response ───────────────────────────────────────────
echo json_encode([
    'success'    => true,
    'led_status' => $current['led_status'],
    'updated_at' => $current['updated_at'],
    'history'    => $history
], JSON_PRETTY_PRINT);
