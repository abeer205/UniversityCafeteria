<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['userID']; // Get the logged-in user's ID

// Database configuration
$dbHost = 'localhost:8889';
$dbName = 'cafeteria';
$dbUsername = 'root';
$dbPassword = 'root';

// Create connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle quantity update or item deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $productID = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);

        // Check if the quantity exceeds available stock
        $stockCheckSql = "SELECT stock FROM menu_items WHERE productID = $productID";
        $stockResult = $conn->query($stockCheckSql);
        if ($stockResult->num_rows > 0) {
            $stockRow = $stockResult->fetch_assoc();
            $availableStock = $stockRow['stock'];

            if ($quantity > $availableStock) {
                echo json_encode(['status' => 'error', 'message' => 'Quantity exceeds available stock.']);
                exit();
            }
        }

        // Update quantity in the database
        $sql = "UPDATE shopping_cart SET quantity = $quantity WHERE user_id = $userID AND product_id = $productID";
        if ($conn->query($sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Quantity updated successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update quantity.']);
        }
        exit();
    }

    if (isset($_POST['delete_item'])) {
        $productID = intval($_POST['product_id']);

        // Delete item from the database
        $sql = "DELETE FROM shopping_cart WHERE user_id = $userID AND product_id = $productID";
        if ($conn->query($sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Item deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete item.']);
        }
        exit();
    }
}

// Fetch cart items for the logged-in user
$sql = "SELECT m.productID, m.name, m.price, m.image, m.stock, s.quantity 
        FROM shopping_cart s 
        JOIN menu_items m ON s.product_id = m.productID 
        WHERE s.user_id = $userID";
$result = $conn->query($sql);

// Calculate the total price
$total = 0;
$cartItems = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
        $total += $row['price'] * $row['quantity'];
    }
} else {
    $status_message = "Your cart is empty.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="./css/styles.css">
    <!-- Include Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>

<body>

<?php require_once 'header.php'; ?>

<!-- Cart Content -->
<div class="container">
    <h1>Shopping Cart</h1>
    <?php if (!empty($cartItems)): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr data-product-id="<?php echo $item['productID']; ?>">
                        <td><img src="pic/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>"></td>
                        <td><?php echo $item['name']; ?></td>
                        <td>SAR <?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn decrease">-</button>
                                <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>">
                                <button class="quantity-btn increase">+</button>
                            </div>
                        </td>
                        <td class="item-total">SAR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                            <button class="delete-btn" data-product-id="<?php echo $item['productID']; ?>">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align: right;"><strong>Grand Total:</strong></td>
                    <td class="grand-total">SAR <?php echo number_format($total, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Button Container - Only shown when cart has items -->
        <div class="button-container">
            <a href="checkout.php"><button type="button">Proceed to Checkout</button></a>
        </div>
    <?php else: ?>
        <div class="status-message"><?php echo $status_message; ?></div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>


<script>
    // Function to update quantity
    function updateQuantity(productID, quantity) {
        fetch('shopping_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `update_quantity=1&product_id=${productID}&quantity=${quantity}`,
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update the row total
                const row = document.querySelector(`tr[data-product-id="${productID}"]`);
                const price = parseFloat(row.querySelector('td:nth-child(3)').textContent.replace('SAR ', ''));
                const totalCell = row.querySelector('.item-total');
                const newItemTotal = (price * quantity).toFixed(2);
                totalCell.textContent = `SAR ${newItemTotal}`;
                
                // Update the grand total
                updateGrandTotal();
            } else {
                alert(data.message);
                location.reload(); // Reload if there was an error
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Function to calculate and update grand total
    function updateGrandTotal() {
        let grandTotal = 0;
        
        // Loop through all item rows
        document.querySelectorAll('tbody tr').forEach(row => {
            const itemTotal = parseFloat(row.querySelector('.item-total').textContent.replace('SAR ', ''));
            grandTotal += itemTotal;
        });
        
        // Update the grand total display
        document.querySelector('.grand-total').textContent = `SAR ${grandTotal.toFixed(2)}`;
    }

    // Function to delete item
    function deleteItem(productID) {
        if (confirm('Are you sure you want to remove this item from your cart?')) {
            fetch('shopping_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `delete_item=1&product_id=${productID}`,
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload(); // Reload the page to reflect changes
                } else {
                    alert(data.message); // Display error message
                }
            })
            .catch(error => console.error('Error:', error));
        }
    }

    // Event listeners for quantity buttons
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            let quantity = parseInt(input.value);

            if (this.classList.contains('increase')) {
                quantity++;
            } else if (this.classList.contains('decrease')) {
                if (quantity > 1) quantity--;
            }

            input.value = quantity;
            const productID = this.closest('tr').getAttribute('data-product-id');
            updateQuantity(productID, quantity);
        });
    });

    // Event listeners for direct input changes
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const quantity = parseInt(this.value);
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));
            
            if (quantity > max) {
                this.value = max;
                alert(`Maximum available quantity is ${max}`);
                return;
            }
            
            if (quantity < min) {
                this.value = min;
                return;
            }
            
            const productID = this.closest('tr').getAttribute('data-product-id');
            updateQuantity(productID, quantity);
        });
    });

    // Event listeners for delete buttons
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productID = this.getAttribute('data-product-id');
            deleteItem(productID);
        });
    });
</script>

</body>
</html>