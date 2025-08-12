<?php
// db.php - database connection and session start
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'student_database';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

// Start session for flash messages / CSRF
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
