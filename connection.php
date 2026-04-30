<?php
$servername = "localhost";
$username   = "root";
$password   = "pacifique@1234";
$dbname     = "year1c"; // ✅ IMPORTANT: correct database

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>