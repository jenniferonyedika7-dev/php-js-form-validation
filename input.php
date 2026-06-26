<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #d6eaf8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-container {
            background-color: #fdfaf3;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 460px;
            border: 1.5px solid #aed6f1;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 8px;
            color: #1a4f72;
            font-size: 28px;
            font-weight: 700;
            font-family: 'Times New Roman', Times, serif;
        }

        .form-container p.subtitle {
            text-align: center;
            color: #7fb3d3;
            font-size: 15px;
            margin-bottom: 30px;
            font-family: 'Times New Roman', Times, serif;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 15px;
            font-weight: 700;
            color: #1a4f72;
            font-family: 'Times New Roman', Times, serif;
        }

        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #aed6f1;
            border-radius: 8px;
            font-size: 15px;
            color: #1a4f72;
            background-color: #fdfaf3;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            font-family: 'Times New Roman', Times, serif;
        }

        .form-group input:focus {
            border-color: #2e86c1;
            box-shadow: 0 0 0 3px rgba(46, 134, 193, 0.15);
        }

        .form-group input.input-error {
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.12);
        }

        .error-msg {
            display: none;
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            font-weight: 600;
            font-family: 'Times New Roman', Times, serif;
        }

        .error-msg.visible {
            display: block;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #2e86c1;
            color: #fdfaf3;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 8px;
            font-family: 'Times New Roman', Times, serif;
            letter-spacing: 0.5px;
        }

        .submit-btn:hover {
            background-color: #1a6fa0;
        }

        .submit-btn:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Create Account</h2>
    <p class="subtitle">Fill in your details to register.</p>

    <form action="process.php" method="POST" onsubmit="return validateForm()">

        <!-- NAME FIELD -->
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. John Doe">
            <span class="error-msg" id="nameError"></span>
        </div>

        <!-- EMAIL FIELD -->
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="text" id="email" name="email" placeholder="e.g. john@example.com">
            <span class="error-msg" id="emailError"></span>
        </div>

        <!-- MOBILE FIELD -->
        <div class="form-group">
            <label for="mobile">Mobile Number</label>
            <input type="text" id="mobile" name="mobile" placeholder="e.g. 1234567">
            <span class="error-msg" id="mobileError"></span>
        </div>

        <button type="submit" class="submit-btn">Register</button>

    </form>
</div>

<script>
    function validateForm() {

        // ── Get input values using let ──
        let name   = document.getElementById("name").value.trim();
        let email  = document.getElementById("email").value.trim();
        let mobile = document.getElementById("mobile").value.trim();

        // ── Get input elements (to highlight in red) ──
        let nameInput   = document.getElementById("name");
        let emailInput  = document.getElementById("email");
        let mobileInput = document.getElementById("mobile");

        // ── Get error message elements ──
        let nameError   = document.getElementById("nameError");
        let emailError  = document.getElementById("emailError");
        let mobileError = document.getElementById("mobileError");

        // ── Regex patterns ──
        let namePattern   = /^[a-zA-Z\s]+$/;
        let emailPattern  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let mobilePattern = /^[0-9]+$/;

        // ── Reset all errors before re-validating ──
        clearError(nameInput,   nameError);
        clearError(emailInput,  emailError);
        clearError(mobileInput, mobileError);

        let isValid = true;

        // ── Validate NAME ──
        if (name === "") {
            showError(nameInput, nameError, "Name cannot be empty.");
            isValid = false;
        } else if (!namePattern.test(name)) {
            showError(nameInput, nameError, "Name must contain letters only.");
            isValid = false;
        }

        // ── Validate EMAIL ──
        if (email === "") {
            showError(emailInput, emailError, "Email cannot be empty.");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            showError(emailInput, emailError, "Please enter a valid email address.");
            isValid = false;
        }

        // ── Validate MOBILE ──
        if (mobile === "") {
            showError(mobileInput, mobileError, "Mobile number cannot be empty.");
            isValid = false;
        } else if (!mobilePattern.test(mobile)) {
            showError(mobileInput, mobileError, "Mobile number must contain digits only.");
            isValid = false;
        } else if (mobile.length > 7) {
            showError(mobileInput, mobileError, "Mobile number must not exceed 7 digits.");
            isValid = false;
        }

        return isValid;
    }

    // Helper: show an error on a field
    function showError(inputEl, errorEl, message) {
        inputEl.classList.add("input-error");
        errorEl.textContent = message;
        errorEl.classList.add("visible");
    }

    // Helper: clear an error from a field
    function clearError(inputEl, errorEl) {
        inputEl.classList.remove("input-error");
        errorEl.textContent = "";
        errorEl.classList.remove("visible");
    }
</script>

</body>
</html>