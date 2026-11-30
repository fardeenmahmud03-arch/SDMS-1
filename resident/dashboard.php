<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_resident();

$userId = (int)$_SESSION['userid'];
$stmt = $pdo->prepare("
    SELECT r.*, f.flat_number, b.building_name, b.building_id, s.society_name, s.society_id
    FROM residents r
    JOIN flats f ON r.flat_id = f.flat_id
    JOIN buildings b ON f.building_id = b.building_id
    JOIN society s ON b.society_id = s.society_id
    WHERE r.userid = ?
    LIMIT 1
");
$stmt->execute([$userId]);
$resident = $stmt->fetch();

render_header('Resident Dashboard', 'Your flat overview, pending dues, bookings, and community updates.', 'dashboard', $pdo);

if (!$resident): ?>
  <div class="alert alert-info">
    Your user account is active, but an Admin has not yet assigned your profile to a flat in the <code>residents</code> table. Please contact Society Admin.
  </div>
<?php
  render_footer();
  exit;
endif;

$resId = (int)$resident['resident_id'];
$pendingDues = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM payments WHERE resident_id = ? AND status = 'Pending'");
$pendingDues->execute([$resId]);
$dueTotal = (float)$pendingDues->fetchColumn();

$activeBookings = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE resident_id = ? AND status IN ('Pending','Accepted')");
$activeBookings->execute([$resId]);
$bookingCount = (int)$activeBookings->fetchColumn();

$openComplaints = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE resident_id = ? AND status = 'Pending'");
$openComplaints->execute([$resId]);
$complaintCount = (int)$openComplaints->fetchColumn();

$eventsStmt = $pdo->prepare("SELECT * FROM events WHERE society_id = ? ORDER BY event_date ASC");
$eventsStmt->execute([(int)$resident['society_id']]);
$events = $eventsStmt->fetchAll();

$logsStmt = $pdo->prepare("SELECT * FROM security_logs WHERE resident_id = ? ORDER BY log_id DESC LIMIT 5");
$logsStmt->execute([$resId]);
$logs = $logsStmt->fetchAll();
?>
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">My Residence</div>
    <div class="stat-value">Flat <?= e($resident['flat_number']) ?></div>
    <div class="stat-foot"><?= e($resident['building_name'] . ' • ' . $resident['society_name']) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Pending Dues</div>
    <div class="stat-value" style="color:<?= $dueTotal > 0 ? 'var(--warning)' : 'var(--success)' ?>;">৳<?= number_format($dueTotal, 2) ?></div>
    <div class="stat-foot"><a href="payments.php">Pay or view invoices &rarr;</a></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Active Bookings</div>
    <div class="stat-value"><?= $bookingCount ?></div>
    <div class="stat-foot"><a href="bookings.php">Book a facility &rarr;</a></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Open Complaints</div>
    <div class="stat-value"><?= $complaintCount ?></div>
    <div class="stat-foot"><a href="complaints.php">Submit a complaint &rarr;</a></div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header"><span class="card-title">Upcoming Events in <?= e($resident['society_name']) ?></span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Event</th><th>Date</th></tr></thead>
        <tbody>
          <?php foreach ($events as $ev): ?>
          <tr>
            <td><strong><?= e($ev['event_name']) ?></strong></td>
            <td><span class="badge badge-neutral"><?= e($ev['event_date']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">My Recent Gate Security Logs</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Entry Time</th><th>Exit Time</th></tr></thead>
        <tbody>
          <?php foreach ($logs as $l): ?>
          <tr>
            <td><?= e($l['entry_time']) ?></td>
            <td><?= $l['exit_time'] ? e($l['exit_time']) : '<span class="badge badge-warning">Inside</span>' ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (!$logs): ?><tr><td colspan="2" style="color:var(--text-muted);">No gate entries recorded yet.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php render_footer(); ?>
