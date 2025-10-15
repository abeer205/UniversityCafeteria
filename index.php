<?php 
session_start();  // Start session at the very beginning
include 'homepage.php';
require_once 'loyalty_functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>University Cafeteria</title>
</head>
<body>

<!-- Add the admin login link in a visible location -->
<div class="admin-login-container">
    <?php if (!isset($_SESSION['adminID']) && !isset($_SESSION['userID'])): ?>
        <a href="./admin/admin_login.php" class="admin-login-link">
            <i class="fas fa-lock"></i> Admin Login
        </a>
    <?php endif; ?>
</div>

</body>
</html>