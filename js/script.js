document.addEventListener("DOMContentLoaded", function () {
    const pwMsg = "Password must be at least 6 characters and contain both letters and numbers.";

    function isStrongPassword(val) {
        return val.length >= 6 && /[A-Za-z]/.test(val) && /[0-9]/.test(val);
    }

    function isValidEmail(val) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim());
    }

    function isValidGmail(val) {
        return /^[^\s@]+@gmail\.com$/i.test(val.trim());
    }

    function showError(field, msg) {
        if (!field) return;
        field.classList.add("input-error");
        let err = field.nextElementSibling;
        if (!err || !err.classList.contains("field-error")) {
            err = document.createElement("span");
            err.className = "field-error";
            field.parentNode.insertBefore(err, field.nextSibling);
        }
        err.textContent = msg;
    }

    function clearError(field) {
        field.classList.remove("input-error");
        const next = field.nextElementSibling;
        if (next && next.classList.contains("field-error")) {
            next.remove();
        }
    }

    function checkImage(input, maxMB, fail) {
        if (!input || !input.files || input.files.length === 0) return;
        const file = input.files[0];
        const allowed = ["image/jpeg", "image/png", "image/webp"];
        if (allowed.indexOf(file.type) === -1) {
            fail(input, "JPG, PNG, or WEBP only.");
        } else if (file.size > maxMB * 1024 * 1024) {
            fail(input, "Max image size is " + maxMB + " MB.");
        }
    }

    function checkRequired(field, msg, fail) {
        if (field && field.value.trim() === "") {
            fail(field, msg);
        }
    }

    function findFormByValue(val) {
        const input = document.querySelector('form input[type="hidden"][value="' + val + '"]');
        if (input) {
            return input.closest("form");
        }
        return null;
    }

    function attachValidation(form, validator) {
        if (!form) return;
        form.noValidate = true;

        const fields = form.querySelectorAll("input, select, textarea");
        fields.forEach(function (field) {
            field.addEventListener("input", function () {
                clearError(field);
            });
            field.addEventListener("change", function () {
                clearError(field);
            });
        });

        form.addEventListener("submit", function (event) {
            const oldErrors = form.querySelectorAll(".input-error");
            oldErrors.forEach(function (el) {
                clearError(el);
            });

            let firstInvalid = null;
            function fail(field, msg) {
                showError(field, msg);
                if (!firstInvalid) {
                    firstInvalid = field;
                }
            }

            validator(form.elements, fail);

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
            }
        });
    }

    // 1. Confirm dialogs (Delete / Returned)
    const confirmForms = document.querySelectorAll("form[data-confirm]");
    confirmForms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const message = form.getAttribute("data-confirm");
            if (!confirm(message)) event.preventDefault();
        });
    });

    // 2. Live Password Hints (Register)
    const regPassword = document.getElementById("regPassword");
    const hintLength = document.getElementById("hint-length");
    const hintMix = document.getElementById("hint-mix");

    if (regPassword && hintLength && hintMix) {
        regPassword.addEventListener("input", function () {
            const val = regPassword.value;
            if (val.length === 0) {
                hintLength.className = "";
                hintMix.className = "";
            } else {
                hintLength.className = val.length >= 6 ? "valid" : "invalid";
                hintMix.className = (/[A-Za-z]/.test(val) && /[0-9]/.test(val)) ? "valid" : "invalid";
            }
        });
    }

    // 3. Validate all forms
    attachValidation(document.getElementById("registerForm"), function (el, fail) {
        checkRequired(el.name, "Full name is required.", fail);
        if (!isValidGmail(el.email.value)) fail(el.email, "Use a valid @gmail.com address.");
        if (!isStrongPassword(el.password.value)) fail(el.password, pwMsg);
        if (el.password.value !== el.confirm_password.value) fail(el.confirm_password, "Passwords do not match.");
    });

    const rememberInput = document.querySelector('form input[name="remember"]');
    const loginForm = rememberInput ? rememberInput.closest("form") : null;
    attachValidation(loginForm, function (el, fail) {
        if (!isValidEmail(el.email.value)) fail(el.email, "Enter a valid email address.");
        checkRequired(el.password, "Password is required.", fail);
    });

    attachValidation(findFormByValue("send_otp"), function (el, fail) {
        if (!isValidGmail(el.email.value)) fail(el.email, "Use a valid @gmail.com address.");
    });

    attachValidation(findFormByValue("verify"), function (el, fail) {
        if (!/^\d{6}$/.test(el.otp_code.value.trim())) fail(el.otp_code, "Enter the 6-digit code.");
    });

    function validateNewPassword(el, fail) {
        if (!/^\d{6}$/.test(el.otp_code.value.trim())) fail(el.otp_code, "Enter the 6-digit code.");
        if (!isStrongPassword(el.new_password.value)) fail(el.new_password, pwMsg);
        if (el.new_password.value !== el.confirm_password.value) fail(el.confirm_password, "Passwords do not match.");
    }
    attachValidation(findFormByValue("reset_password"), validateNewPassword);
    attachValidation(findFormByValue("change_password"), validateNewPassword);

    attachValidation(document.getElementById("reportForm"), function (el, fail) {
        checkRequired(el.item_type, "Choose lost or found.", fail);
        checkRequired(el.status, "Choose a status.", fail);
        checkRequired(el.title, "Title is required.", fail);
        checkRequired(el.description, "Description is required.", fail);
        checkRequired(el.category, "Choose a category.", fail);
        checkRequired(el.location, "Location is required.", fail);
        checkImage(el.item_image, 2, fail);
    });

    attachValidation(findFormByValue("send_message"), function (el, fail) {
        checkRequired(el.message, "Write a message first.", fail);
    });

    attachValidation(findFormByValue("report_abuse"), function (el, fail) {
        checkRequired(el.reason, "Enter a reason first.", fail);
    });

    attachValidation(findFormByValue("update_profile"), function (el, fail) {
        checkRequired(el.name, "Display name is required.", fail);
        checkImage(el.custom_avatar, 1.5, fail);
    });

    // 4. Profile Edit & Settings Gear Toggle + Avatar Picker
    const editBtn = document.getElementById("toggleEditProfileBtn");
    const editPanel = document.getElementById("editProfilePanel");
    const gearBtn = document.getElementById("toggleSettingsBtn");
    const settingsPanel = document.getElementById("settingsPanel");

    if (editBtn && editPanel) {
        editBtn.addEventListener("click", function () {
            editPanel.classList.toggle("is-hidden");
            if (settingsPanel) settingsPanel.classList.add("is-hidden");
        });
    }
    if (gearBtn && settingsPanel) {
        gearBtn.addEventListener("click", function () {
            settingsPanel.classList.toggle("is-hidden");
            if (editPanel) editPanel.classList.add("is-hidden");
        });
    }

    const avatarChoices = document.querySelectorAll(".avatar-choice");
    const presetInput = document.getElementById("presetAvatarInput");
    if (avatarChoices.length && presetInput) {
        avatarChoices.forEach(function (btn) {
            btn.addEventListener("click", function () {
                avatarChoices.forEach(function (b) {
                    b.classList.remove("selected");
                });
                btn.classList.add("selected");
                presetInput.value = btn.getAttribute("data-preset");
            });
        });
    }

    // 5. Navbar theme toggle (instant switch + saves via toggle_theme.php)

    const themeToggleBtn = document.getElementById("themeToggleBtn");

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener("click", function () {
            const isDark = !document.body.classList.contains("dark-theme");
            document.documentElement.classList.toggle("dark-theme", isDark);
            document.body.classList.toggle("dark-theme", isDark);

            const label = isDark ? "Switch to light mode" : "Switch to dark mode";
            themeToggleBtn.setAttribute("title", label);
            themeToggleBtn.setAttribute("aria-label", label);
            themeToggleBtn.setAttribute("aria-pressed", isDark ? "true" : "false");

            const data = new FormData();
            data.append("csrf_token", themeToggleBtn.getAttribute("data-csrf"));
            data.append("theme", isDark ? "dark" : "light");
            fetch("toggle_theme.php", {
                method: "POST",
                body: data
            });
        });
    }
});