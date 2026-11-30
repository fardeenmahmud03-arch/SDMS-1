<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: ' . (current_role() === 'admin' ? 'admin/dashboard.php' : 'resident/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['username'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("
        SELECT u.userid, u.username, u.name, u.password, COALESCE(ur.role, 'user') AS role
        FROM users u
        LEFT JOIN user_roles ur ON ur.userid = u.userid
        WHERE u.username = ? OR u.email = ?
        LIMIT 1
    ");
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['userid']   = (int)$user['userid'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['name']     = $user['name'] ?: $user['username'];
        $_SESSION['role']     = $user['role'];

        header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'resident/dashboard.php'));
        exit;
    } else {
        $error = 'Invalid username/email or password.';
    }
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — SDMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="card auth-card">
    <div class="brand" style="margin-bottom:1.25rem;">
      <div class="brand-icon">S</div>
      <span>SDMS Sign In</span>
    </div>

    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Username or Email</label>
        <input type="text" name="username" required placeholder="e.g. admin or user1">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required placeholder="Enter password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.35rem;">Sign In</button>
    </form>

    <div style="margin-top:1.15rem;padding-top:1rem;border-top:1px solid var(--border);font-size:0.82rem;color:var(--text-muted);">
      <strong>Demo Credentials (Password: <code>password</code>):</strong><br>
      Admin: <code>admin</code> (or <code>mahtab07</code>) &bull; Resident: <code>user1</code>, <code>user2</code>
    </div>

    <div style="display:flex;justify-content:space-between;margin-top:1rem;font-size:0.86rem;">
      <a href="register.php">Create Account</a>
      <a href="otp_reset.php">Forgot Password (OTP)?</a>
    </div>
    <div style="margin-top:0.6rem;font-size:0.84rem;"><a href="index.php">&larr; Back to Home</a></div>
  </div>
</div>
</body>
</html>
