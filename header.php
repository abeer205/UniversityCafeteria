<?php
require_once 'loyalty_functions.php';
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', 'root', 'cafeteria', 8889);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Cafeteria</title>
    <meta name="description" content="Order your meal easily from the university cafeteria">
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="homepage.php"><img src="./pic/logo.jpg" alt="Cafeteria Logo" width="120"></a>
    </div>
    <h1>Welcome to the University Cafeteria</h1>
    <p>Serving the best meals and drinks on campus</p>
    <div class="nav-container">
        <nav>
            <table>
                <tr>
                    <td><a href="homepage.php" <?= $current_page == 'homepage.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-home"></i> Home</a></td>
                    <td><a href="product Listing Page.php" <?= $current_page == 'product Listing Page.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-utensils"></i> Menu</a></td>
                    <?php if (isset($_SESSION['userID'])): ?>
                        <td><a href="profile.php" <?= $current_page == 'profile.php' ? 'class="active"' : '' ?>>
                            <i class="fas fa-user-circle"></i> Profile</a></td>
                        <td><a href="shopping_cart.php" <?= $current_page == 'shopping_cart.php' ? 'class="active"' : '' ?>>
                            <i class="fas fa-shopping-cart"></i> Shopping Cart</a></td>
                        <td><a href="track_order.php" <?= $current_page == 'track_order.php' ? 'class="active"' : '' ?>>
                            <i class="fas fa-truck"></i> Track Order</a></td>
                        <td><a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout</a></td>
                        <td><span class="loyalty-points-nav">
                            <?= getUserLoyaltyPoints($_SESSION['userID']) ?> Points</span></td>
                    <?php else: ?>
                        <td><a href="login.php" <?= $current_page == 'login.php' ? 'class="active"' : '' ?>>
                            <i class="fas fa-sign-in-alt"></i> Login</a></td>
                        <td><a href="Registration.php" <?= $current_page == 'Registration.php' ? 'class="active"' : '' ?>>
                            <i class="fas fa-user-plus"></i> Register</a></td>
                    <?php endif; ?>
                </tr>
            </table>
        </nav>
    </div>
</header>
<main class="container"> <!-- Added container for main content -->