<?php
// C:\xampp\htdocs\hotel_pro\includes\db_config.php

$host = "localhost";
$user = "root";     // Default XAMPP username
$pass = "";         // Default XAMPP password is empty
$db_name = "hotel_management_db";

// Create Connection
$conn = new mysqli($host, $user, $pass, $db_name);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for modern emoji/character support
$conn->set_charset("utf8mb4");
?>