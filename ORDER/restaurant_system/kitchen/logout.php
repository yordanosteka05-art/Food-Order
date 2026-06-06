<?php
session_start();

// Clear all kitchen session variables
unset($_SESSION['kitchen_logged_in']);
unset($_SESSION['kitchen_login_time']);

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?>