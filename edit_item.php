<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['adminID'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = mysqli_connect('localhost', 'root', 'root', 'cafeteria', 8889);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get item details
$productID = $_GET['id'];
$item_sql = "SELECT * FROM menu_items WHERE productID='$productID'";
$item_result = mysqli_query($conn, $item_sql);
$item = mysqli_fetch_assoc($item_result);

// Handle form submission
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
    
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - University Cafeteria</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="admin_dashboard.php"><img src="../pic/logo.jpg" alt="Cafeteria Logo" width="120"></a>
    </div>
    <h1>Edit Menu Item</h1>
    <div class="nav-container">
        <nav>
            <table>
                <tr>
                    <td><a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></td>
                </tr>
            </table>
        </nav>
    </div>
</header>

<div class="admin-container">
    <div class="edit-item-form">
        <form method="post">
            <input type="hidden" name="product_id" value="<?php echo $item['productID']; ?>">
            
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" required><?php echo htmlspecialchars($item['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Category:</label>
                <select name="category" required>
                    <option value="drinks" <?php echo $item['category'] == 'drinks' ? 'selected' : ''; ?>>Drinks</option>
                    <option value="desserts" <?php echo $item['category'] == 'desserts' ? 'selected' : ''; ?>>Desserts</option>
                    <option value="meals" <?php echo $item['category'] == 'meals' ? 'selected' : ''; ?>>Meals</option>
                    <option value="snacks" <?php echo $item['category'] == 'snacks' ? 'selected' : ''; ?>>Snacks</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Stock:</label>
                <input type="number" name="stock" value="<?php echo $item['stock']; ?>" required>
            </div>
            
            <button type="submit" name="update_item">Update Item</button>
        </form>
    </div>
</div>

<footer>
    <div class="copyright-footer">
        <p>&copy; 2025 University Cafeteria - All rights reserved</p>
    </div>
</footer>
</body>
</html>
<?php mysqli_close($conn); ?>