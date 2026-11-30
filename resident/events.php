<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_resident();

$events = $pdo->query("SELECT e.*, s.society_name FROM events e JOIN society s ON e.society_id = s.society_id ORDER BY e.event_date ASC")->fetchAll();
$staff = $pdo->query("SELECT st.*, b.building_name, s.society_name FROM staff st JOIN buildings b ON st.building_id = b.building_id JOIN society s ON b.society_id = s.society_id ORDER BY s.society_name, b.building_name")->fetchAll();

render_header('Society Events & Building Staff', 'Community calendar and building support staff directory.', 'events', $pdo);
?>
<div class="grid-2">
  <div class="card">
    <div class="card-header"><span class="card-title">Society Events Calendar</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Event Name</th><th>Society</th><th>Date</th></tr></thead>
        <tbody>
          <?php foreach ($events as $ev): ?>
          <tr>
            <td><strong><?= e($ev['event_name']) ?></strong></td>
            <td><?= e($ev['society_name']) ?></td>
            <td><span class="badge badge-neutral"><?= e($ev['event_date']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Building Support Staff</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Role</th><th>Building</th></tr></thead>
        <tbody>
          <?php foreach ($staff as $st): ?>
          <tr>
            <td><strong><?= e($st['name']) ?></strong></td>
            <td><span class="badge badge-neutral"><?= e($st['role']) ?></span></td>
            <td><?= e($st['building_name'] . ' (' . $st['society_name'] . ')') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php render_footer(); ?>
