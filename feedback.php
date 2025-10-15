<?php
// feedback.php
session_start();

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

$feedbackSubmitted = false;
$error = '';

// Process feedback form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);
    
    // Validate the order belongs to the user
    $validate_sql = "SELECT orderID FROM orders WHERE orderID = '$order_id' AND user_id = '$userID'";
    $validate_result = mysqli_query($conn, $validate_sql);
    
    if (mysqli_num_rows($validate_result) > 0) {
        // Insert feedback
        $insert_sql = "INSERT INTO feedback (order_id, user_id, rating, comments) 
                      VALUES ('$order_id', '$userID', '$rating', '$comments')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $feedbackSubmitted = true;
        } else {
            $error = "Error submitting feedback: " . mysqli_error($conn);
        }
    } else {
        $error = "Invalid order or you don't have permission to submit feedback for this order.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Feedback - University Cafeteria</title>
    <link rel="stylesheet" href="./css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php require_once 'header.php'; ?>

<div class="feedback-container">
    <?php if ($feedbackSubmitted): ?>
        <div class="success-message">
            <h2><i class="fas fa-check-circle"></i> Thank You for Your Feedback!</h2>
            <p>Your feedback has been submitted successfully. We appreciate your time and will use your comments to improve our service.</p>
            <a href="track_order.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Order Tracking</a>
        </div>
    <?php elseif (!empty($error)): ?>
        <div class="error-message">
            <h2><i class="fas fa-exclamation-circle"></i> Error</h2>
            <p><?php echo htmlspecialchars($error); ?></p>
            <a href="track_order.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Order Tracking</a>
        </div>
    <?php else: ?>
        <h2>Order Feedback</h2>
        <p>We value your opinion! Please share your experience with your recent order.</p>
        
        <form class="feedback-form" method="POST" action="feedback.php">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($_GET['order_id']); ?>">
            
            <div class="form-group">
                <label>How would you rate your experience?</label>
                <div class="rating-stars">
                    <input type="radio" id="star5" name="rating" value="5" required>
                    <label for="star5" title="Excellent"><i class="fas fa-star"></i></label>
                    
                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4" title="Very Good"><i class="fas fa-star"></i></label>
                    
                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3" title="Good"><i class="fas fa-star"></i></label>
                    
                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2" title="Fair"><i class="fas fa-star"></i></label>
                    
                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1" title="Poor"><i class="fas fa-star"></i></label>
                </div>
            </div>
            
            <div class="form-group">
                <label for="comments">Additional Comments:</label>
                <textarea name="comments" id="comments" placeholder="Tell us about your experience... What did you like? What can we improve?"></textarea>
            </div>
            
            <div class="form-group text-center">
                <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Submit Feedback</button>
                <a href="track_order.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>


</body>
</html>