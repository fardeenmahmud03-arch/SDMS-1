<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$info = '';
$error = '';
$step = $_POST['step'] ?? 'request';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 'request') {
    $identifier = trim($_POST['identifier'] ?? '');
    $stmt = $pdo->prepare("SELECT userid, username FROM users WHERE username = ? OR email = ? LIMIT 1");
    $stmt->execute([$identifier, $identifier]);
    $u = $stmt->fetch();

    if ($u) {
        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $ins = $pdo->prepare("INSERT INTO otp (userid, otp_code, expires_at, is_used) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE), 0)");
        $ins->execute([(int)$u['userid'], $code]);
        $info = "OTP generated for {$u['username']}: <strong>{$code}</strong> (valid for 15 minutes — shown on screen for local demo).";
        $step = 'verify';
    } else {
        $error = 'No user found with that username or email.';
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 'verify') {
    $identifier = trim($_POST['identifier'] ?? '');
    $code       = trim($_POST['otp_code'] ?? '');
    $newPass    = $_POST['new_password'] ?? '';

    $stmt = $pdo->prepare("
        SELECT o.otp_id, u.userid
        FROM otp o
        JOIN users u ON o.userid = u.userid
        WHERE (u.username = ? OR u.email = ?)
          AND o.otp_code = ?
          AND o.is_used = 0
          AND o.expires_at >= NOW()
        ORDER BY o.otp_id DESC LIMIT 1
    ");
    $stmt->execute([$identifier, $identifier, $code]);
    $row = $stmt->fetch();

    if ($row && strlen($newPass) >= 4) {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE users SET password = ? WHERE userid = ?")
            ->execute([password_hash($newPass, PASSWORD_BCRYPT), (int)$row['userid']]);
        $pdo->prepare("UPDATE otp SET is_used = 1 WHERE otp_id = ?")
            ->execute([(int)$row['otp_id']]);
        $pdo->commit();
        set_flash('success', 'Password reset using OTP! You may now sign in.');
        header('Location: login.php');
        exit;
    } else {
        $error = 'Invalid/expired OTP or password too short (min 4 chars).';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OTP Password Reset — SDMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="card auth-card">
    <div class="brand" style="margin-bottom:1.25rem;">
      <div class="brand-icon">O</div>
      <span>OTP Verification</span>
    </div>

    <?php if ($info): ?><div class="alert alert-info"><?= $info ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="POST">
      <input type="hidden" name="step" value="request">
      <div class="form-group">
        <label>Step 1: Username or Email</label>
        <input type="text" name="identifier" required value="<?= e($_POST['identifier'] ?? '') ?>">
      </div>
      <button type="submit" class="btn btn-secondary" style="width:100%;margin-bottom:1.25rem;">Generate 6-Digit OTP</button>
    </form>

    <form method="POST" style="border-top:1px solid var(--border);padding-top:1rem;">
      <input type="hidden" name="step" value="verify">
      <div class="form-group">
        <label>Username or Email</label>
        <input type="text" name="identifier" required value="<?= e($_POST['identifier'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Step 2: 6-Digit OTP Code</label>
        <input type="text" name="otp_code" maxlength="6" required placeholder="123456">
      </div>
      <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Verify OTP & Reset Password</button>
    </form>

    <div style="margin-top:1rem;font-size:0.86rem;"><a href="login.php">&larr; Back to Sign In</a></div>
  </div>
</div>
</body>
</html>
