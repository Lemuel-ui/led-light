<?php
/**
 * ============================================================
 *  ESP32 LED Dashboard — Database Configuration
 *  File: config.php
 *
 *  Change the values below to match your MySQL setup.
 *  Default XAMPP credentials: root / (no password)
 * ============================================================
 */

define('DB_HOST', 'localhost');       // Usually 'localhost'
define('DB_USER', 'root');            // Your MySQL username
define('DB_PASS', '');                // Your MySQL password (blank for XAMPP default)
define('DB_NAME', 'esp32_led_db');    // Database name we created

/**
 * Creates and returns a PDO database connection.
 * PDO is safer than mysqli — it prevents SQL injection automatically.
 */
function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Don't expose DB errors to the client in production!
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error'   => 'Database connection failed: ' . $e->getMessage()
            ]);
            exit;
        }
    }

    return $pdo;
}

// Allow requests from any origin (needed for ESP32 HTTP calls)
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
