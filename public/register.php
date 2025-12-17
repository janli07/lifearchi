<?php
require_once "../config/config.php";

// Regex patterns (mirror JS)
$namePattern = '/^[A-Za-z\s]{2,50}$/';
$emailPattern = '/^[^@\s]+@[^@\s]+\.[^@\s]+$/';
$passwordPattern = '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d!@#$%^&*()_\-={}\[\]:;"\'<>,.?\/]{8,}$/';

$globalError = '';
$fieldErrors = [
    'name' => '',
    'email' => '',
    'password' => '',
    'confirm' => '',
];

$nameValue = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nameValue = trim($_POST['name'] ?? '');
    $emailValue = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Validate name
    if (!$nameValue || !preg_match($namePattern, $nameValue)) {
        $fieldErrors['name'] = 'Name must be 2–50 letters and spaces only.';
    }

    // Validate email
    if (!$emailValue || !preg_match($emailPattern, $emailValue)) {
        $fieldErrors['email'] = 'Enter a valid email address.';
    }

    // Validate password
    if (!$password || !preg_match($passwordPattern, $password)) {
        $fieldErrors['password'] = 'Password must be 8+ chars with at least 1 letter and 1 number.';
    }

    // Confirm password
    if ($confirm === '' || $confirm !== $password) {
        $fieldErrors['confirm'] = 'Passwords must match.';
    }

    $hasErrors = implode('', $fieldErrors) !== '';

    if (!$hasErrors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$emailValue]);
        if ($stmt->fetch()) {
            $fieldErrors['email'] = "An account with this email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$nameValue, $emailValue, $hash]);
            $_SESSION['success'] = "Registration successful. Please login.";
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Life-Scenario Architect</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Create account</h2>
    <p class="auth-subtitle">Set up your profile to start architecting your life scenarios.</p>

    <?php if ($globalError): ?>
        <div class="alert-error">
            <span class="alert-icon">⚠️</span>
            <span><?= htmlspecialchars($globalError) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" id="register-form" novalidate>
        <div class="form-section-title">Basic info</div>
        <div class="field">
            <label for="reg-name">Name</label>
            <input id="reg-name" name="name" required value="<?= htmlspecialchars($nameValue) ?>">
            <small class="field-error-text"><?= htmlspecialchars($fieldErrors['name']) ?></small>
        </div>
        <div class="field">
            <label for="reg-email">Email</label>
            <input id="reg-email" name="email" type="email" required value="<?= htmlspecialchars($emailValue) ?>">
            <small class="field-error-text"><?= htmlspecialchars($fieldErrors['email']) ?></small>
        </div>

        <div class="form-section-title">Security</div>
        <div class="field">
            <label for="reg-password">Password</label>
            <input id="reg-password" name="password" type="password" required>
            <small class="field-error-text"><?= htmlspecialchars($fieldErrors['password']) ?></small>
        </div>
        <div class="field">
            <label for="reg-confirm">Confirm Password</label>
            <input id="reg-confirm" name="confirm" type="password" required>
            <small class="field-error-text"><?= htmlspecialchars($fieldErrors['confirm']) ?></small>
        </div>

        <button type="submit" class="btn" style="width:100%;margin-top:8px;">Register</button>
    </form>
    <p style="margin-top:12px;font-size:13px;">Have an account? <a href="login.php">Sign in</a></p>
</div>
</body>
</html>

