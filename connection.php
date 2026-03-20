<?php
// ── Database Configuration ───────────────────────────────
$servername = "localhost";
$username   = "root";
$password   = "pacifique@1234";          // Change to your MySQL password
$dbname     = "year1c";    // Change to your database name

// ── Create Connection ────────────────────────────────────
$conn = new mysqli($servername, $username, $password, $dbname);

// ── Check Connection ─────────────────────────────────────
if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;color:#e05c5c;background:#1a0f0f;min-height:100vh;">
         <h2>Connection Failed</h2><p>' . $conn->connect_error . '</p></div>');
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>