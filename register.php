<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$flats = $pdo->query("
    SELECT f.flat_id, f.flat_number, b.building_name, s.society_name
    FROM flats f
    JOIN buildings b ON f.building_id = b.building_id
    JOIN society s ON b.society_id = s.society_id
    ORDER BY s.society_name, b.building_name, f.flat_number
")->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $contact  = trim($_POST['contact'] ?? '');
    $password = $_POST['password'] ?? '';
    $flatId   = (int)($_POST['flat_id'] ?? 0);

    if ($username === '' || $name === '' || $email === '' || strlen($password) < 4) {
        $error = 'Please fill in all required fields (password min 4 chars).';
    } else {
        try {
            $pdo->beginTransaction();
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (username, name, email, contact, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$username, $name, $email, $contact ?: null, $hash]);
            $newUserId = (int)$pdo->lastInsertId();

            $pdo->prepare("INSERT INTO user_roles (userid, role) VALUES (?, 'user')")->execute([$newUserId]);

            if ($flatId > 0) {
                $pdo->prepare("INSERT INTO residents (userid, name, flat_id, contact, email) VALUES (?, ?, ?, ?, ?)")
                    ->execute([$newUserId, $name, $flatId, $contact ?: null, $email]);
                notify_user($pdo, $newUserId, "Welcome to SDMS! Your resident profile is active.");
            }

            $admins = $pdo->query("SELECT userid FROM user_roles WHERE role = 'admin'")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($admins as $adminId) {
                notify_user($pdo, (int)$adminId, "New user registered: {$name} ({$username}).");
            }

            $pdo->commit();
            set_flash('success', 'Account created successfully! Please sign in.');
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Registration failed: Username or email already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — SDMS</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="card auth-card" style="max-width:480px;">
    <div class="brand" style="margin-bottom:1.25rem;">
      <div class="brand-icon">S</div>
      <span>Resident Registration</span>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-grid">
        <div class="form-group">
          <label>Username *</label>
          <input type="text" name="username" required>
        </div>
        <div class="form-group">
          <label>Full Name *</label>
          <input type="text" name="name" required>
        </div>
      </div>
      <div class="form-grid">
        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" required>
        </div>
        <div class="form-group">
          <label>Contact Number</label>
          <input type="text" name="contact" placeholder="017XXXXXXXX">
        </div>
      </div>
      <div class="form-group">
        <label>Assign Flat (Optional — can be assigned by Admin later)</label>
        <select name="flat_id">
          <option value="0">-- Select Flat --</option>
          <?php foreach ($flats as $f): ?>
            <option value="<?= (int)$f['flat_id'] ?>">
              <?= e($f['society_name'] . ' — ' . $f['building_name'] . ' (Flat ' . $f['flat_number'] . ')') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Password *</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Create Account</button>
    </form>

    <div style="margin-top:1rem;font-size:0.88rem;text-align:center;">
      Already registered? <a href="login.php">Sign In</a>
    </div>
  </div>
</div>
</body>
</html>
