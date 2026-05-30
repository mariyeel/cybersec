<?php
session_start();

$errors = $_SESSION['signup_errors'] ?? [];
$oldInput = $_SESSION['signup_old'] ?? [];

unset($_SESSION['signup_errors'], $_SESSION['signup_old']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Info Assurance</title>
    <meta name="description" content="Create a secure account with Info Assurance. Strong password validation and modern signup experience.">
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
                        <rect width="28" height="28" rx="8" fill="url(#logo-grad-s)"/>
                        <path d="M8 14.5L12 18.5L20 10.5" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <defs>
                            <linearGradient id="logo-grad-s" x1="0" y1="0" x2="28" y2="28">
                                <stop stop-color="#6366f1"/>
                                <stop offset="1" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <h1>Create your account</h1>
                <p>Sign up to get started with Info Assurance</p>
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

            <form action="signup_function.php" method="post" novalidate>
                <div class="field">
                    <label for="signup-username">Username</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <circle cx="9" cy="6" r="3.5" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M2.5 16.5C2.5 13.186 5.186 10.5 8.5 10.5H9.5C12.814 10.5 15.5 13.186 15.5 16.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                        <input
                            type="text"
                            id="signup-username"
                            name="username"
                            placeholder="Choose a username"
                            autocomplete="username"
                            value="<?php echo htmlspecialchars($oldInput['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            required>
                    </div>
                </div>

                <div class="field">
                    <label for="signup-password">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <rect x="3" y="8" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M6 8V5.5C6 3.84 7.34 2.5 9 2.5C10.66 2.5 12 3.84 12 5.5V8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                            <circle cx="9" cy="12.5" r="1" fill="currentColor"/>
                        </svg>
                        <input
                            type="password"
                            id="signup-password"
                            name="password"
                            placeholder="Create a strong password"
                            autocomplete="new-password"
                            required>
                        <button type="button" class="toggle-pw" id="toggle-pw-main" aria-label="Show password">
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

                <!-- Password Strength Indicator -->
                <div class="strength-section" id="strength-section">
                    <div class="strength-bar-row">
                        <div class="strength-segment" id="seg-1"></div>
                        <div class="strength-segment" id="seg-2"></div>
                        <div class="strength-segment" id="seg-3"></div>
                        <div class="strength-segment" id="seg-4"></div>
                        <div class="strength-segment" id="seg-5"></div>
                    </div>
                    <span id="strength-label" class="strength-label">Enter a password</span>

                    <ul class="rules-list">
                        <li id="rule-length"><span class="rule-dot"></span>12+ characters</li>
                        <li id="rule-lowercase"><span class="rule-dot"></span>Lowercase letter</li>
                        <li id="rule-uppercase"><span class="rule-dot"></span>Uppercase letter</li>
                        <li id="rule-digit"><span class="rule-dot"></span>Number</li>
                        <li id="rule-symbol"><span class="rule-dot"></span>Special character</li>
                    </ul>
                </div>

                <div class="field">
                    <label for="signup-confirm">Confirm password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <rect x="3" y="8" width="12" height="8" rx="2" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M6 8V5.5C6 3.84 7.34 2.5 9 2.5C10.66 2.5 12 3.84 12 5.5V8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                            <circle cx="9" cy="12.5" r="1" fill="currentColor"/>
                        </svg>
                        <input
                            type="password"
                            id="signup-confirm"
                            name="confirm_password"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            required>
                        <button type="button" class="toggle-pw" id="toggle-pw-confirm" aria-label="Show confirm password">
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
                    Create account
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M3.75 9H14.25M14.25 9L9.75 4.5M14.25 9L9.75 13.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <p class="form-footer">
                    Already have an account? <a href="login_page.php">Sign in</a>
                </p>
            </form>
        </div>
    </main>

    <script>
    (function () {
        "use strict";

        // ── Password visibility toggle ──────────────────
        function setupToggle(btnId, inputId) {
            var btn = document.getElementById(btnId);
            var input = document.getElementById(inputId);
            if (!btn || !input) return;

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

        setupToggle("toggle-pw-main", "signup-password");
        setupToggle("toggle-pw-confirm", "signup-confirm");

        // ── Password strength meter ─────────────────────
        var pwInput   = document.getElementById("signup-password");
        var section   = document.getElementById("strength-section");
        var label     = document.getElementById("strength-label");
        var segments  = [
            document.getElementById("seg-1"),
            document.getElementById("seg-2"),
            document.getElementById("seg-3"),
            document.getElementById("seg-4"),
            document.getElementById("seg-5")
        ];
        var ruleEls = {
            length:    document.getElementById("rule-length"),
            lowercase: document.getElementById("rule-lowercase"),
            uppercase: document.getElementById("rule-uppercase"),
            digit:     document.getElementById("rule-digit"),
            symbol:    document.getElementById("rule-symbol")
        };

        function checkRules(pw) {
            return {
                length:    pw.length >= 12,
                lowercase: /[a-z]/.test(pw),
                uppercase: /[A-Z]/.test(pw),
                digit:     /[0-9]/.test(pw),
                symbol:    /[^A-Za-z0-9]/.test(pw)
            };
        }

        function updateMeter() {
            var pw = pwInput.value;
            var results = checkRules(pw);
            var score = 0;

            // Update each rule indicator
            for (var name in results) {
                var el = ruleEls[name];
                if (!el) continue;

                if (results[name]) {
                    el.classList.add("rule-pass");
                    el.classList.remove("rule-fail");
                    score++;
                } else {
                    el.classList.remove("rule-pass");
                    el.classList.add("rule-fail");
                }
            }

            // Update segments
            for (var i = 0; i < segments.length; i++) {
                if (segments[i]) {
                    if (i < score) {
                        segments[i].classList.add("seg-active");
                    } else {
                        segments[i].classList.remove("seg-active");
                    }
                }
            }

            // Update level class on section
            section.classList.remove("level-weak", "level-medium", "level-strong");
            if (score >= 5) {
                section.classList.add("level-strong");
                label.textContent = "Strong";
            } else if (score >= 3) {
                section.classList.add("level-medium");
                label.textContent = "Medium";
            } else if (score >= 1) {
                section.classList.add("level-weak");
                label.textContent = "Weak";
            } else {
                label.textContent = "Enter a password";
            }
        }

        if (pwInput && section && label) {
            updateMeter();
            pwInput.addEventListener("input", updateMeter);
        }
    })();
    </script>
</body>

</html>