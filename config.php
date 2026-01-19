<?php
// config.php
$host = "localhost";
$user = "root";
$pass = "";            // default XAMPP is empty
$db   = "notes_share_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

session_start();
?>
