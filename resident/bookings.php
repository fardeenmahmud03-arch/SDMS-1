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
    $action = $_POST['action'] ?? '';
    if ($action === 'book') {
        $facId = (int)$_POST['facility_id'];
        $bDate = $_POST['booking_date'];

        $chk = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE facility_id = ? AND booking_date = ? AND status = 'Accepted'");
        $chk->execute([$facId, $bDate]);
        if ((int)$chk->fetchColumn() > 0) {
            set_flash('danger', 'That facility is already booked and Accepted for ' . $bDate . '. Pick another date.');
        } else {
            $pdo->prepare("INSERT INTO bookings (resident_id, facility_id, booking_date, status) VALUES (?, ?, ?, 'Pending')")
                ->execute([$resId, $facId, $bDate]);
            $admins = $pdo->query("SELECT userid FROM user_roles WHERE role = 'admin'")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($admins as $aid) {
                notify_user($pdo, (int)$aid, "New facility booking request from {$res['name']} for {$bDate}.");
            }
            set_flash('success', 'Booking request submitted (Status: Pending).');
        }
    } elseif ($action === 'cancel') {
        $bkId = (int)$_POST['booking_id'];
        $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE booking_id = ? AND resident_id = ? AND status = 'Pending'")
            ->execute([$bkId, $resId]);
        set_flash('success', 'Pending booking cancelled.');
    }
    header('Location: bookings.php');
    exit;
}

$facilities = $pdo->query("SELECT * FROM facilities ORDER BY facility_name")->fetchAll();
$myBookings = [];
if ($resId > 0) {
    $stmt = $pdo->prepare("
        SELECT bk.*, fc.facility_name
        FROM bookings bk JOIN facilities fc ON bk.facility_id = fc.facility_id
        WHERE bk.resident_id = ?
        ORDER BY bk.booking_id DESC
    ");
    $stmt->execute([$resId]);
    $myBookings = $stmt->fetchAll();
}

render_header('Facility Bookings', 'Reserve society amenities and track admin approval status.', 'bookings', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Request a Facility Reservation</span></div>
  <form method="POST">
    <input type="hidden" name="action" value="book">
    <div class="form-grid">
      <div class="form-group">
        <label>Select Facility</label>
        <select name="facility_id" required>
          <?php foreach ($facilities as $fc): ?>
            <option value="<?= (int)$fc['facility_id'] ?>"><?= e($fc['facility_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Preferred Date</label>
        <input type="date" name="booking_date" required min="<?= date('Y-m-d') ?>">
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Submit Booking Request</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">My Booking History</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Booking #</th><th>Facility</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($myBookings as $b): ?>
        <tr>
          <td>#<?= (int)$b['booking_id'] ?></td>
          <td><strong><?= e($b['facility_name']) ?></strong></td>
          <td><?= e($b['booking_date']) ?></td>
          <td><span class="badge <?= badge_class($b['status']) ?>"><?= e($b['status']) ?></span></td>
          <td>
            <?php if ($b['status'] === 'Pending'): ?>
              <form method="POST">
                <input type="hidden" name="action" value="cancel">
                <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Cancel</button>
              </form>
            <?php else: ?>
              <span style="color:var(--text-muted);font-size:0.82rem;">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
