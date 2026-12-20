<?php
require_once __DIR__ . '/includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $q = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'");
    $q->execute([trim($_POST['email'] ?? '')]);
    $u = $q->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['full_name'] = $u['full_name'];
        $_SESSION['role'] = $u['role'];
        header('Location: dashboard.php');
        exit;
    } else
        $error = 'Incorrect email or password.';
}
?><!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="/school_management/assets/css/style.css">
</head>

<body class="login">
    <form class="loginbox" method="post">
        <h1>School Manager</h1>
        <p>Sign in</p><?php if ($error): ?>
            <p class="error"><?= h($error) ?></p><?php endif; ?><input type="hidden" name="csrf_token"
            value="<?= h(csrf_token()) ?>"><label>Email</label><input type="email" name="email"
            required><label>Password</label><input type="password" name="password"
            required><button>Login</button><small>Demo: admin@school.com / password</small>
    </form>
</body>

</html>