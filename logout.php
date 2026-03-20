<?php
session_start();
session_destroy(); // Destroy all session data
header("Location: login.php?logout=1"); // Redirect to login page
exit();
?>