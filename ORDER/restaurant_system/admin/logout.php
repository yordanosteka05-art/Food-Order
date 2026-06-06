<?php
session_start();

// Clear all admin session variables
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_login_time']);

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?>