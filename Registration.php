<?php
session_start();

// Database configuration
$dbHost = 'localhost:8889';
$dbName = 'cafeteria';
$dbUsername = 'root';
$dbPassword = 'root';

// Create connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$errorMessages = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $username = trim($_POST['User_Name']);
    $email = trim($_POST['Email']);
    $password = trim($_POST['Password']);

    // Validate inputs
    if (empty($username)) {
        $errorMessages['username'] = 'Username is required.';
    }
    if (empty($email)) {
        $errorMessages['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessages['email'] = 'Invalid email format.';
    }
    if (empty($password)) {
        $errorMessages['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errorMessages['password'] = 'Password must be at least 6 characters long.';
    }

    // If no validation errors, proceed with registration
    if (empty($errorMessages)) {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert the user into the database
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $hashedPassword);

        if ($stmt->execute()) {
            // Registration successful
            $_SESSION['userID'] = $stmt->insert_id; // Store the user ID in the session
            $_SESSION['username'] = $username; // Store the username in the session

            // Redirect to homepage.php
            header("Location: homepage.php");
            exit();
        } else {
            $errorMessages['database'] = 'Error: ' . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>
    <link rel="stylesheet" href="./css/styles.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php require_once 'header.php'; ?>

<!-- Registration Form -->
<div class="registration-form-container">
    <h2 class="registration-title">Register</h2>
    <form class="registration-form" action="Registration.php" method="POST" onsubmit="return validateForm();">
        <div class="registration-input-group">
            <label class="registration-label" for="User_Name">Username:</label>
            <input class="registration-input" type="text" name="User_Name" id="User_Name" placeholder="Enter your username" value="<?php echo isset($_POST['User_Name']) ? htmlspecialchars($_POST['User_Name']) : ''; ?>">
            <div id="username-error" class="registration-error-message <?php echo isset($errorMessages['username']) ? 'show' : ''; ?>">
                <?php echo isset($errorMessages['username']) ? $errorMessages['username'] : ''; ?>
            </div>
        </div>
        
        <div class="registration-input-group">
            <label class="registration-label" for="Email">Email:</label>
            <input class="registration-input" type="email" name="Email" id="Email" placeholder="Enter your email address" value="<?php echo isset($_POST['Email']) ? htmlspecialchars($_POST['Email']) : ''; ?>">
            <div id="email-error" class="registration-error-message <?php echo isset($errorMessages['email']) ? 'show' : ''; ?>">
                <?php echo isset($errorMessages['email']) ? $errorMessages['email'] : ''; ?>
            </div>
        </div>
        
        <div class="registration-input-group">
            <label class="registration-label" for="Password">Password:</label>
            <input class="registration-input" type="password" name="Password" id="Password" placeholder="Create a strong password">
            <div id="password-error" class="registration-error-message <?php echo isset($errorMessages['password']) ? 'show' : ''; ?>">
                <?php echo isset($errorMessages['password']) ? $errorMessages['password'] : ''; ?>
            </div>
        </div>
        
        <input type="submit" name="submit" value="Register" class="registration-submit-btn">
    </form>

    <!-- Back to Home Link -->
    <div class="registration-back-link">
        <a href="homepage.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>
</div>

<?php require_once 'footer.php'; ?>


<script>
    function validateForm() {
        let isValid = true;
        
        // Clear any previous error messages
        document.querySelectorAll('.registration-error-message').forEach(el => {
            el.innerHTML = '';
            el.classList.remove('show');
        });

        // Username validation
        let username = document.getElementById('User_Name').value;
        if (username.trim() === '') {
            document.getElementById('username-error').innerHTML = 'Username is required.';
            document.getElementById('username-error').classList.add('show');
            isValid = false;
        }

        // Email validation
        let email = document.getElementById('Email').value;
        let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if (email.trim() === '') {
            document.getElementById('email-error').innerHTML = 'Email is required.';
            document.getElementById('email-error').classList.add('show');
            isValid = false;
        } else if (!emailPattern.test(email)) {
            document.getElementById('email-error').innerHTML = 'Invalid email format.';
            document.getElementById('email-error').classList.add('show');
            isValid = false;
        }

        // Password validation
        let password = document.getElementById('Password').value;
        if (password.trim() === '') {
            document.getElementById('password-error').innerHTML = 'Password is required.';
            document.getElementById('password-error').classList.add('show');
            isValid = false;
        } else if (password.length < 6) {
            document.getElementById('password-error').innerHTML = 'Password must be at least 6 characters long.';
            document.getElementById('password-error').classList.add('show');
            isValid = false;
        }

        return isValid;
    }
</script>
</body>
</html>