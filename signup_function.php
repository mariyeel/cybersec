<?php
session_start();

require_once "database.php";
require_once "config.php";

$message = "";
$isSuccess = false;

function getPasswordValidationErrors($password)
{
    $errors = [];

    if (strlen($password) < 12) {
        $errors[] = "Password must be at least 12 characters long.";
    }

    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter.";
    }

    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter.";
    }

    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number.";
    }

    if (!preg_match('/[!@#$%^&*(),.?":{}|<>+=_]/', $password)) {
        $errors[] = "Password must contain at least one symbol.";
    }

    return $errors;
}

function redirectBackToSignup($errors, $username)
{
    $_SESSION['signup_errors'] = $errors;
    $_SESSION['signup_old'] = ['username' => $username];

    header("Location: signup_page.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup_page.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$errors = [];

if ($username === '') {
    $errors[] = "Username is required.";
}

if ($password === '') {
    $errors[] = "Password is required.";
}

if ($confirmPassword === '') {
    $errors[] = "Confirm password is required.";
}

if ($password !== '' && $confirmPassword !== '' && $password !== $confirmPassword) {
    $errors[] = "Passwords do not match.";
}

if ($password !== '') {
    $errors = array_merge($errors, getPasswordValidationErrors($password));
}

if (!empty($errors)) {
    $conn->close();
    redirectBackToSignup($errors, $username);
}

$checkSql = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($checkSql);

if (!$stmt) {
    $message = "Signup failed. Please try again.";
} else {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conn->close();
        redirectBackToSignup(["Username already taken."], $username);
    }

    $stmt->close();

    $salt = bin2hex(random_bytes(16));
    $combinedPassword = $password . $salt . PEPPER;
    $hashedPassword = password_hash($combinedPassword, PASSWORD_DEFAULT);

    $insertSql = "INSERT INTO users (username, password, salt) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insertSql);

    if (!$stmt) {
        $message = "Signup failed. Please try again.";
    } else {
        $stmt->bind_param("sss", $username, $hashedPassword, $salt);

        if ($stmt->execute()) {
            $message = "Account created successfully!";
            $isSuccess = true;
        } else {
            $message = "Signup failed. Please try again.";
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
    <title>Signup Result</title>

    <style>
        body {
            align-items: center;
            background: #d1e7d1;
            display: flex;
            font-family: Arial, sans-serif;
            justify-content: center;
            margin: 0;
            min-height: 100vh;
            padding: 16px;
        }

        .modal-box {
            background: #0f172a;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            color: white;
            padding: 25px 30px;
            text-align: center;
            width: min(100%, 350px);
        }

        .modal-box h2 {
            font-size: 18px;
            margin: 0 0 10px;
        }

        .modal-box p {
            font-size: 14px;
            margin: 0 0 20px;
        }

        .btn {
            border: none;
            border-radius: 20px;
            cursor: pointer;
            display: inline-block;
            font-weight: bold;
            padding: 10px 20px;
            text-decoration: none;
        }

        .btn-success {
            background: #22c55e;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }
    </style>
</head>

<body>

    <div class="modal-box">
        <?php if ($isSuccess): ?>
            <h2>Success</h2>
            <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <a class="btn btn-success" href="login_page.php">Go to Login</a>
        <?php else: ?>
            <h2>Error</h2>
            <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <a class="btn btn-danger" href="signup_page.php">Try Again</a>
        <?php endif; ?>
    </div>

</body>

</html>