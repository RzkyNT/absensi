<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'absensi_sd');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Base URL
define('BASE_URL', 'http://localhost/absensi_sd');

// Session configuration
session_start();

// Time zone
date_default_timezone_set('Asia/Jakarta');

// QR Code expiration time (60 seconds)
define('QR_EXPIRE_TIME', 60);
?>