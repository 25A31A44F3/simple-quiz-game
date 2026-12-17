<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change if you have different MySQL credentials
define('DB_PASS', ''); // Add password if you have one
define('DB_NAME', 'quiz_game');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>