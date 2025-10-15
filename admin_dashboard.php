<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['adminID'])) {
    header("Location: admin_login.php");
    exit();
}

// Database connection
$conn = mysqli_connect('localhost', 'root', 'root', 'cafeteria', 8889);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Success message handling
$success_message = '';
if (isset($_GET['success'])) {
    $success_message = '<div class="success-message">Item added successfully!</div>';
}

// Handle status update with strict progression
if (isset($_POST['update_status'])) {
    $orderID = $_POST['order_id'];
    $newStatus = $_POST['status'];
    
    // Fetch current status
    $currentStatusQuery = "SELECT status FROM orders WHERE orderID='$orderID'";
    $currentStatusResult = mysqli_query($conn, $currentStatusQuery);
    $currentStatus = mysqli_fetch_assoc($currentStatusResult)['status'];
    
    // Define allowed status transitions
    $allowedTransitions = [
        'Processing' => ['Preparing'],
        'Preparing' => ['Ready'],
        'Ready' => ['Completed']
    ];
    
    // Validate transition
    if (isset($allowedTransitions[$currentStatus]) && 
        in_array($newStatus, $allowedTransitions[$currentStatus])) {
        $update_sql = "UPDATE orders SET status='$newStatus' WHERE orderID='$orderID'";
        mysqli_query($conn, $update_sql);
        $success_message = '<div class="success-message">Status updated to '.$newStatus.'!</div>';
    } else {
        $allowedNext = implode(" or ", $allowedTransitions[$currentStatus]);
        $error_message = '<div class="error-message">Invalid status change. Allowed next step: '.$allowedNext.'</div>';
    }
}

