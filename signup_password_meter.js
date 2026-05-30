(function () {
    const passwordInput = document.getElementById("password");
    const strengthText = document.getElementById("password-strength-text");
    const strengthSection = document.querySelector(".strength-section");
    const segments = document.querySelectorAll(".strength-segment");
    const ruleItems = document.querySelectorAll("[data-rule]");

    const rules = {
        length: (value) => value.length >= 12,
        lowercase: (value) => /[a-z]/.test(value),
        uppercase: (value) => /[A-Z]/.test(value),
        digit: (value) => /[0-9]/.test(value),
        symbol: (value) => /[!@#$%^&*(),.?":{}|<>]/.test(value)
    };

    window.togglePassword = function (fieldId, button) {
        const input = document.getElementById(fieldId);
        const isHidden = input.type === "password";

        input.type = isHidden ? "text" : "password";

        const openIcon = button.querySelector(".eye-open");
        const closedIcon = button.querySelector(".eye-closed");

        if (openIcon && closedIcon) {
            openIcon.style.display = isHidden ? "none" : "block";
            closedIcon.style.display = isHidden ? "block" : "none";
        }

        button.setAttribute("aria-label", (isHidden ? "Hide" : "Show") + " password");
    };

    function getStrengthLabel(score) {
        if (score >= 5) return "Strong";
        if (score >= 3) return "Medium";
        if (score >= 1) return "Weak";
        return "Enter a password";
    }

    function getStrengthLevel(score) {
        if (score >= 5) return "strong";
        if (score >= 3) return "medium";
        if (score >= 1) return "weak";
        return "";
    }

    function updatePasswordMeter() {
        const password = passwordInput.value;
        let score = 0;

        ruleItems.forEach((item) => {
            const ruleName = item.dataset.rule;
            const passed = rules[ruleName](password);

            item.classList.toggle("is-valid", passed);
            item.classList.toggle("is-invalid", !passed);
            item.setAttribute("aria-label", item.textContent.trim() + (passed ? " met" : " not met"));

            if (passed) {
                score += 1;
            }
        });

        const label = getStrengthLabel(score);
        const level = getStrengthLevel(score);

        strengthText.textContent = label;
        strengthSection.dataset.level = level;

        segments.forEach((seg, i) => {
            seg.classList.toggle("active", i < score);
        });
    }

    if (passwordInput && strengthText && strengthSection) {
        updatePasswordMeter();
        passwordInput.addEventListener("input", updatePasswordMeter);
    }
})();
