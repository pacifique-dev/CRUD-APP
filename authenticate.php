<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header("Location: login.php?error=1");
        exit();
    }

    // Look up user by email
    $stmt = $conn->prepare("SELECT id, fname, lname, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password (supports both hashed & plain for legacy data)
        $valid = password_verify($password, $user['password'])
               || ($password === $user['password']); // plain-text fallback

        if ($valid) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['fname'] . ' ' . $user['lname'];
            $_SESSION['user_email']= $username;

            header("Location: dashboard.php");
            exit();
        }
    }

    // Failed
    $stmt->close();
    $conn->close();
    header("Location: login.php?error=1");
    exit();

} else {
    header("Location: login.php");
    exit();
}
?>