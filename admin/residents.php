<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'assign_resident') {
            $userid  = (int)$_POST['userid'];
            $flatid  = (int)$_POST['flat_id'];
            $name    = trim($_POST['name']);
            $contact = trim($_POST['contact']);
            $email   = trim($_POST['email']);

            $stmt = $pdo->prepare("
                INSERT INTO residents (userid, name, flat_id, contact, email)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE name = VALUES(name), flat_id = VALUES(flat_id), contact = VALUES(contact), email = VALUES(email)
            ");
            $stmt->execute([$userid, $name, $flatid, $contact ?: null, $email ?: null]);
            notify_user($pdo, $userid, "Your resident flat assignment has been updated by Admin.");
            set_flash('success', 'Resident profile saved.');
        } elseif ($action === 'toggle_role') {
            $userid = (int)$_POST['userid'];
            $newRole = $_POST['role'] === 'admin' ? 'admin' : 'user';
            $pdo->prepare("INSERT INTO user_roles (userid, role) VALUES (?, ?) ON DUPLICATE KEY UPDATE role = VALUES(role)")
                ->execute([$userid, $newRole]);
            set_flash('success', "Role updated to {$newRole}.");
        }
    } catch (PDOException $e) {
        set_flash('danger', 'Error saving resident: ' . $e->getMessage());
    }
    header('Location: residents.php');
    exit;
}

$users = $pdo->query("
    SELECT u.userid, u.username, u.name, u.email, u.contact, COALESCE(ur.role,'user') AS role,
           r.resident_id, r.flat_id, f.flat_number, b.building_name, s.society_name
    FROM users u
    LEFT JOIN user_roles ur ON ur.userid = u.userid
    LEFT JOIN residents r ON r.userid = u.userid
    LEFT JOIN flats f ON f.flat_id = r.flat_id
    LEFT JOIN buildings b ON b.building_id = f.building_id
    LEFT JOIN society s ON s.society_id = b.society_id
    ORDER BY u.userid ASC
")->fetchAll();

$flats = $pdo->query("
    SELECT f.flat_id, f.flat_number, b.building_name, s.society_name
    FROM flats f JOIN buildings b ON f.building_id = b.building_id JOIN society s ON b.society_id = s.society_id
    ORDER BY s.society_name, b.building_name, f.flat_number
")->fetchAll();

render_header('Residents & User Roles', 'Assign user accounts to flats and manage admin/user roles.', 'residents', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Assign or Update Resident Flat</span></div>
  <form method="POST">
    <input type="hidden" name="action" value="assign_resident">
    <div class="form-grid">
      <div class="form-group">
        <label>User Account</label>
        <select name="userid" required>
          <?php foreach ($users as $u): ?>
            <option value="<?= (int)$u['userid'] ?>">#<?= (int)$u['userid'] ?> — <?= e($u['username']) ?> (<?= e($u['name'] ?: 'No name') ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Flat</label>
        <select name="flat_id" required>
          <?php foreach ($flats as $f): ?>
            <option value="<?= (int)$f['flat_id'] ?>"><?= e($f['society_name'] . ' / ' . $f['building_name'] . ' / ' . $f['flat_number']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Resident Full Name</label>
        <input type="text" name="name" required placeholder="Resident Name">
      </div>
      <div class="form-group">
        <label>Contact</label>
        <input type="text" name="contact" placeholder="017XXXXXXXX">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="resident@example.com">
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Save Resident Assignment</button>
  </form>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">All Accounts & Residents (<?= count($users) ?>)</span>
    <input type="text" data-table-search="#resTable" placeholder="Search users/residents..." style="max-width:250px;">
  </div>
  <div class="table-wrap">
    <table id="resTable">
      <thead><tr><th>User ID</th><th>Username</th><th>Name</th><th>Flat / Building</th><th>Contact</th><th>Role</th><th>Change Role</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td>#<?= (int)$u['userid'] ?></td>
          <td><strong><?= e($u['username']) ?></strong></td>
          <td><?= e($u['name'] ?: '-') ?></td>
          <td>
            <?php if ($u['flat_number']): ?>
              <strong><?= e($u['flat_number']) ?></strong> (<?= e($u['building_name'] . ', ' . $u['society_name']) ?>)
            <?php else: ?>
              <span class="badge badge-neutral">Not Assigned</span>
            <?php endif; ?>
          </td>
          <td><?= e($u['contact'] ?: '-') ?></td>
          <td><span class="badge <?= badge_class($u['role']) ?>"><?= e($u['role']) ?></span></td>
          <td>
            <form method="POST" style="display:inline-flex;gap:0.4rem;">
              <input type="hidden" name="action" value="toggle_role">
              <input type="hidden" name="userid" value="<?= (int)$u['userid'] ?>">
              <input type="hidden" name="role" value="<?= $u['role'] === 'admin' ? 'user' : 'admin' ?>">
              <button class="btn btn-secondary btn-sm" type="submit">Make <?= $u['role'] === 'admin' ? 'User' : 'Admin' ?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
