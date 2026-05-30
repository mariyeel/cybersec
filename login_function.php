<?php
session_start();

require_once "database.php";
require_once "config.php";

$message = "";
$isSuccess = false;

function redirectBackToLogin($errors, $username)
{
    $_SESSION['login_errors'] = $errors;
    $_SESSION['login_old'] = ['username' => $username];

    header("Location: login_page.php");
    exit();
}

// Only allow POST request (form submission)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login_page.php");
    exit();
}

// Get and clean user input
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Basic validation
if (empty($username) || empty($password)) {
    $conn->close();
    redirectBackToLogin(["Please enter both your username and password."], $username);
} else {

    // Prepare query to get stored hash and salt of the user
    $sql = "SELECT password, salt FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    // Get result from database
    $result = $stmt->get_result();

    // If username not found
    if ($result->num_rows === 0) {
        $stmt->close();
        $conn->close();
        redirectBackToLogin(["Invalid username or password."], $username);
    } else {

        // Fetch user data as an associative array
        $user = $result->fetch_assoc();

        // Retrieve stored hash and salt
        $stored_hash = $user['password'];
        $stored_salt = $user['salt'];

        // Recreate the original combined password (password + salt + pepper)
        $combined_password = $password . $stored_salt . PEPPER;

        // Verify if input password matches stored hash
        if (password_verify($combined_password, $stored_hash)) {
            $message = "Login Successful";
            $isSuccess = true;
        } else {
            $stmt->close();
            $conn->close();
            redirectBackToLogin(["Invalid username or password."], $username);
        }
    }

    $stmt->close();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Result</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #d1e7d1;
            font-family: Arial, sans-serif;
        }

        .modal-box {
            background: #0f172a;
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .modal-box h2 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .modal-box p {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            font-weight: bold;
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
            <h2>✔ Login Successful</h2>
            <p>Welcome back, <?php echo htmlspecialchars($username); ?>!</p>
            <button class="btn btn-success">Continue</button>
        <?php else: ?>
            <h2>✖ Login Failed</h2>
            <p><?php echo $message; ?></p>
            <button class="btn btn-danger" onclick="window.history.back()">Try Again</button>
        <?php endif; ?>

    </div>

</body>

</html>
