<?php
session_start();  // Start session

// Check if the user is logged in
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['userID'];

// Database connection
$conn = mysqli_connect('localhost', 'root', 'root', 'cafeteria', 8889);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if password is at least 6 characters
    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long.');</script>";
    } else {
        // Hash the password before saving it to the database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username='$username', email='$email', password='$hashedPassword' WHERE userID='$userID'";
    
        if (mysqli_query($conn, $sql)) {
            // Reload the page to refresh the data
            header("Location: profile.php?section=edit_profile");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Retrieve user data
$sql = "SELECT * FROM users WHERE userID = '$userID'";
$result = mysqli_query($conn, $sql);
$user_data = mysqli_fetch_assoc($result);

// Retrieve the latest order for the user
$order_sql = "SELECT * FROM orders WHERE user_id = '$userID' ORDER BY created_at DESC LIMIT 1";
$order_result = mysqli_query($conn, $order_sql);
$current_order = mysqli_fetch_assoc($order_result);

// Check if the order is older than 10 minutes and update status to "Completed"
if ($current_order) {
    $order_time = strtotime($current_order['created_at']);
    $current_time = time();
    $time_elapsed = ($current_time - $order_time) / 60; // Time elapsed in minutes

    if ($time_elapsed >= 10 && $current_order['status'] !== 'Completed') {
        // Update the order status to "Completed" in the database
        $update_sql = "UPDATE orders SET status='Completed' WHERE orderID='{$current_order['orderID']}'";
        mysqli_query($conn, $update_sql);
        $current_order['status'] = 'Completed'; // Update the local variable
    }
}

// Retrieve order items for the latest order
if ($current_order) {
    $order_id = $current_order['orderID'];
    $order_items_sql = "SELECT oi.*, mi.name AS item_name 
                        FROM order_items oi
                        JOIN menu_items mi ON oi.menu_item_id = mi.productID
                        WHERE oi.order_id = '$order_id'";
    $order_items_result = mysqli_query($conn, $order_items_sql);
    $current_order['items'] = [];

    while ($item_row = mysqli_fetch_assoc($order_items_result)) {
        $current_order['items'][] = $item_row;
    }
}

// Retrieve all previous orders for the user (excluding the latest one)
$previous_orders_sql = "SELECT * FROM orders WHERE user_id = '$userID' AND orderID != (SELECT MAX(orderID) FROM orders WHERE user_id = '$userID') ORDER BY created_at DESC";
$previous_orders_result = mysqli_query($conn, $previous_orders_sql);
$previous_orders = [];

while ($row = mysqli_fetch_assoc($previous_orders_result)) {
    // Retrieve order items for each order
    $order_id = $row['orderID'];
    $order_items_sql = "SELECT oi.*, mi.name AS item_name 
                        FROM order_items oi
                        JOIN menu_items mi ON oi.menu_item_id = mi.productID
                        WHERE oi.order_id = '$order_id'";
    $order_items_result = mysqli_query($conn, $order_items_sql);
    $row['items'] = [];

    while ($item_row = mysqli_fetch_assoc($order_items_result)) {
        $row['items'][] = $item_row;
    }

    $previous_orders[] = $row;
}

mysqli_close($conn);

// Determine which section to display
$section = isset($_GET['section']) ? $_GET['section'] : 'menu';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="./css/styles.css">
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script>
        // JavaScript to handle the countdown timer
        function startCountdown(endTime, orderTime) {
            const timerElement = document.getElementById('timer');
            const statusElement = document.getElementById('order-status');

            function updateTimer() {
                const now = new Date().getTime();
                const timeRemaining = endTime - now;

                if (timeRemaining <= 0) {
                    // Timer has expired
                    timerElement.textContent = "00:00";

                    // Check if 10 minutes have passed since the order was placed
                    const tenMinutesAfterOrder = new Date(orderTime).getTime() + 10 * 60 * 1000;
                    if (now >= tenMinutesAfterOrder) {
                        statusElement.textContent = "Completed";
                    } else {
                        statusElement.textContent = "Order Ready!";
                    }

                    clearInterval(interval);
                } else {
                    const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
                    timerElement.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

                    // Check if 5 minutes have passed since the order was placed
                    const fiveMinutesAfterOrder = new Date(orderTime).getTime() + 5 * 60 * 1000;
                    if (now >= fiveMinutesAfterOrder) {
                        statusElement.textContent = "Order Ready!";
                    } else {
                        statusElement.textContent = "Processing";
                    }
                }
            }

            const interval = setInterval(updateTimer, 1000);
            updateTimer(); // Initial call to avoid delay
        }

        // Start the countdown when the page loads
        window.onload = function () {
            const orderTime = "<?php echo $current_order ? $current_order['created_at'] : ''; ?>";
            if (orderTime) {
                const endTime = new Date(new Date(orderTime).getTime() + 5 * 60 * 1000); // 5 minutes from order time
                startCountdown(endTime, orderTime);
            }
        };
    </script>
</head>
<body>
<?php require_once 'header.php'; ?>
    <div class="profile-container">
        <?php if ($section === 'menu'): ?>
            <!-- Profile Settings -->
            <div class="profile-menu">
            <h2><i class="fas fa-user-cog"></i> Profile Settings</h2>
            <ul>
                    <li><a href="profile.php?section=edit_profile"><i class="fas fa-user-edit"></i>Edit Profile</a></li>
                    <li><a href="profile.php?section=track_order"><i class="fas fa-truck"></i>Track My Order</a></li>
                    <li><a href="profile.php?section=previous_orders"><i class="fas fa-history"></i>My Previous Orders</a></li>
                </ul>
            </div>
        <?php elseif ($section === 'edit_profile'): ?>
            <div class="edit-profile">
                <h2>Edit Profile</h2>
                <form method="POST" onsubmit="return validateForm();">
                    <div class="form-group">
                        <label for="username">New Username:</label>
                        <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">New Email:</label>
                        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">New Password:</label>
                        <input type="password" name="password" id="password" required>
                    </div>

                    <div class="button-group">
                        <button type="submit" name="update_profile" class="btn-save"><i class="fas fa-save"></i> Save Changes</button>
                        <a href="profile.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Profile Settings</a>
                    </div>
                </form>
            </div>

        <?php elseif ($section === 'track_order'): ?>

            <!-- Track Order Section - Redirect with from=profile parameter -->
            <div class="redirect-notice">
                <h2>Track My Order</h2>
                <p>You are being redirected to the order tracking page...</p>
                <script>
                    window.location.href = 'track_order.php?from=profile';
                </script>
            </div>
<?php elseif ($section === 'previous_orders'): ?>
    <!-- Previous Orders Section -->
    <div class="previous-orders">
        <h2><i class="fas fa-history"></i> My Preious Order</h2>
        <?php if (!empty($previous_orders)): ?>
            <div class="orders-container">
                <?php 
                // Split orders into groups of 3
                $order_groups = array_chunk($previous_orders, 3);
                foreach ($order_groups as $order_group): ?>
                    <div class="order-row">
                        <?php foreach ($order_group as $order): ?>
                            <div class="order-card">
                                <table class="order-summary">
                                    <thead>
                                        <tr>
                                            <th colspan="2">Order #<?php echo htmlspecialchars($order['orderID']); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Date:</td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                        <tr>
                                            <td>Total:</td>
                                            <td><?php echo number_format($order['total_price'], 2); ?> SAR</td>
                                        </tr>
                                        <tr>
                                            <td>Status:</td>
                                            <td><?php echo htmlspecialchars($order['status']); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                                <div class="order-details">
                                    <table class="order-items-table">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Qty</th>
                                                <th>Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($order['items'] as $item): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                                    <td><?php echo number_format($item['price'], 2); ?> SAR</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No previous orders found.</p>
        <?php endif; ?>
        <div class="back-btn-container">
            <button type="button" class="back-btn" onclick="window.location.href='profile.php'">
                <i class="fas fa-arrow-left"></i> Back to Profile Settings
            </button>
        </div>
    </div>
<?php endif; ?>
    </div> 





    <?php require_once 'footer.php'; ?>

</body>
</html>