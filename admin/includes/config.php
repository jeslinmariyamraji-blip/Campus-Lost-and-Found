<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campus_lost_found');

// Site configuration
define('SITE_NAME', 'Campus Lost & Found');
define('SITE_URL', 'http://localhost/campus_lost_found/');

// ============ EMAIL CONFIGURATION ============
// For Gmail, use an App Password (NOT your regular password)
// Get App Password: Google Account → Security → App Passwords

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_email@gmail.com');          // ⚠️ REPLACE with YOUR Gmail
define('SMTP_PASS', 'your_16_character_app_password'); // ⚠️ REPLACE with YOUR App Password
define('SMTP_FROM', 'your_email@gmail.com');          // ⚠️ REPLACE with YOUR Gmail
define('SMTP_FROM_NAME', 'Campus Lost & Found');
// =============================================

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
