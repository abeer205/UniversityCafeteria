<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['userID']; // Get the logged-in user's ID

// Database connection
$conn = new mysqli('localhost', 'root', 'root', 'cafeteria', 8889);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Include loyalty functions
require_once 'loyalty_functions.php';

// Retrieve cart items for the logged-in user
$sql = "SELECT m.productID, m.name, m.price, s.quantity 
        FROM shopping_cart s 
        JOIN menu_items m ON s.product_id = m.productID 
        WHERE s.user_id = $userID";
$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving cart items: " . $conn->error);
}

$total = 0;
$cartItems = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
} else {
    die("Your cart is empty.");
}

// Check for loyalty discount application
if (isset($_POST['apply_discount'])) {
    $points = getUserLoyaltyPoints($userID);
    if ($points >= 15) {
        $discount = $total * 0.15;
        $total -= $discount;
        $_SESSION['discount_applied'] = true;
    }
}

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment-method'])) {
    $paymentMethod = $_POST['payment-method'];

    // Insert the order
    $orderSql = "INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Processing')";
    $stmt = $conn->prepare($orderSql);
    $stmt->bind_param("id", $userID, $total);
    if (!$stmt->execute()) {
        die("Error inserting order: " . $stmt->error);
    }
    $orderID = $stmt->insert_id;

    // Insert order items
    foreach ($cartItems as $item) {
        $itemSql = "INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($itemSql);
        $stmt->bind_param("iiid", $orderID, $item['productID'], $item['quantity'], $item['price']);
        $stmt->execute();
    }

    // Process payment
    if ($paymentMethod === 'Credit Card') {
        $cardNumber = $_POST['credit-card-number'];
        $expiryDate = $_POST['credit-card-expiry'];
        $cvc = $_POST['credit-card-cvc'];
        
        $paymentSql = "INSERT INTO payments (order_id, amount, payment_method, card_number, expiry_date, cvc) 
                      VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($paymentSql);
        $stmt->bind_param("idssss", $orderID, $total, $paymentMethod, $cardNumber, $expiryDate, $cvc);
    } else {
        $paymentSql = "INSERT INTO payments (order_id, amount, payment_method) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($paymentSql);
        $stmt->bind_param("ids", $orderID, $total, $paymentMethod);
    }
    $stmt->execute();

    // Apply loyalty points if discount was used
    if (isset($_SESSION['discount_applied'])) {
        applyLoyaltyDiscount($userID, $orderID);
        unset($_SESSION['discount_applied']);
    }
    
    // Award points for the order (1 point per item)
    updateLoyaltyPoints($orderID, $userID);

    // Clear cart
    $conn->query("DELETE FROM shopping_cart WHERE user_id = $userID");

    // Redirect to order tracking
    header("Location: track_order.php?orderID=$orderID");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php require_once 'header.php'; ?>


<div class="payment-container">
        <div class="payment-header">
            <button class="back-btn" onclick="window.history.back()">←</button>
            <h2>Payment</h2>
        </div>

        <!-- Loyalty Points Section -->
        <div class="loyalty-section">
            <div class="points-display">
                Your points: <?php echo getUserLoyaltyPoints($userID); ?>
            </div>
            
            <?php if (getUserLoyaltyPoints($userID) >= 15 && !isset($_SESSION['discount_applied'])): ?>
                <form method="post">
                    <button type="submit" name="apply_discount" class="btn-discount">
                        Apply 15% Discount (15 points)
                    </button>
                </form>
            <?php elseif (isset($_SESSION['discount_applied'])): ?>
                <div class="discount-applied">15% discount applied!</div>
            <?php endif; ?>
        </div>

        <!-- Cart Items -->
        <div class="cart-items">
            <?php foreach ($cartItems as $item): ?>
                <div class="cart-item">
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <p>Price: SAR <?= number_format($item['price'], 2) ?></p>
                    <p>Quantity: <?= $item['quantity'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Order Summary -->
        <div class="cart-summary">
            <p>Total: <span class="cart-total">SAR <?= number_format($total, 2) ?></span></p>
        </div>

        <!-- Payment Form -->
        <form method="POST" onsubmit="return validateForm();">
            <div class="payment-method">
                <label for="payment-method">Select Payment Method</label>
                <select id="payment-method" name="payment-method" required>
                    <option value="Cash">Cash</option>
                    <option value="Credit Card">Credit Card</option>
                </select>
            </div>

            <div class="credit-card-details" style="display: none;">
                <label for="credit-card-number">Card Number</label>
                <input type="text" id="credit-card-number" name="credit-card-number" placeholder="Enter card number">
                <label for="credit-card-expiry">Expiry Date</label>
                <input type="text" id="credit-card-expiry" name="credit-card-expiry" placeholder="MM/YY">
                <label for="credit-card-cvc">CVC</label>
                <input type="text" id="credit-card-cvc" name="credit-card-cvc" placeholder="Enter CVC">
            </div>

            <button type="submit" class="checkout-btn">Complete Payment</button>
        </form>
    </div>


    <?php require_once 'footer.php'; ?>

        <script>
        // Show/hide credit card fields
        document.getElementById('payment-method').addEventListener('change', function() {
            const cardDetails = document.querySelector('.credit-card-details');
            cardDetails.style.display = this.value === 'Credit Card' ? 'block' : 'none';
        });

        // Form validation
        function validateForm() {
            if (document.getElementById('payment-method').value === 'Credit Card') {
                const cardNumber = document.getElementById('credit-card-number').value;
                const expiry = document.getElementById('credit-card-expiry').value;
                const cvc = document.getElementById('credit-card-cvc').value;
                
                if (!cardNumber || !expiry || !cvc) {
                    alert('Please fill in all credit card details');
                    return false;
                }
            }
            return true;
        }
    </script>
</body>
</html>

    <div class="copyright-footer">
        <p>&copy; 2025 University Cafeteria - All rights reserved</p>
    </div>
</body>

</html>