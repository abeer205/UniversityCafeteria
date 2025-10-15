<?php
require_once "header.php";

$token = $_POST["token"] ?? die(header("Location: forgot-password.php?error=Token missing"));
$token_hash = hash("sha256", $token);

$mysqli = new mysqli("localhost:8889", "root", "root", "cafeteria");
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT * FROM users WHERE reset_token_hash = ?";
$stmt = $mysqli->prepare($sql);
if (!$stmt) die("Prepare failed: " . $mysqli->error);

$stmt->bind_param("s", $token_hash);
if (!$stmt->execute()) die("Execute failed: " . $stmt->error);

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) die(header("Location: forgot-password.php?error=Token not found"));
if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die(header("Location: forgot-password.php?error=Token has expired"));
}

$password = $_POST["password"] ?? die(header("Location: forgot-password.php?error=Password missing"));
$password_confirmation = $_POST["password_confirmation"] ?? die(header("Location: forgot-password.php?error=Confirmation missing"));

if (strlen($password) < 8) die(header("Location: reset-password.php?token=$token&error=Password must be at least 8 characters"));
if (!preg_match("/[a-z]/i", $password)) die(header("Location: reset-password.php?token=$token&error=Password needs at least one letter"));
if (!preg_match("/[0-9]/", $password)) die(header("Location: reset-password.php?token=$token&error=Password needs at least one number"));
if ($password !== $password_confirmation) die(header("Location: reset-password.php?token=$token&error=Passwords don't match"));

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "UPDATE users SET password = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE userID = ?";
$stmt = $mysqli->prepare($sql);
if (!$stmt) die("Prepare failed: " . $mysqli->error);

$stmt->bind_param("si", $password_hash, $user["userID"]);
if (!$stmt->execute()) die("Update failed: " . $stmt->error);

header("Location: login.php?reset=success");
exit;