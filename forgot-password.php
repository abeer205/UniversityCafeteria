<?php
$page_title = "Forgot Password";
require_once "header.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
    if (!$email) {
        echo '<div class="message-box message-error">Please enter a valid email address.</div>';
    } else {
        $_SESSION['reset_email'] = $email;
        header("Location: send-password-reset.php");
        exit;
    }
}
?>

<div class="auth-form">
    <h1><i class="fas fa-key"></i> Forgot Password</h1>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="message-box message-error">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="forgot-password.php">
        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email Address:</label>
            <input type="email" id="email" name="email" required placeholder="Enter your email">
        </div>
        
        <button type="submit" class="btn-submit">
            <i class="fas fa-paper-plane"></i> Send Reset Link
        </button>
        
        <div class="auth-links">
            <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
        </div>
    </form>
</div>

<?php require_once "footer.php"; ?>