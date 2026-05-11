<?php
// ============================================
// SVV Oil Stores — Database Configuration
// ============================================
// Compatible with XAMPP localhost

define('DB_HOST',     'localhost');
define('DB_USER',     'root');
define('DB_PASS',     '');          // Change if you set a MySQL password
define('DB_NAME',     'svv_oil_stores');
define('DB_CHARSET',  'utf8mb4');

// UPI / Payment details
define('UPI_ID',      'svvoilstores@upi');  // Replace with your actual UPI ID
define('SHOP_NAME',   'SVV Oil Stores');

// Delivery charges
define('DELIVERY_LOCAL',    100);   // Cuddalore district
define('DELIVERY_OUTSIDE',  200);   // Outside Cuddalore

// ---- PDO Connection ----
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
        }
    }
    return $pdo;
}

// ---- CORS / JSON Headers ----
function jsonHeaders(): void {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
}

// ---- Generate Order ID ----
function generateOrderID(): string {
    return 'SVV' . strtoupper(date('ymd')) . rand(1000, 9999);
}

// ---- Sanitize input ----
function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

// Session helper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
