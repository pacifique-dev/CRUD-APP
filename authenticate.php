<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        header("Location: login.php?error=1");
        exit();
    }

    $stmt = $conn->prepare("SELECT  fname, lname, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $valid = password_verify($password, $user['password'])
               || ($password === $user['password']);

        if ($valid) {
          
            $_SESSION['user_name'] = $user['fname'] . ' ' . $user['lname'];
            $_SESSION['user_email']= $user['email'];

            header("Location: dashboard.php");
            exit();
        }
    }

    $stmt->close();
    $conn->close();
    header("Location: login.php?error=1");
    exit();

} else {
    header("Location: login.php");
    exit();
}
?>