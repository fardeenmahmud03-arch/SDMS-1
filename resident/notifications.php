<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_resident();

$userId = (int)$_SESSION['userid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'mark_all_read') {
    $pdo->prepare("UPDATE notifications SET status = 'read' WHERE user_id = ?")->execute([$userId]);
    set_flash('success', 'All notifications marked as read.');
    header('Location: notifications.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$notes = $stmt->fetchAll();

render_header('My Notifications', 'Payment reminders, booking updates, and society notices.', 'notifications', $pdo);
?>
<div class="card">
  <div class="card-header">
    <span class="card-title">Inbox (<?= count($notes) ?>)</span>
    <form method="POST">
      <input type="hidden" name="action" value="mark_all_read">
      <button class="btn btn-secondary btn-sm" type="submit">Mark All Read</button>
    </form>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Message</th><th>Received</th><th>Status</th></tr></thead>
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
