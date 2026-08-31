<?php
// SmartBooks - Billing & Invoice Management System
// Database configuration - supports PostgreSQL (Render) and MySQL (local XAMPP)
require_once __DIR__ . '/includes/db_compat.php';

$dbUrl = getenv('DATABASE_URL');
if ($dbUrl) {
    // Render/external PostgreSQL connection
    // DATABASE_URL format: postgres://user:pass@host:port/dbname
    $parts = parse_url($dbUrl);
    $host = $parts['host'] ?? 'localhost';
    $port = $parts['port'] ?? '5432';
    $dbname = ltrim($parts['path'], '/');
    $user = $parts['user'] ?? '';
    $pass = $parts['pass'] ?? '';
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $conn = new CompatDB($dsn, $user, $pass);
} else {
    // Local XAMPP MySQL
    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $dbname = getenv('DB_NAME') ?: 'billing_system';
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $conn = new CompatDB($dsn, $user, $pass);
}

define('SITE_NAME', 'SmartBooks');
define('SITE_URL', getenv('SITE_URL') ?: 'http://localhost/billing-invoice-system');
define('CURRENCY', '₹');

if (session_status() == PHP_SESSION_NONE) session_start();

function isLoggedIn() { return isset($_SESSION['user_id']); }
function requireLogin() { if (!isLoggedIn()) { header("Location: login.php"); exit(); } }
function sanitize($data) { global $conn; return $conn->real_escape_string(htmlspecialchars($data)); }
function formatCurrency($amount) { return CURRENCY . number_format($amount, 2); }
function redirect($url) { header("Location: $url"); exit(); }
function setMessage($type, $message) { $_SESSION['flash_message'] = ['type' => $type, 'message' => $message]; }
function getMessage() { if (isset($_SESSION['flash_message'])) { $msg = $_SESSION['flash_message']; unset($_SESSION['flash_message']); return $msg; } return null; }

function generateInvoiceNumber() {
    global $conn;
    $year = date('Y');
    $month = date('m');
    $result = $conn->query("SELECT COUNT(*) as count FROM invoices WHERE EXTRACT(YEAR FROM invoice_date) = $year AND EXTRACT(MONTH FROM invoice_date) = $month");
    $row = $result->fetch_assoc();
    $count = $row['count'] + 1;
    return "INV-$year$month-" . str_pad($count, 4, '0', STR_PAD_LEFT);
}
