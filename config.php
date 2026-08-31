<?php
// Database configuration
// XAMPP default: root with no password
// TODO: move credentials to .env file for production deployment
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'billing_system');

// Site configuration
define('SITE_NAME', 'SmartBooks');
define('SITE_URL', 'http://localhost/billing-invoice-system');
define('CURRENCY', '₹'); // using actual rupee symbol now

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    // TODO: add proper error logging instead of just dying
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function generateInvoiceNumber() {
    global $conn;
    $year = date('Y');
    $month = date('m');
    $result = $conn->query("SELECT COUNT(*) as count FROM invoices WHERE YEAR(invoice_date) = $year AND MONTH(invoice_date) = $month");
    $row = $result->fetch_assoc();
    $count = $row['count'] + 1;
    return "INV-$year$month-" . str_pad($count, 4, '0', STR_PAD_LEFT);
}

function formatCurrency($amount) {
    return CURRENCY . number_format($amount, 2);
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars($data));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setMessage($type, $message) {
    $_SESSION['flash_message'] = ['type' => $type, 'message' => $message];
}

function getMessage() {
    if (isset($_SESSION['flash_message'])) {
        $msg = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $msg;
    }
    return null;
}
?>
