<?php
session_start();

$errors = $_SESSION['login_errors'] ?? [];
$oldInput = $_SESSION['login_old'] ?? [];

unset($_SESSION['login_errors'], $_SESSION['login_old']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Info Assurance</title>
    <meta name="description" content="Sign in to your Info Assurance account securely.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="auth_style.css">
</head>

<body>
    <div class="auth-bg">
        <div class="bg-orb bg-orb--1"></div>
        <div class="bg-orb bg-orb--2"></div>
        <div class="bg-orb bg-orb--3"></div>
    </div>

    <main class="auth-wrapper">
        <div class="auth-card">
            <div class="card-header">
                <div class="logo-mark">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                        <rect width="28" height="28" rx="8" fill="url(#logo-grad-l)"/>
                        <path d="M10 9.5V7.5C10 5.29 11.79 3.5 14 3.5C16.21 3.5 18 5.29 18 7.5V9.5" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                        <rect x="7" y="11" width="14" height="12" rx="3" stroke="#fff" stroke-width="2"/>
                        <circle cx="14" cy="17" r="1.5" fill="#fff"/>
                        <defs>
                            <linearGradient id="logo-grad-l" x1="0" y1="0" x2="28" y2="28">
                                <stop stop-color="#6366f1"/>
                                <stop offset="1" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <h1>Welcome back</h1>
                <p>Sign in to your Info Assurance account</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert-error" role="alert" aria-live="polite">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M9 5.5V9.5M9 12.5H9.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="login_function.php" method="post" novalidate>
                <div class="field">
                    <label for="login-username">Username</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <circle cx="9" cy="6" r="3.5" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M2.5 16.5C2.5 13.186 5.186 10.5 8.5 10.5H9.5C12.814 10.5 15.5 13.186 15.5 16.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                        <input
                            type="text"
                            id="login-username"
                            name="username"
                            placeholder="Enter your username"
                            autocomplete="username"
                            value="<?php echo htmlspecialchars($oldInput['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required>
                    </div>
                </div>

                <div class="field">
                    <label for="login-password">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <rect x="3" y="8" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M6 8V5.5C6 3.84 7.34 2.5 9 2.5C10.66 2.5 12 3.84 12 5.5V8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                            <circle cx="9" cy="12.5" r="1" fill="currentColor"/>
                        </svg>
                        <input
                            type="password"
                            id="login-password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>
                        <button type="button" class="toggle-pw" id="toggle-pw-login" aria-label="Show password">
                            <svg class="eye-open" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                <path d="M1.5 9C1.5 9 4 3.5 9 3.5C14 3.5 16.5 9 16.5 9C16.5 9 14 14.5 9 14.5C4 14.5 1.5 9 1.5 9Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                                <circle cx="9" cy="9" r="2.5" stroke="currentColor" stroke-width="1.3"/>
                            </svg>
                            <svg class="eye-closed" width="18" height="18" viewBox="0 0 18 18" fill="none" style="display:none">
                                <path d="M2.5 2.5L15.5 15.5M7.05 7.05A2.5 2.5 0 0 0 10.95 10.95M1.5 9C1.5 9 4 3.5 9 3.5C10.17 3.5 11.23 3.87 12.15 4.4M16.5 9C16.5 9 14 14.5 9 14.5C7.83 14.5 6.77 14.13 5.85 13.6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Sign in
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <p class="form-footer">
                    Don't have an account? <a href="signup_page.php">Create one</a>
                </p>
            </form>
        </div>
    </main>

    <script>
    (function () {
        "use strict";

        var btn = document.getElementById("toggle-pw-login");
        var input = document.getElementById("login-password");

        if (btn && input) {
            btn.addEventListener("click", function () {
                var hidden = input.type === "password";
                input.type = hidden ? "text" : "password";

                var eyeOpen = btn.querySelector(".eye-open");
                var eyeClosed = btn.querySelector(".eye-closed");
                if (eyeOpen) eyeOpen.style.display = hidden ? "none" : "";
                if (eyeClosed) eyeClosed.style.display = hidden ? "" : "none";

                btn.setAttribute("aria-label", (hidden ? "Hide" : "Show") + " password");
            });
        }
    })();
    </script>
</body>

</html>
