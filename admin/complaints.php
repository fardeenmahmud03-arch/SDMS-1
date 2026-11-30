<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complaint_id'])) {
    $cid = (int)$_POST['complaint_id'];
    $pdo->prepare("UPDATE complaints SET status = 'Resolved' WHERE complaint_id = ?")->execute([$cid]);
    $stmt = $pdo->prepare("SELECT r.userid FROM complaints c JOIN residents r ON c.resident_id = r.resident_id WHERE c.complaint_id = ?");
    $stmt->execute([$cid]);
    if ($uid = $stmt->fetchColumn()) {
        notify_user($pdo, (int)$uid, "Your complaint #{$cid} has been marked Resolved by Admin.");
    }
    set_flash('success', "Complaint #{$cid} marked Resolved.");
    header('Location: complaints.php');
    exit;
}

$complaints = $pdo->query("
    SELECT c.*, r.name AS resident_name, f.flat_number, b.building_name
    FROM complaints c
    JOIN residents r ON c.resident_id = r.resident_id
    JOIN flats f ON r.flat_id = f.flat_id
    JOIN buildings b ON f.building_id = b.building_id
    ORDER BY FIELD(c.status, 'Pending', 'Resolved'), c.date_logged DESC
")->fetchAll();

render_header('Resident Complaints', 'Review and resolve maintenance and neighborhood complaints.', 'complaints', $pdo);
?>
<div class="card">
  <div class="card-header"><span class="card-title">All Logged Complaints (<?= count($complaints) ?>)</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Resident & Flat</th><th>Details</th><th>Date Logged</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($complaints as $c): ?>
        <tr>
          <td>#<?= (int)$c['complaint_id'] ?></td>
          <td><strong><?= e($c['resident_name']) ?></strong><br><small style="color:var(--text-muted);"><?= e($c['building_name'] . ' • Flat ' . $c['flat_number']) ?></small></td>
          <td><?= e($c['complaint_details']) ?></td>
          <td><?= e($c['date_logged']) ?></td>
          <td><span class="badge <?= badge_class($c['status']) ?>"><?= e($c['status']) ?></span></td>
          <td>
            <?php if ($c['status'] === 'Pending'): ?>
              <form method="POST">
                <input type="hidden" name="complaint_id" value="<?= (int)$c['complaint_id'] ?>">
                <button class="btn btn-success btn-sm" type="submit">Mark Resolved</button>
              </form>
            <?php else: ?>
              <span style="color:var(--text-muted);font-size:0.82rem;">Completed</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
