<?php
session_start();
$page_title = "Password Reset";
require_once "header.php";

if (!isset($_SESSION['reset_email'])) {
    die(header("Location: forgot-password.php?error=No email provided"));
}

$email = trim($_SESSION['reset_email']);
unset($_SESSION['reset_email']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die(header("Location: forgot-password.php?error=Invalid email"));
}

$mysqli = new mysqli("localhost:8889", "root", "root", "cafeteria");
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

$check_sql = "SELECT userID FROM users WHERE LOWER(email) = LOWER(?)";
$check_stmt = $mysqli->prepare($check_sql);
$check_stmt->bind_param("s", $email);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows === 0) {
    echo '<div class="message-box message-success">
            If this email is registered, you\'ll receive a password reset link.
          </div>';
    require_once "footer.php";
    exit;
}

$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiry = date("Y-m-d H:i:s", time() + 1800);

$update_sql = "UPDATE users SET reset_token_hash = ?, reset_token_expires_at = ? WHERE LOWER(email) = LOWER(?)";
$update_stmt = $mysqli->prepare($update_sql);
$update_stmt->bind_param("sss", $token_hash, $expiry, $email);
$update_stmt->execute();

$mail = require __DIR__ . "/mailer.php";
$mail->setFrom("appdevtech22@gmail.com", "Cafeteria System");
$mail->addAddress($email);
$mail->Subject = "Password Reset Request";
$reset_url = "http://" . $_SERVER['HTTP_HOST'] . "/University_Cafeteria/reset-password.php?token=$token";

$mail->Body = <<<END
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #29425d;">Password Reset Request</h2>
        <p>We received a request to reset your password. Click the button below to proceed:</p>
        <div style="text-align: center; margin: 25px 0;">
            <a href="$reset_url" style="background-color: #29425d; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; display: inline-block;">
                Reset Password
            </a>
        </div>
        <p>This link will expire in 30 minutes.</p>
        <p>If you didn't request this password reset, please ignore this email.</p>
        <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 0.9em; color: #777;">For security reasons, this email was sent to you because someone (hopefully you) requested a password reset for your account.</p>
    </div>
</body>
</html>
END;

try {
    $mail->send();
    echo '<div class="message-box message-success">
            <i class="fas fa-check-circle"></i> If this email is registered, you\'ll receive a password reset link.
          </div>';
} catch (Exception $e) {
    error_log("Mailer Error: " . $mail->ErrorInfo);
    echo '<div class="message-box message-error">
            <i class="fas fa-exclamation-circle"></i> We encountered an error. Please try again later.
          </div>';
}

require_once "footer.php";