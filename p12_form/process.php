<?php

// ============================================
// STEP 1: Check if form was submitted via POST
// ============================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ============================================
    // STEP 2: Collect & Sanitize each field
    // ============================================

    // trim()  → removes extra spaces from start/end
    // htmlspecialchars() → converts < > & to safe HTML
    //                      protects against XSS attacks

    $username = htmlspecialchars(trim($_POST['username']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    // Radio button — single value
    $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : "Not selected";

    // Checkbox — comes as an ARRAY because of hobbies[]
    $hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];

    // Dropdown
    $country = htmlspecialchars($_POST['country']);

    // Textarea
    $message = htmlspecialchars(trim($_POST['message']));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Result</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .result-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 35px 40px;
            width: 100%;
            max-width: 550px;
        }

        h2 {
            text-align: center;
            color: #4a90e2;
            margin-bottom: 25px;
        }

        .field {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        .field:last-of-type { border-bottom: none; }

        .field-label {
            font-weight: bold;
            color: #555;
            min-width: 120px;
        }

        .field-value {
            color: #333;
            text-align: right;
        }

        .badge {
            display: inline-block;
            background: #4a90e2;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin: 2px;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 10px;
            background: #4a90e2;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            transition: background 0.3s;
        }

        .back-btn:hover { background: #357abd; }

        .success-msg {
            text-align: center;
            background: #e6f4ea;
            color: #2e7d32;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="result-card">
    <h2>✅ Form Submitted!</h2>

    <div class="success-msg">Data received successfully via $_POST</div>

    <div class="field">
        <span class="field-label">👤 Username</span>
        <span class="field-value"><?php echo $username; ?></span>
    </div>

    <div class="field">
        <span class="field-label">📧 Email</span>
        <span class="field-value"><?php echo $email; ?></span>
    </div>

    <div class="field">
        <span class="field-label">🔒 Password</span>
        <span class="field-value"><?php echo str_repeat("*", strlen($password)); ?></span>
    </div>

    <div class="field">
        <span class="field-label">⚧ Gender</span>
        <span class="field-value"><?php echo ucfirst($gender); ?></span>
    </div>

    <div class="field">
        <span class="field-label">🎯 Hobbies</span>
        <span class="field-value">
            <?php
            if (!empty($hobbies)) {
                foreach ($hobbies as $hobby) {
                    echo '<span class="badge">' . htmlspecialchars($hobby) . '</span>';
                }
            } else {
                echo "None selected";
            }
            ?>
        </span>
    </div>

    <div class="field">
        <span class="field-label">🌍 Country</span>
        <span class="field-value"><?php echo ucfirst($country); ?></span>
    </div>

    <div class="field">
        <span class="field-label">💬 Message</span>
        <span class="field-value"><?php echo $message; ?></span>
    </div>

    <a href="index.php" class="back-btn">⬅ Go Back to Form</a>
</div>

</body>
</html>

<?php
} else {
    // If someone opens process.php directly without submitting
    header("Location: index.php");
    exit();
}
?>
```

---

## 🧠 Key concepts explained in the code

**`$_SERVER["REQUEST_METHOD"] == "POST"`**
Checks that the page was reached by submitting a form, not by someone typing the URL directly. If they open `process.php` directly, `header()` redirects them back to the form.

**`isset()`**
Radio buttons and checkboxes are **not sent at all** if nothing is selected. `isset()` checks if the key exists in `$_POST` before using it — prevents errors.

**`htmlspecialchars()`**
If a user types `<script>alert('hack')</script>` in a field, this function converts it to safe text so it never executes. Always sanitize user input.

**`foreach` on hobbies**
Since `hobbies[]` comes as an array, you loop through it to display each one.

---

## 🔁 The Full Cycle Summary
```
Browser → GET  → Apache → PHP runs index.php  → HTML form sent to browser
Browser → POST → Apache → PHP runs process.php → $_POST filled → result shown