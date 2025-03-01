<?php
session_start(); // Start session

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Delete the session cookie (optional but recommended)
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// Redirect to login page
header("Location: login.php");
exit();
?>
