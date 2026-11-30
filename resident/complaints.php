<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_resident();

$userId = (int)$_SESSION['userid'];
$resStmt = $pdo->prepare("SELECT resident_id, name FROM residents WHERE userid = ?");
$resStmt->execute([$userId]);
$res = $resStmt->fetch();
$resId = (int)($res['resident_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $resId > 0) {
    $details = trim($_POST['complaint_details'] ?? '');
    if ($details !== '') {
        $pdo->prepare("INSERT INTO complaints (resident_id, complaint_details, date_logged, status) VALUES (?, ?, CURRENT_DATE, 'Pending')")
            ->execute([$resId, $details]);
        $admins = $pdo->query("SELECT userid FROM user_roles WHERE role = 'admin'")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($admins as $aid) {
            notify_user($pdo, (int)$aid, "New complaint logged by {$res['name']}.");
        }
        set_flash('success', 'Complaint submitted to Society Management.');
    }
    header('Location: complaints.php');
    exit;
}

$complaints = [];
if ($resId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM complaints WHERE resident_id = ? ORDER BY complaint_id DESC");
    $stmt->execute([$resId]);
    $complaints = $stmt->fetchAll();
}

render_header('My Complaints', 'Report maintenance issues or neighborhood concerns.', 'complaints', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Log a New Complaint</span></div>
  <form method="POST">
    <div class="form-group">
      <label>Describe the issue</label>
      <textarea name="complaint_details" rows="3" required placeholder="e.g. Elevator light flickering on 4th floor..."></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit Complaint</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">My Complaint History</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Details</th><th>Date Logged</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($complaints as $c): ?>
        <tr>
          <td>#<?= (int)$c['complaint_id'] ?></td>
          <td><?= e($c['complaint_details']) ?></td>
          <td><?= e($c['date_logged']) ?></td>
          <td><span class="badge <?= badge_class($c['status']) ?>"><?= e($c['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
