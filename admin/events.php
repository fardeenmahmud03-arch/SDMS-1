<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_event') {
        $pdo->prepare("INSERT INTO events (society_id, event_name, event_date) VALUES (?, ?, ?)")
            ->execute([(int)$_POST['society_id'], trim($_POST['event_name']), $_POST['event_date']]);
        set_flash('success', 'Society event scheduled.');
    } elseif ($action === 'delete_event') {
        $pdo->prepare("DELETE FROM events WHERE event_id = ?")->execute([(int)$_POST['event_id']]);
        set_flash('success', 'Event removed.');
    }
    header('Location: events.php');
    exit;
}

$societies = $pdo->query("SELECT * FROM society ORDER BY society_name")->fetchAll();
$events = $pdo->query("
    SELECT e.*, s.society_name
    FROM events e JOIN society s ON e.society_id = s.society_id
    ORDER BY e.event_date DESC
")->fetchAll();

render_header('Society Events', 'Schedule and publish community celebrations, meetings, and drives.', 'events', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Schedule New Event</span></div>
  <form method="POST">
    <input type="hidden" name="action" value="add_event">
    <div class="form-grid">
      <div class="form-group">
        <label>Host Society</label>
        <select name="society_id" required>
          <?php foreach ($societies as $s): ?>
            <option value="<?= (int)$s['society_id'] ?>"><?= e($s['society_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Event Name</label>
        <input type="text" name="event_name" required placeholder="e.g. Annual Cultural Night">
      </div>
      <div class="form-group">
        <label>Event Date</label>
        <input type="date" name="event_date" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Publish Event</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Scheduled Events (<?= count($events) ?>)</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Event Name</th><th>Society</th><th>Date</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($events as $ev): ?>
        <tr>
          <td>#<?= (int)$ev['event_id'] ?></td>
          <td><strong><?= e($ev['event_name']) ?></strong></td>
          <td><?= e($ev['society_name']) ?></td>
          <td><?= e($ev['event_date']) ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('Delete this event?');">
              <input type="hidden" name="action" value="delete_event">
              <input type="hidden" name="event_id" value="<?= (int)$ev['event_id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
