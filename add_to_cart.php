<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['userID'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

// Check if the product ID is provided
if (!isset($_GET['product_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Product ID is missing']);
    exit();
}

$productId = intval($_GET['product_id']); // Ensure the product ID is an integer

// Database configuration
$dbHost = 'localhost:8889';
$dbName = 'cafeteria';
$dbUsername = 'root';
$dbPassword = 'root';

// Create connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit();
}

// Check if the product exists
$sql = "SELECT * FROM menu_items WHERE productID = $productId";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Product not found']);
    exit();
}

// Add the product to the cart
$userId = $_SESSION['userID'];

// Check if the product is already in the cart
$sql = "SELECT * FROM shopping_cart WHERE user_id = $userId AND product_id = $productId";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // If the product is already in the cart, update the quantity
    $sql = "UPDATE shopping_cart SET quantity = quantity + 1 WHERE user_id = $userId AND product_id = $productId";
} else {
    // If the product is not in the cart, insert it
    $sql = "INSERT INTO shopping_cart (user_id, product_id, quantity) VALUES ($userId, $productId, 1)";
}

if ($conn->query($sql) === TRUE) {
    echo json_encode(['status' => 'success', 'message' => 'Product added to cart']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error adding product to cart: ' . $conn->error]);
}

$conn->close();
?>