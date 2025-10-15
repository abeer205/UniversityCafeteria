<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'loyalty_functions.php';



// ===== TEST MODE TOGGLE =====
$test_mode = false; // Set to FALSE for real processing
// ===========================

echo "<h2>".($test_mode ? "TEST MODE" : "LIVE PROCESSING")." - Historical Orders</h2>";

// Get all completed orders that haven't been awarded points yet
$sql = "SELECT o.orderID, o.user_id, u.username 
        FROM orders o
        JOIN users u ON o.user_id = u.userID
        WHERE o.status = 'Completed' 
        AND o.points_awarded = 0
        ORDER BY o.user_id";

$result = $conn->query($sql);
$total_orders = $result->num_rows;

echo "<p>Found $total_orders orders to process</p>";
echo $test_mode ? "<p style='color:red'>RUNNING IN TEST MODE - NO CHANGES WILL BE SAVED</p>" : "";

while ($order = $result->fetch_assoc()) {
    $order_id = $order['orderID'];
    $user_id = $order['user_id'];
    $username = $order['username'];
    
    // Count items in this order
    $items_sql = "SELECT COUNT(*) as item_count FROM order_items WHERE order_id = ?";
    $items_stmt = $conn->prepare($items_sql);
    $items_stmt->bind_param("i", $order_id);
    $items_stmt->execute();
    $items_result = $items_stmt->get_result();
    $item_count = $items_result->fetch_assoc()['item_count'];
    
    if ($item_count > 0) {
        // ===== TEST MODE LOGIC =====
        if ($test_mode) {
            echo "<p style='color:blue'>[TEST] Would award $item_count points to $username (ID:$user_id) for Order #$order_id</p>";
            continue; // Skip actual processing
        }
        // ===========================
        
        // REAL PROCESSING (only runs if test_mode = false)
        createLoyaltyAccount($user_id);
        
        $update_sql = "UPDATE loyalty_accounts 
                      SET points_balance = points_balance + ? 
                      WHERE user_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ii", $item_count, $user_id);
        $update_stmt->execute();
        
        $trans_sql = "INSERT INTO loyalty_transactions 
                     (loyalty_id, order_id, points_change, transaction_type, notes) 
                     SELECT loyalty_id, ?, ?, 'earn', 'Historical points adjustment' 
                     FROM loyalty_accounts WHERE user_id = ?";
        $trans_stmt = $conn->prepare($trans_sql);
        $trans_stmt->bind_param("iii", $order_id, $item_count, $user_id);
        $trans_stmt->execute();
        
        $mark_sql = "UPDATE orders 
                    SET points_awarded = 1, 
                        loyalty_points_earned = ? 
                    WHERE orderID = ?";
        $mark_stmt = $conn->prepare($mark_sql);
        $mark_stmt->bind_param("ii", $item_count, $order_id);
        $mark_stmt->execute();
        
        echo "<p>Awarded $item_count points to $username (ID:$user_id) for Order #$order_id</p>";
    }
}

// Final summary
echo "<h3>Process Complete</h3>";
echo "<p>Total orders processed: $total_orders</p>";
echo $test_mode ? "<p>This was a test - no actual points were awarded</p>" 
                : "<p>Points have been updated in the database</p>";


