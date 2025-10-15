<?php
session_start(); // بدء الجلسة لتخزين بيانات المستخدم

// إعداد الاتصال بقاعدة البيانات
$conn = new mysqli('localhost', 'root', 'root', 'cafeteria', 8889);

// التحقق من الاتصال بقاعدة البيانات
if ($conn->connect_error) {
    die('Error: Database connection failed ' . $conn->connect_error);
}

function updateLoyaltyPoints($order_id, $user_id) {
    global $conn;
        // Debug connection
        if (!$conn) {
            die("Database connection failed in loyalty functions");
        }
    
    // Check if points were already awarded for this order
    $check_sql = "SELECT points_awarded FROM orders WHERE orderID = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $order_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $order = $result->fetch_assoc();
    
    if ($order['points_awarded']) {
        return; // Points already awarded for this order
    }
    
    // Get total quantity of items in order (CHANGED FROM COUNT TO SUM)
    $items_sql = "SELECT SUM(quantity) as total_quantity FROM order_items WHERE order_id = ?";
    $items_stmt = $conn->prepare($items_sql);
    $items_stmt->bind_param("i", $order_id);
    $items_stmt->execute();
    $items_result = $items_stmt->get_result();
    $items_data = $items_result->fetch_assoc();
    $total_quantity = $items_data['total_quantity'];
    
    if ($total_quantity == 0) {
        return; // No items in order
    }
    
    // Check if user has a loyalty account
    $loyalty_sql = "SELECT * FROM loyalty_accounts WHERE user_id = ?";
    $loyalty_stmt = $conn->prepare($loyalty_sql);
    $loyalty_stmt->bind_param("i", $user_id);
    $loyalty_stmt->execute();
    $loyalty_result = $loyalty_stmt->get_result();
    
    if ($loyalty_result->num_rows == 0) {
        // Create loyalty account if doesn't exist
        $create_sql = "INSERT INTO loyalty_accounts (user_id, points_balance) VALUES (?, 0)";
        $create_stmt = $conn->prepare($create_sql);
        $create_stmt->bind_param("i", $user_id);
        $create_stmt->execute();
        $loyalty_id = $create_stmt->insert_id;
    } else {
        $loyalty_data = $loyalty_result->fetch_assoc();
        $loyalty_id = $loyalty_data['loyalty_id'];
    }
    
    // Add points to account
    $update_sql = "UPDATE loyalty_accounts SET points_balance = points_balance + ? WHERE loyalty_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ii", $total_quantity, $loyalty_id);
    $update_stmt->execute();
    
    // Record the transaction
    $trans_sql = "INSERT INTO loyalty_transactions (loyalty_id, order_id, points_change, transaction_type, notes) 
                 VALUES (?, ?, ?, 'earn', 'Points earned from order')";
    $trans_stmt = $conn->prepare($trans_sql);
    $trans_stmt->bind_param("iii", $loyalty_id, $order_id, $total_quantity);
    $trans_stmt->execute();
    
    // Update order to mark points as awarded
    $order_update_sql = "UPDATE orders SET points_awarded = 1, loyalty_points_earned = ? WHERE orderID = ?";
    $order_update_stmt = $conn->prepare($order_update_sql);
    $order_update_stmt->bind_param("ii", $total_quantity, $order_id);
    $order_update_stmt->execute();
}

/** */
function applyLoyaltyDiscount($user_id, $order_id) {
    global $conn;
    
    // Check if user has enough points
    $points_sql = "SELECT points_balance FROM loyalty_accounts WHERE user_id = ?";
    $points_stmt = $conn->prepare($points_sql);
    $points_stmt->bind_param("i", $user_id);
    $points_stmt->execute();
    $points_result = $points_stmt->get_result();
    
    if ($points_result->num_rows == 0) {
        return false; // No loyalty account
    }
    
    $points_data = $points_result->fetch_assoc();
    $points_balance = $points_data['points_balance'];
    
    if ($points_balance < 15) {
        return false; // Not enough points
    }
    
    // Get order total before discount
    $order_sql = "SELECT total_price FROM orders WHERE orderID = ?";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("i", $order_id);
    $order_stmt->execute();
    $order_result = $order_stmt->get_result();
    $order_data = $order_result->fetch_assoc();
    $order_total = $order_data['total_price'];
    
    // Calculate discount (15%)
    $discount = $order_total * 0.15;
    $new_total = $order_total - $discount;
    
    // Deduct points (15 points)
    $deduct_sql = "UPDATE loyalty_accounts SET points_balance = points_balance - 15 WHERE user_id = ?";
    $deduct_stmt = $conn->prepare($deduct_sql);
    $deduct_stmt->bind_param("i", $user_id);
    $deduct_stmt->execute();
    
    // Record the transaction
    $loyalty_id_sql = "SELECT loyalty_id FROM loyalty_accounts WHERE user_id = ?";
    $loyalty_id_stmt = $conn->prepare($loyalty_id_sql);
    $loyalty_id_stmt->bind_param("i", $user_id);
    $loyalty_id_stmt->execute();
    $loyalty_id_result = $loyalty_id_stmt->get_result();
    $loyalty_id_data = $loyalty_id_result->fetch_assoc();
    $loyalty_id = $loyalty_id_data['loyalty_id'];
    
    $trans_sql = "INSERT INTO loyalty_transactions (loyalty_id, order_id, points_change, transaction_type, notes) 
                 VALUES (?, ?, -15, 'redeem', 'Points redeemed for 15% discount')";
    $trans_stmt = $conn->prepare($trans_sql);
    $trans_stmt->bind_param("ii", $loyalty_id, $order_id);
    $trans_stmt->execute();
    
    // Update order with discount
    $update_order_sql = "UPDATE orders SET discount_applied = ?, total_price = ?, loyalty_points_redeemed = 15 WHERE orderID = ?";
    $update_order_stmt = $conn->prepare($update_order_sql);
    $update_order_stmt->bind_param("ddi", $discount, $new_total, $order_id);
    $update_order_stmt->execute();
    
    // Update payment with discount
    $update_payment_sql = "UPDATE payments SET amount = ?, loyalty_discount = ? WHERE order_id = ?";
    $update_payment_stmt = $conn->prepare($update_payment_sql);
    $update_payment_stmt->bind_param("ddi", $new_total, $discount, $order_id);
    $update_payment_stmt->execute();
    
    return true;
}

/** */

function getUserLoyaltyPoints($userID) {
    global $conn;
    
    // First ensure account exists
    createLoyaltyAccount($userID);
    
    $sql = "SELECT points_balance FROM loyalty_accounts WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userID);
    
    if (!$stmt->execute()) {
        error_log("Error getting points: ".$stmt->error);
        return 0;
    }
    
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['points_balance'];
    }
    
    return 0;
}


function createLoyaltyAccount($userID) {
    global $conn;
    
    // Check if account already exists
    $check_sql = "SELECT loyalty_id FROM loyalty_accounts WHERE user_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $userID);
    $check_stmt->execute();
    
    if ($check_stmt->get_result()->num_rows == 0) {
        // Create new account
        $insert_sql = "INSERT INTO loyalty_accounts (user_id, points_balance) VALUES (?, 0)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("i", $userID);
        
        if ($insert_stmt->execute()) {
            error_log("Created loyalty account for user: $userID");
            return $conn->insert_id;
        } else {
            error_log("Failed to create loyalty account: ".$conn->error);
            return false;
        }
    }
    return true;
}