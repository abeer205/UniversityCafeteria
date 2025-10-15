<?php
require_once 'config.php';
require_once 'loyalty_functions.php';

// Get all users without loyalty accounts
$sql = "SELECT userID FROM users WHERE userID NOT IN (SELECT user_id FROM loyalty_accounts)";
$result = $conn->query($sql);

echo "<h2>Creating Missing Loyalty Accounts</h2>";
echo "<p>Found ".$result->num_rows." users without accounts</p>";

while ($user = $result->fetch_assoc()) {
    $userID = $user['userID'];
    if (createLoyaltyAccount($userID)) {
        echo "<p>Created account for user $userID</p>";
    } else {
        echo "<p style='color:red'>Failed to create account for user $userID</p>";
    }
}

echo "<h3>Verification</h3>";
$check = $conn->query("SELECT COUNT(*) as total FROM loyalty_accounts");
echo "Total loyalty accounts now: ".$check->fetch_assoc()['total'];