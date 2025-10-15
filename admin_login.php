<?php
session_start();

// Check if admin is already logged in
if (isset($_SESSION['adminID'])) {
    header("Location: admin_dashboard.php");
    exit();
}

// Database connection
$conn = mysqli_connect('localhost', 'root', 'root', 'cafeteria', 8889);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $admin['password'])) {
            $_SESSION['adminID'] = $admin['adminID'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - University Cafeteria</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="logo">
            <a href="admin_dashboard.php"><img src="../pic/logo.jpg" alt="Cafeteria Logo" width="80"></a>
        </div>
        <h1>University Cafeteria</h1>
        <p>Administrator Portal</p>
    </header>

    <main class="admin-container">
        <div class="login-card">
            <h2><i class="fas fa-lock"></i> Admin Login</h2>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" class="login-form">
                <div class="form-group">
                    <label for="username"><i class="fas fa-user"></i> Username</label>
                    <input type="text" id="username" name="username" required placeholder="Enter your username">
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
        </div>
    </main>

    <footer>
        <div class="copyright-footer">
            <p>&copy; 2025 University Cafeteria - All rights reserved</p>
        </div>
    </footer>
</body>
</html>