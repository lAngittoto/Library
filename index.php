<?php
require 'auth.php';

// Redirect if already logged in
if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = login($username, $password, $users);

    if ($result['success']) {
        $_SESSION['user'] = $result['user'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BookVault — Online Library System</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
<div class="login-wrap">
    <div class="login-brand">
        <span class="brand-icon">&#9641;</span>
        <h1>BookVault</h1>
        <p>Online Library System</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error">&#9888; <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="login-form" method="POST" action="index.php" novalidate>
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                   placeholder="Enter username" autocomplete="username">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Enter password" autocomplete="current-password">
        </div>
        <button type="submit" class="btn-login">Sign In</button>
    </form>

    <p class="hint">Demo: <code>admin</code> / <code>admin123</code></p>
</div>
</body>
</html>