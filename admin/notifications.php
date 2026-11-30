<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

$userId = (int)$_SESSION['userid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'mark_all_read') {
        $pdo->prepare("UPDATE notifications SET status = 'read' WHERE user_id = ?")->execute([$userId]);
        set_flash('success', 'All notifications marked as read.');
    } elseif (($_POST['action'] ?? '') === 'broadcast') {
        $msg = trim($_POST['message'] ?? '');
        if ($msg !== '') {
            $uids = $pdo->query("SELECT userid FROM users")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($uids as $uid) {
                notify_user($pdo, (int)$uid, $msg);
            }
            set_flash('success', 'Broadcast sent to all users.');
        }
    }
    header('Location: notifications.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$notes = $stmt->fetchAll();

render_header('Notifications & Broadcasts', 'View system alerts and send announcements to all residents.', 'notifications', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Send Broadcast Announcement</span></div>
  <form method="POST" style="display:flex;gap:0.85rem;flex-wrap:wrap;">
    <input type="hidden" name="action" value="broadcast">
    <input type="text" name="message" required placeholder="Type announcement for all society users..." style="flex:1;min-width:260px;">
    <button class="btn btn-primary" type="submit">Send Broadcast</button>
  </form>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">My Admin Notifications (<?= count($notes) ?>)</span>
    <form method="POST">
      <input type="hidden" name="action" value="mark_all_read">
      <button class="btn btn-secondary btn-sm" type="submit">Mark All Read</button>
    </form>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Message</th><th>Timestamp</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($notes as $n): ?>
        <tr>
          <td><?= e($n['message']) ?></td>
          <td><?= e($n['created_at']) ?></td>
          <td><span class="badge <?= badge_class($n['status']) ?>"><?= e($n['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
