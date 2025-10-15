<?php
$page_title = "Reset Password";
require_once "header.php";

$token = $_GET["token"] ?? die(header("Location: forgot-password.php?error=Invalid token"));
$token_hash = hash("sha256", $token);

$mysqli = new mysqli("localhost:8889", "root", "root", "cafeteria");
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM users WHERE reset_token_hash = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user === null) {
    die(header("Location: forgot-password.php?error=Token not found"));
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die(header("Location: forgot-password.php?error=Token has expired"));
}
?>

<div class="auth-form">
    <h1><i class="fas fa-lock"></i> Reset Your Password</h1>
    
    <form method="post" action="process-reset-password.php">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        
        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> New Password:</label>
            <input type="password" id="password" name="password" required 
                   placeholder="At least 8 characters" minlength="8">
            <div class="password-strength"></div>
        </div>
        
        <div class="form-group">
            <label for="password_confirmation"><i class="fas fa-lock"></i> Confirm Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   placeholder="Re-enter your password">
        </div>
        
        <button type="submit" class="btn-submit">
            <i class="fas fa-sync-alt"></i> Reset Password
        </button>
    </form>
</div>

<?php require_once "footer.php"; ?>