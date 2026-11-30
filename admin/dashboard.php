<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

$stats = [
    'residents' => (int)$pdo->query("SELECT COUNT(*) FROM residents")->fetchColumn(),
    'flats' => (int)$pdo->query("SELECT COUNT(*) FROM flats")->fetchColumn(),
    'pending_amount' => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = 'Pending'")->fetchColumn(),
    'collected_amount' => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = 'Paid'")->fetchColumn(),
    'open_complaints' => (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Pending'")->fetchColumn(),
    'pending_bookings' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'Pending'")->fetchColumn(),
    'inside_now' => (int)$pdo->query("SELECT COUNT(*) FROM security_logs WHERE exit_time IS NULL")->fetchColumn(),
];

$recentPayments = $pdo->query("
    SELECT p.*, r.name AS resident_name, f.flat_number
    FROM payments p
    JOIN residents r ON p.resident_id = r.resident_id
    JOIN flats f ON r.flat_id = f.flat_id
    ORDER BY p.payment_id DESC LIMIT 6
")->fetchAll();

$recentBookings = $pdo->query("
    SELECT bk.*, r.name AS resident_name, fc.facility_name
    FROM bookings bk
    JOIN residents r ON bk.resident_id = r.resident_id
    JOIN facilities fc ON bk.facility_id = fc.facility_id
    ORDER BY bk.booking_id DESC LIMIT 6
")->fetchAll();

render_header('Admin Dashboard', 'Complete overview of societies, finances, bookings, and security.', 'dashboard', $pdo);
?>
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Active Residents</div>
    <div class="stat-value"><?= $stats['residents'] ?></div>
    <div class="stat-foot">Across <?= $stats['flats'] ?> registered flats</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Collected Revenue</div>
    <div class="stat-value" style="color:var(--success);">৳<?= number_format($stats['collected_amount'], 2) ?></div>
    <div class="stat-foot">Pending: ৳<?= number_format($stats['pending_amount'], 2) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Pending Bookings</div>
    <div class="stat-value" style="color:var(--warning);"><?= $stats['pending_bookings'] ?></div>
    <div class="stat-foot"><a href="bookings.php">Review requests &rarr;</a></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Open Complaints</div>
    <div class="stat-value" style="color:var(--danger);"><?= $stats['open_complaints'] ?></div>
    <div class="stat-foot"><a href="complaints.php">Resolve issues &rarr;</a></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Residents Inside Gate</div>
    <div class="stat-value"><?= $stats['inside_now'] ?></div>
    <div class="stat-foot"><a href="security.php">Open security logs &rarr;</a></div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <span class="card-title">Recent Invoices & Payments</span>
      <a href="payments.php" class="btn btn-secondary btn-sm">Manage All</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Resident</th><th>Flat</th><th>Title</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recentPayments as $p): ?>
          <tr>
            <td><?= e($p['resident_name']) ?></td>
            <td><?= e($p['flat_number']) ?></td>
            <td><?= e($p['payment_name']) ?></td>
            <td>৳<?= number_format((float)$p['amount'], 2) ?></td>
            <td><span class="badge <?= badge_class($p['status']) ?>"><?= e($p['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title">Recent Facility Bookings</span>
      <a href="bookings.php" class="btn btn-secondary btn-sm">Manage All</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Resident</th><th>Facility</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recentBookings as $b): ?>
          <tr>
            <td><?= e($b['resident_name']) ?></td>
            <td><?= e($b['facility_name']) ?></td>
            <td><?= e($b['booking_date']) ?></td>
            <td><span class="badge <?= badge_class($b['status']) ?>"><?= e($b['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php render_footer(); ?>
