<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'log_entry') {
        $pdo->prepare("INSERT INTO security_logs (resident_id, entry_time) VALUES (?, NOW())")
            ->execute([(int)$_POST['resident_id']]);
        set_flash('success', 'Gate entry recorded.');
    } elseif ($action === 'log_exit') {
        $pdo->prepare("UPDATE security_logs SET exit_time = NOW() WHERE log_id = ? AND exit_time IS NULL")
            ->execute([(int)$_POST['log_id']]);
        set_flash('success', 'Gate exit timestamp recorded.');
    }
    header('Location: security.php');
    exit;
}

$residents = $pdo->query("SELECT r.resident_id, r.name, f.flat_number FROM residents r JOIN flats f ON r.flat_id = f.flat_id ORDER BY r.name")->fetchAll();
$logs = $pdo->query("
    SELECT sl.*, r.name AS resident_name, f.flat_number, b.building_name
    FROM security_logs sl
    JOIN residents r ON sl.resident_id = r.resident_id
    JOIN flats f ON r.flat_id = f.flat_id
    JOIN buildings b ON f.building_id = b.building_id
    ORDER BY sl.log_id DESC
")->fetchAll();

render_header('Security Gate Logs', 'Track resident entry and exit timestamps at the society gate.', 'security', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Record Resident Gate Entry</span></div>
  <form method="POST" style="display:flex;gap:0.85rem;flex-wrap:wrap;align-items:end;">
    <input type="hidden" name="action" value="log_entry">
    <div style="flex:1;min-width:240px;">
      <label style="display:block;font-size:0.83rem;color:var(--text-muted);margin-bottom:0.35rem;">Resident</label>
      <select name="resident_id" required>
        <?php foreach ($residents as $r): ?>
          <option value="<?= (int)$r['resident_id'] ?>"><?= e($r['name'] . ' — Flat ' . $r['flat_number']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Log Entry Now</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Entry / Exit History (<?= count($logs) ?>)</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Log ID</th><th>Resident</th><th>Flat / Building</th><th>Entry Time</th><th>Exit Time</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $l): ?>
        <tr>
          <td>#<?= (int)$l['log_id'] ?></td>
          <td><strong><?= e($l['resident_name']) ?></strong></td>
          <td><?= e($l['flat_number'] . ' (' . $l['building_name'] . ')') ?></td>
          <td><?= e($l['entry_time']) ?></td>
          <td><?= $l['exit_time'] ? e($l['exit_time']) : '<span class="badge badge-warning">Inside Premises</span>' ?></td>
          <td>
            <?php if (!$l['exit_time']): ?>
              <form method="POST">
                <input type="hidden" name="action" value="log_exit">
                <input type="hidden" name="log_id" value="<?= (int)$l['log_id'] ?>">
                <button class="btn btn-success btn-sm" type="submit">Mark Exit</button>
              </form>
            <?php else: ?>
              <span style="color:var(--text-muted);font-size:0.82rem;">Logged Out</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
