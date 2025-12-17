<?php
require_once "../config/config.php";

// Regex pattern for email (mirrors JS)
$emailPattern = '/^[^@\s]+@[^@\s]+\.[^@\s]+$/';

$globalError = '';
$fieldErrors = ['email' => '', 'password' => ''];
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailValue = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$emailValue || !preg_match($emailPattern, $emailValue)) {
        $fieldErrors['email'] = 'Enter a valid email address.';
    }
    if ($password === '') {
        $fieldErrors['password'] = 'Password is required.';
    }

    $hasErrors = implode('', $fieldErrors) !== '';

    if (!$hasErrors) {
        $stmt = $pdo->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
        $stmt->execute([$emailValue]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        } else {
            // Generic message (do not reveal whether email or password was incorrect)
            $globalError = "The email or password you entered is incorrect.";
        }
    }
}

$flashSuccess = flash('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Life-Scenario Architect</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Welcome back</h2>
    <p class="auth-subtitle">Sign in to explore your future scenarios.</p>

    <?php if ($flashSuccess): ?>
        <div class="alert-success">
            <span class="alert-icon"></span>
            <span><?= htmlspecialchars($flashSuccess) ?></span>
        </div>
    <?php endif; ?>
    <?php if ($globalError): ?>
        <div class="alert-error">
            <span class="alert-icon"></span>
            <span><?= htmlspecialchars($globalError) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" id="login-form" novalidate>
        <div class="field">
            <label for="login-email">Email</label>
            <input id="login-email" name="email" type="email" required value="<?= htmlspecialchars($emailValue) ?>">
            <small class="field-error-text"><?= htmlspecialchars($fieldErrors['email']) ?></small>
        </div>
        <div class="field">
            <label for="login-password">Password</label>
            <input id="login-password" name="password" type="password" required>
            <small class="field-error-text"><?= htmlspecialchars($fieldErrors['password']) ?></small>
        </div>
        <button type="submit" class="btn" style="width:100%;margin-top:8px;">Login</button>
    </form>
    <p style="margin-top:12px;font-size:13px;">No account? <a href="register.php">Create one</a></p>
</div>
</body>
</html>

