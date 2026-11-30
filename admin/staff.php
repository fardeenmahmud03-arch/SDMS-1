<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_staff') {
        $pdo->prepare("INSERT INTO staff (building_id, name, role) VALUES (?, ?, ?)")
            ->execute([(int)$_POST['building_id'], trim($_POST['name']), trim($_POST['role'])]);
        set_flash('success', 'Staff member added.');
    } elseif ($action === 'delete_staff') {
        $pdo->prepare("DELETE FROM staff WHERE staff_id = ?")->execute([(int)$_POST['staff_id']]);
        set_flash('success', 'Staff member removed.');
    }
    header('Location: staff.php');
    exit;
}

$buildings = $pdo->query("SELECT b.building_id, b.building_name, s.society_name FROM buildings b JOIN society s ON b.society_id = s.society_id ORDER BY s.society_name, b.building_name")->fetchAll();
$staffList = $pdo->query("
    SELECT st.*, b.building_name, s.society_name
    FROM staff st
    JOIN buildings b ON st.building_id = b.building_id
    JOIN society s ON b.society_id = s.society_id
    ORDER BY st.staff_id DESC
")->fetchAll();

render_header('Building Staff Directory', 'Manage guards, cleaners, electricians, plumbers, and gardeners.', 'staff', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Add Building Staff</span></div>
  <form method="POST">
    <input type="hidden" name="action" value="add_staff">
    <div class="form-grid">
      <div class="form-group">
        <label>Assigned Building</label>
        <select name="building_id" required>
          <?php foreach ($buildings as $b): ?>
            <option value="<?= (int)$b['building_id'] ?>"><?= e($b['society_name'] . ' — ' . $b['building_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Staff Name</label>
        <input type="text" name="name" required placeholder="e.g. Kamal Uddin">
      </div>
      <div class="form-group">
        <label>Role</label>
        <input type="text" name="role" required placeholder="e.g. Security Guard, Electrician">
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Add Staff Member</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Assigned Staff (<?= count($staffList) ?>)</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Name</th><th>Role</th><th>Building</th><th>Society</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($staffList as $st): ?>
        <tr>
          <td>#<?= (int)$st['staff_id'] ?></td>
          <td><strong><?= e($st['name']) ?></strong></td>
          <td><span class="badge badge-neutral"><?= e($st['role']) ?></span></td>
          <td><?= e($st['building_name']) ?></td>
          <td><?= e($st['society_name']) ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('Remove this staff member?');">
              <input type="hidden" name="action" value="delete_staff">
              <input type="hidden" name="staff_id" value="<?= (int)$st['staff_id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Remove</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