// Handle item management
if (isset($_POST['add_item'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = intval($_POST['stock']);
    
    // Default image if none uploaded
    $image_name = 'default.jpg';
    
    // Handle file upload if exists
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image_name = basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        
        // Move the uploaded file
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    $sql = "INSERT INTO menu_items (name, description, price, category, stock, image) 
            VALUES ('$name', '$description', $price, '$category', $stock, '$image_name')";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?success=1");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
}

if (isset($_POST['update_item'])) {
    $productID = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    
    $update_sql = "UPDATE menu_items SET 
                  name='$name', 
                  description='$description', 
                  price='$price', 
                  category='$category', 
                  stock='$stock' 
                  WHERE productID='$productID'";
    mysqli_query($conn, $update_sql);
}

if (isset($_GET['delete_item'])) {
    $productID = $_GET['delete_item'];
    $delete_sql = "DELETE FROM menu_items WHERE productID='$productID'";
    mysqli_query($conn, $delete_sql);
}

// Get all orders
$orders_sql = "SELECT * FROM orders ORDER BY created_at DESC";
$orders_result = mysqli_query($conn, $orders_sql);

// Get all menu items
$items_sql = "SELECT * FROM menu_items";
$items_result = mysqli_query($conn, $items_sql);

// Get all feedback with user and order details
$feedback_sql = "SELECT f.*, u.username, o.total_price 
                FROM feedback f
                JOIN users u ON f.user_id = u.userID
                JOIN orders o ON f.order_id = o.orderID
                ORDER BY f.submitted_at DESC";
$feedback_result = mysqli_query($conn, $feedback_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - University Cafeteria</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
<header>
    <div class="logo">
        <a href="admin_dashboard.php"><img src="../pic/logo.jpg" alt="Cafeteria Logo" width="120"></a>
    </div>
    <div class="header-content">
        <h1>Admin Dashboard</h1>
        <p>Manage orders, menu items, and feedback</p>
    </div>
    <div class="nav-container">
        <nav>
            <table>
                <tr>
                    <td><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></td>
                    <td><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></td>
                </tr>
            </table>
        </nav>
    </div>
</header>


<div class="admin-container">
    <?php 
    if (isset($success_message)) echo $success_message;
    if (isset($error_message)) echo $error_message;
    ?>
    
    <!-- Navigation Tabs -->
    <div class="admin-tabs">
        <div class="admin-tab active" onclick="showSection('orders-section')">Orders</div>
        <div class="admin-tab" onclick="showSection('menu-section')">Menu Items</div>
        <div class="admin-tab" onclick="showSection('feedback-section')">Customer Feedback</div>
    </div>
    
    <!-- Orders Management -->
    <div id="orders-section" class="admin-section active">
        <h2><i class="fas fa-clipboard-list"></i> Orders Management</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Order Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                    <tr>
                        <td><?php echo $order['orderID']; ?></td>
                        <td><?php echo $order['user_id']; ?></td>
                        <td><?php echo number_format($order['total_price'], 2); ?> SAR</td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="order_id" value="<?php echo $order['orderID']; ?>">
                                <select name="status">
                                    <option value="Processing" <?php echo $order['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Preparing" <?php echo $order['status'] == 'Preparing' ? 'selected' : ''; ?>>Preparing</option>
                                    <option value="Ready" <?php echo $order['status'] == 'Ready' ? 'selected' : ''; ?>>Ready</option>
                                    <option value="Completed" <?php echo $order['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                </select>
                                <button type="submit" name="update_status">Update</button>
                            </form>
                        </td>
                        <td><?php echo $order['created_at']; ?></td>
                        <td>
                            <a href="order_details.php?order_id=<?php echo $order['orderID']; ?>">View Details</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Menu Items Management -->
    <div id="menu-section" class="admin-section">
        <h2><i class="fas fa-utensils"></i> Menu Items Management</h2>
        
        <!-- Add New Item Form -->
        <div class="add-item-form">
            <h3>Add New Item</h3>
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Price:</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Category:</label>
                    <select name="category" required>
                        <option value="drinks">Drinks</option>
                        <option value="desserts">Desserts</option>
                        <option value="meals">Meals</option>
                        <option value="snacks">Snacks</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Stock:</label>
                    <input type="number" name="stock" required>
                </div>
                <div class="form-group">
                    <label>Image:</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <button type="submit" name="add_item">Add Item</button>
            </form>
        </div>

        <!-- Items List -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Re-fetch items to ensure we have the latest data
                $items_result = mysqli_query($conn, $items_sql);
                
                while ($item = mysqli_fetch_assoc($items_result)): 
                    // Fix for previously added items - check if image exists
                    $image_path = "../pic/" . $item['image'];
                    $image_display = (file_exists($image_path)) ? $image_path : "../pic/default.jpg";
                    ?>
                    <tr>
                        <td><?php echo $item['productID']; ?></td>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['description']; ?></td>
                        <td><?php echo number_format($item['price'], 2); ?> SAR</td>
                        <td><?php echo ucfirst($item['category']); ?></td>
                        <td><?php echo $item['stock']; ?></td>
                        <td>
                            <img src="<?php echo $image_display; ?>" class="item-image" alt="<?php echo $item['name']; ?>">
                        </td>
                        <td>
                            <a href="edit_item.php?id=<?php echo $item['productID']; ?>">Edit</a> | 
                            <a href="admin_dashboard.php?delete_item=<?php echo $item['productID']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Feedback Management -->
    <div id="feedback-section" class="admin-section">
        <h2><i class="fas fa-comments"></i> Customer Feedback</h2>
        
        <?php if (mysqli_num_rows($feedback_result) > 0): ?>
            <div class="feedback-container">
                <?php while ($feedback = mysqli_fetch_assoc($feedback_result)): ?>
                    <div class="feedback-item">
                        <div class="feedback-header">
                            <div class="feedback-rating">
                                <?php 
                                $rating = $feedback['rating'];
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                }
                                ?>
                            </div>
                            <div class="feedback-meta">
                                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($feedback['username']); ?></span>
                                <span><i class="fas fa-receipt"></i> Order #<?php echo $feedback['order_id']; ?></span>
                                <span><i class="fas fa-money-bill-wave"></i> <?php echo number_format($feedback['total_price'], 2); ?> SAR</span>
                            </div>
                        </div>
                        
                        <?php if (!empty($feedback['comments'])): ?>
                            <div class="feedback-comments">
                                <p><?php echo htmlspecialchars($feedback['comments']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="feedback-meta">
                            <span><i class="fas fa-clock"></i> <?php echo date('F j, Y g:i a', strtotime($feedback['submitted_at'])); ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-feedback">
                <p><i class="fas fa-info-circle"></i> No customer feedback available yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer>
    <div class="copyright-footer">
        <p>&copy; 2025 University Cafeteria - All rights reserved</p>
    </div>
</footer>

<script>
    // Tab navigation functionality
    function showSection(sectionId) {
        // Hide all sections
        document.querySelectorAll('.admin-section').forEach(section => {
            section.classList.remove('active');
        });
        
        // Deactivate all tabs
        document.querySelectorAll('.admin-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show selected section
        document.getElementById(sectionId).classList.add('active');
        
        // Activate clicked tab
        event.currentTarget.classList.add('active');
    }
</script>

<script>
// Show loading spinner during page transitions
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', function() {
            document.getElementById('loading').style.display = 'flex';
        });
    });
    
    // Auto-hide messages after 5 seconds
    setTimeout(() => {
        const messages = document.querySelectorAll('.success-message, .error-message');
        messages.forEach(msg => {
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        });
    }, 5000);
});
</script>

</body>
</html>
<?php mysqli_close($conn); ?>