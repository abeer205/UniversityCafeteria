<?php
// track_order.php
session_start();

// Check if coming from profile
$fromProfile = isset($_GET['from']) && $_GET['from'] === 'profile';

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

// Retrieve the user's most recent order
$current_order = null;
$order_sql = "SELECT * FROM orders WHERE user_id = '$userID' ORDER BY created_at DESC LIMIT 1";
$order_result = mysqli_query($conn, $order_sql);

if (mysqli_num_rows($order_result) > 0) {
    $current_order = mysqli_fetch_assoc($order_result);

    if ($current_order) {
        // Get order items
        $order_items_sql = "SELECT oi.*, mi.name AS item_name 
                           FROM order_items oi
                           JOIN menu_items mi ON oi.menu_item_id = mi.productID
                           WHERE oi.order_id = '{$current_order['orderID']}'";
        $order_items_result = mysqli_query($conn, $order_items_sql);
        $current_order['items'] = mysqli_fetch_all($order_items_result, MYSQLI_ASSOC);
        
        // Check if feedback exists for this order
        $feedback_sql = "SELECT * FROM feedback WHERE order_id = '{$current_order['orderID']}'";
        $feedback_result = mysqli_query($conn, $feedback_sql);
        $current_order['feedback'] = mysqli_fetch_assoc($feedback_result);
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - University Cafeteria</title>
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">   
</head>
<body>

<?php require_once 'header.php'; ?>


<div class="order-tracking">
    <h2>Track My Order</h2>
    
    <?php if ($current_order): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Order Time</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo htmlspecialchars($current_order['orderID']); ?></td>
                    <td><?php echo number_format($current_order['total_price'], 2); ?> SAR</td>
                    <td id="order-status" data-status="<?php echo strtolower(htmlspecialchars($current_order['status'])); ?>">
    <?php echo htmlspecialchars($current_order['status']); ?>
</td>
                    <td><?php echo htmlspecialchars($current_order['created_at']); ?></td>

                    
                </tr>
                <tr>
                    <td colspan="4">
                        <h3>Order Items:</h3>
                        <table class="order-items-table">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($current_order['items'] as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                        <td><?php echo number_format($item['price'], 2); ?> SAR</td>
                                        <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> SAR</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </td>
                </tr>
                
                <?php if ($current_order['status'] === 'Completed'): ?>
                <tr>
                <td colspan="4">
    <div class="feedback-section">
        <h3><i class="fas fa-comment-dots"></i> Order Feedback</h3>
        <?php if (isset($current_order['feedback'])): ?>
            <div class="rating-stars" title="Rating: <?php echo $current_order['feedback']['rating']; ?>/5">
                <?php 
                $rating = $current_order['feedback']['rating'];
                for ($i = 1; $i <= 5; $i++) {
                    echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                }
                ?>
            </div>
            <?php if (!empty($current_order['feedback']['comments'])): ?>
                <div class="feedback-comments">
                    <p><i class="fas fa-quote-left"></i> <?php echo htmlspecialchars($current_order['feedback']['comments']); ?></p>
                </div>
            <?php endif; ?>
            <p class="feedback-date">
                <i class="far fa-calendar-alt"></i> Submitted on <?php echo date('F j, Y', strtotime($current_order['feedback']['submitted_at'])); ?>
            </p>
        <?php else: ?>
            <p>We value your feedback! Please share your experience with this order.</p>
            <a href="feedback.php?order_id=<?php echo $current_order['orderID']; ?>" class="btn-feedback">
                <i class="fas fa-comment-alt"></i> Submit Feedback
            </a>
        <?php endif; ?>
    </div>
</td>
                        
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>

        <div class="no-orders">
    <p><i class="far fa-folder-open"></i> You don't have any recent orders.</p>
    <p>Visit our <a href="product Listing Page.php"><i class="fas fa-utensils"></i> menu</a> to place an order.</p>
</div>
    <?php endif; ?>
    
    <?php if ($fromProfile): ?>
        <button type="button" class="back-btn" onclick="window.location.href='profile.php'">
            <i class="fas fa-arrow-left"></i> Back to Profile Settings
        </button>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>


</body>
</html>