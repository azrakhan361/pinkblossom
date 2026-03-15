<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is the master admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // If not admin, redirect to login page with an error
    header("Location: login.php?error=Access Denied! Admin access only.&messagetype=danger");
    exit();
}
?>
