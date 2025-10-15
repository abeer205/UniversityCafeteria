<?php
require_once 'loyalty_functions.php';

session_start();
$conn = new mysqli('localhost', 'root', 'root', 'cafeteria', 8889);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch 4 random dishes from database
$sql = "SELECT name, image, description FROM menu_items ORDER BY RAND() LIMIT 4";
$result = $conn->query($sql);

// Get current page for active link highlighting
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
    <!-- Include Font Awesome -->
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
                    <!-- HOME LINK -->
                    <td><a href="homepage.php">
                        <i class="fas fa-home"></i> Home
                    </a></td>
                    
                    <!-- MENU LINK -->
                    <td><a href="product Listing Page.php">
                        <i class="fas fa-utensils"></i> Menu
                    </a></td>
                    
                    <?php if (isset($_SESSION['userID'])): ?>
                        <!-- LOGGED IN USER LINKS -->
                        <td><a href="profile.php">
                            <i class="fas fa-user-circle"></i> Profile
                        </a></td>
                        
                        <td><a href="shopping_cart.php">
                            <i class="fas fa-shopping-cart"></i> Shopping Cart
                        </a></td>
                        
                        <td><a href="track_order.php">
                            <i class="fas fa-truck"></i> Track Order
                        </a></td>
                        
                        <td><a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></td>
                        
                        <!-- LOYALTY POINTS - INLINE WITH NAV ITEMS -->
                        <td><span>
                            <div class="loyalty-points-nav">
                                <?php 
                                $points = getUserLoyaltyPoints($_SESSION['userID']);
                                echo $points . " Points";
                                ?>
                            </div>
                        </td></span>
                    <?php else: ?>
                        <!-- GUEST USER LINKS -->
                        <td><a href="login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a></td>
                        
                        <td><a href="Registration.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a></td>
                    <?php endif; ?>
                </tr>
            </table>
        </nav>
    </div>
</header>

    <section id="popular-dishes">
        <h2><a href="product Listing Page.php" style="text-decoration: none; color: inherit;">Popular Dishes</a></h2>
        <div class="dish-grid">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="dish">';
                    echo '<img src="pic/' . $row["image"] . '" alt="' . $row["name"] . '">';
                    echo '<p>' . $row["name"] . '</p>';
                    echo '<p>' . $row["description"] . '</p>';
                    echo '</div>';
                }
            } else {
                echo "<p>No popular dishes available.</p>";
            }
            ?>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div>
                <h3><i class="fas fa-phone"></i> Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> Address: Saudi Electronic University</p>
                <p><i class="fas fa-envelope"></i> Email: cafe@university.com</p>
                <p><i class="fas fa-phone"></i> Phone: 055-123-4567</p>
            </div>
            <div>
                <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
                <a href="https://www.google.com/maps?q=24.813451,46.668668" target="_blank">
                    <img src="pic/location.jpg" alt="Click to view location on Google Maps" width="300" height="200">
                </a>
            </div>
            <div>
                <h3><i class="fas fa-code"></i> Developed By:</h3>
                <ul>
                    <li><i class="fas fa-user"></i> Abeer - <a href="mailto:S200134233@seu.edu.sa">S200134233@seu.edu.sa</a></li>
                    <li><i class="fas fa-user"></i> Rawan - <a href="mailto:S210052638@seu.edu.sa">S210052638@seu.edu.sa</a></li>
                    <li><i class="fas fa-user"></i> Rwydh - <a href="mailto:S210049254@seu.edu.sa">S210049254@seu.edu.sa</a></li>
                    <li><i class="fas fa-user"></i> Shahad - <a href="mailto:S210047244@seu.edu.sa">S210047244@seu.edu.sa</a></li>
                    <li><i class="fas fa-user"></i> Shroq - <a href="mailto:S210049962@seu.edu.sa">S210049962@seu.edu.sa</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <div class="copyright-footer">
        <p>&copy; 2025 University Cafeteria - All rights reserved</p>
    </div>

    <script src="main.js"></script>
</body>
</html>
<?php
$conn->close();
?>