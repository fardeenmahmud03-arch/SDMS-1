<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_resident();

$userId = (int)$_SESSION['userid'];
$resStmt = $pdo->prepare("
    SELECT r.*, f.flat_number, b.building_name, s.society_name
    FROM residents r
    JOIN flats f ON r.flat_id = f.flat_id
    JOIN buildings b ON f.building_id = b.building_id
    JOIN society s ON b.society_id = s.society_id
    WHERE r.userid = ?
");
$resStmt->execute([$userId]);
$res = $resStmt->fetch();
$resId = (int)($res['resident_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $resId > 0) {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_profile') {
        $name    = trim($_POST['name']);
        $contact = trim($_POST['contact']);
        $email   = trim($_POST['email']);
        $pdo->prepare("UPDATE residents SET name = ?, contact = ?, email = ? WHERE resident_id = ?")
            ->execute([$name, $contact ?: null, $email ?: null, $resId]);
        $pdo->prepare("UPDATE users SET name = ?, contact = ?, email = ? WHERE userid = ?")
            ->execute([$name, $contact ?: null, $email ?: null, $userId]);
        $_SESSION['name'] = $name;
        set_flash('success', 'Profile updated across user & resident records.');
    } elseif ($action === 'add_contact') {
        $pdo->prepare("INSERT INTO contacts (resident_id, contact_name, phone) VALUES (?, ?, ?)")
            ->execute([$resId, trim($_POST['contact_name']), trim($_POST['phone'])]);
        set_flash('success', 'Emergency / guardian contact added.');
    } elseif ($action === 'delete_contact') {
        $pdo->prepare("DELETE FROM contacts WHERE contact_id = ? AND resident_id = ?")
            ->execute([(int)$_POST['contact_id'], $resId]);
        set_flash('success', 'Contact removed.');
    }
    header('Location: profile.php');
    exit;
}

$contacts = [];
if ($resId > 0) {
    $cStmt = $pdo->prepare("SELECT * FROM contacts WHERE resident_id = ? ORDER BY contact_id DESC");
    $cStmt->execute([$resId]);
    $contacts = $cStmt->fetchAll();
}

render_header('Profile & Emergency Contacts', 'Manage your personal details and guardian/emergency contacts.', 'profile', $pdo);
?>
<?php if ($res): ?>
<div class="grid-2">
  <div class="card">
    <div class="card-header"><span class="card-title">Resident Profile (Flat <?= e($res['flat_number']) ?>)</span></div>
    <form method="POST">
      <input type="hidden" name="action" value="update_profile">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" required value="<?= e($res['name']) ?>">
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="contact" value="<?= e($res['contact']) ?>">
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" value="<?= e($res['email']) ?>">
      </div>
      <button type="submit" class="btn btn-primary">Save Profile</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Emergency / Guardian Contacts</span></div>
    <form method="POST" style="margin-bottom:1.1rem;">
      <input type="hidden" name="action" value="add_contact">
      <div class="form-grid">
        <div class="form-group">
          <label>Contact Name</label>
          <input type="text" name="contact_name" required placeholder="e.g. Guardian Name">
        </div>
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" required placeholder="018XXXXXXXX">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Add Contact</button>
    </form>

    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Phone</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($contacts as $ct): ?>
          <tr>
            <td><strong><?= e($ct['contact_name']) ?></strong></td>
            <td><?= e($ct['phone']) ?></td>
            <td>
              <form method="POST">
                <input type="hidden" name="action" value="delete_contact">
                <input type="hidden" name="contact_id" value="<?= (int)$ct['contact_id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
<?php render_footer(); ?>
