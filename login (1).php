<?php
session_start(); // بدء الجلسة لتخزين بيانات المستخدم

// إعداد الاتصال بقاعدة البيانات
$conn = new mysqli('localhost', 'root', 'root', 'cafeteria', 8889);

// التحقق من الاتصال بقاعدة البيانات
if ($conn->connect_error) {
    die('Error: Database connection failed ' . $conn->connect_error);
}

// التحقق من إذا كان قد تم تقديم النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $username = trim($_POST['Username']);
    $password = trim($_POST['Password']);

    // التحقق من أن الحقول ليست فارغة
    if (empty($username) || empty($password)) {
        echo "<script>alert('Username or password is required!'); window.location.href='login.php';</script>";
        exit;
    }

    // استخدام استعلام مجهز لمنع حقن SQL
    $stmt = $conn->prepare("SELECT userID, username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // التحقق من وجود المستخدم
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);

            // مقارنة كلمة المرور مباشرة بدون تشفير
            $_SESSION['userID'] = $row['userID'];
            $_SESSION['username'] = $row['username'];

            echo "<script>alert('Login successful! Welcome " . $row['username'] . "'); window.location.href='homepage.php';</script>";
            exit;
        } else {
            echo "<script>alert('Incorrect password. Please try again.'); window.location.href='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('User does not exist. Please register first.'); window.location.href='Registration.php';</script>";
        exit;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/styles.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php require_once 'header.php'; ?>

<!-- Login Form -->
<div class="login-container">
    <legend>Login</legend>
    <form action="login.php" method="POST">
        <table>
            <tr>
                <td><label>Username or Email:</label></td>
                <td><input type="text" name="Username" placeholder="Enter Your Username or Email" required></td>
            </tr>
            <tr>
                <td><label>Password:</label></td>
                <td><input type="password" name="Password" placeholder="Enter Your Password" required></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="submit" value="Login"></td>
            </tr>
            <tr>
                <td colspan="2">
                <button onclick="window.location.href='forgot-password.php'">Forgot password</button>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <p>If you don't have an account, <a href="Registration.php"><button type="button">Register</button></a></p>
                </td>
            </tr>
        </table>
    </form>

    <!-- عرض البيانات المدخلة في جدول -->
    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])): ?>
        <div class="entered-data">
            <h3>Entered Data:</h3>
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <th>Username</th>
                    <th>Password</th>
                </tr>
                <tr>
                    <td><?php echo htmlspecialchars($username); ?></td>
                    <td><?php echo htmlspecialchars($password); ?></td>
                </tr>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let loginForm = document.querySelector("form");

        if (loginForm) {
            loginForm.addEventListener("submit", function (event) {
                let usernameInput = document.querySelector("input[name='Username']").value;

                if (usernameInput) {
                    localStorage.setItem("username", usernameInput); // تخزين اسم المستخدم
                }
            });
        }
    });
</script>

<?php require_once 'footer.php'; ?>


</body>
</html>