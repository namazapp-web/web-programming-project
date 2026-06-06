<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "fragrance_db";

// Connection create karna
$conn = new mysqli($host, $username, $password, $dbname);

// Connection check karna
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>