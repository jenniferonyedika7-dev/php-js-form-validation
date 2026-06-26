<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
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

        .card {
            background-color: #fdfaf3;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
            border: 1.5px solid #aed6f1;
        }

        .card h2 {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 24px;
            color: #1a4f72;
            font-family: 'Times New Roman', Times, serif;
        }

        /* ── ERROR STYLES ── */
        .error-box {
            background-color: #fff5f5;
            border: 1.5px solid #f1948a;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }

        .error-box h3 {
            color: #c0392b;
            font-size: 16px;
            margin-bottom: 10px;
            font-family: 'Times New Roman', Times, serif;
        }

        .error-box ul {
            list-style: none;
            padding: 0;
        }

        .error-box ul li {
            color: #e74c3c;
            font-size: 14px;
            padding: 4px 0;
            padding-left: 18px;
            position: relative;
            font-family: 'Times New Roman', Times, serif;
        }

        .error-box ul li::before {
            content: "✕";
            position: absolute;
            left: 0;
            font-size: 11px;
            top: 5px;
            color: #e74c3c;
        }

        /* ── SUCCESS STYLES ── */
        .success-box {
            background-color: #eaf4fb;
            border: 1.5px solid #7fb3d3;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }

        .success-box h3 {
            color: #1a4f72;
            font-size: 16px;
            margin-bottom: 14px;
            font-family: 'Times New Roman', Times, serif;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #aed6f1;
            font-size: 15px;
            font-family: 'Times New Roman', Times, serif;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row .field-label {
            font-weight: 700;
            color: #1a4f72;
        }

        .info-row .field-value {
            color: #2e86c1;
        }

        /* ── BACK BUTTON ── */
        .back-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #2e86c1;
            color: #fdfaf3;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            transition: background-color 0.2s, transform 0.1s;
            margin-top: 4px;
            font-family: 'Times New Roman', Times, serif;
            letter-spacing: 0.5px;
        }

        .back-btn:hover {
            background-color: #1a6fa0;
        }

        .back-btn:active {
            transform: scale(0.98);
        }

        /* ── DIRECT ACCESS WARNING ── */
        .warning-box {
            background-color: #fef9e7;
            border: 1.5px solid #f7dc6f;
            border-radius: 8px;
            padding: 18px 20px;
            text-align: center;
            margin-bottom: 24px;
        }

        .warning-box p {
            color: #b7950b;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Times New Roman', Times, serif;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Registration Result</h2>

    <?php

    // ── Block direct access ──
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo '
        <div class="warning-box">
            <p>⚠️ No form data received.<br>Please go back and fill out the registration form.</p>
        </div>';
        echo '<a href="input.php" class="back-btn">← Go to Registration Form</a>';
        exit();
    }

    // ================================================================
    // STEP 1: Collect and sanitize data from the form
    // ================================================================
    $name   = trim(htmlspecialchars($_POST["name"]));
    $email  = trim(htmlspecialchars($_POST["email"]));
    $mobile = trim(htmlspecialchars($_POST["mobile"]));

    // ================================================================
    // STEP 2: Server-Side Validation
    // ================================================================
    $errors = [];

    // ── Validate NAME ──
    if (empty($name)) {
        $errors[] = "Name cannot be empty.";
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $errors[] = "Name must contain letters only (no numbers or symbols).";
    }

    // ── Validate EMAIL ──
    if (empty($email)) {
        $errors[] = "Email address cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email address is not valid. Example: user@example.com";
    }

    // ── Validate MOBILE ──
    if (empty($mobile)) {
        $errors[] = "Mobile number cannot be empty.";
    } elseif (!ctype_digit($mobile)) {
        $errors[] = "Mobile number must contain digits only (no letters or symbols).";
    } elseif (strlen($mobile) > 7) {
        $errors[] = "Mobile number must not exceed 7 digits.";
    }

    // ================================================================
    // STEP 3: Show errors OR show success
    // ================================================================

    if (!empty($errors)) {

        echo '<div class="error-box">';
        echo '<h3>Please fix the following errors:</h3>';
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . $error . '</li>';
        }
        echo '</ul>';
        echo '</div>';

    } else {

        echo '<div class="success-box">';
        echo '<h3>✓ Registration Successful! Here is your information:</h3>';
        echo '
        <div class="info-row">
            <span class="field-label">Full Name</span>
            <span class="field-value">' . $name . '</span>
        </div>
        <div class="info-row">
            <span class="field-label">Email Address</span>
            <span class="field-value">' . $email . '</span>
        </div>
        <div class="info-row">
            <span class="field-label">Mobile Number</span>
            <span class="field-value">' . $mobile . '</span>
        </div>';
        echo '</div>';
    }

    ?>

    <a href="input.php" class="back-btn">← Back to Registration Form</a>

</div>

</body>
</html>