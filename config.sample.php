<?php
// PinkBlossom Sample Configuration
// Rename this file to config.php and fill in your details

$connection = mysqli_connect("localhost", "root", "PASSWORD", "DATABASE_NAME");

// Master Admin Credentials
define('MASTER_ADMIN_EMAIL', 'admin@example.com');
define('MASTER_ADMIN_PASS', 'your_password_here');

// SMTP Settings (For Real Emails)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM_NAME', 'PinkBlossom');

?>
