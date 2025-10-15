<?php
$host = 'localhost';     // Change this if your DB is hosted elsewhere
$db   = 'web_db';     // Your database name
$user = 'root';          // Your DB username
$pass = '';              // Your DB password (empty if default on XAMPP)
$charset = 'utf8mb4';

// Create a connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

