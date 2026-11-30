<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_facility') {
        try {
            $pdo->prepare("INSERT INTO facilities (facility_name) VALUES (?)")->execute([trim($_POST['facility_name'])]);
            set_flash('success', 'Facility added.');
        } catch (PDOException $e) {
            set_flash('danger', 'Facility already exists.');
        }
    } elseif ($action === 'update_booking') {
        $bookingId = (int)$_POST['booking_id'];
        $status    = $_POST['status'];
        if (in_array($status, ['Accepted', 'Rejected', 'Cancelled'], true)) {
            $stmt = $pdo->prepare("SELECT bk.facility_id, bk.booking_date, r.userid, fc.facility_name FROM bookings bk JOIN residents r ON bk.resident_id = r.resident_id JOIN facilities fc ON bk.facility_id = fc.facility_id WHERE bk.booking_id = ?");
            $stmt->execute([$bookingId]);
            $bk = $stmt->fetch();

            if ($bk && $status === 'Accepted') {
                $chk = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE facility_id = ? AND booking_date = ? AND status = 'Accepted' AND booking_id != ?");
                $chk->execute([(int)$bk['facility_id'], $bk['booking_date'], $bookingId]);
                if ((int)$chk->fetchColumn() > 0) {
                    set_flash('danger', 'Conflict: Another booking is already Accepted for this facility on ' . $bk['booking_date'] . '.');
                    header('Location: bookings.php');
                    exit;
                }
            }

            $pdo->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?")->execute([$status, $bookingId]);
            if ($bk) {
                notify_user($pdo, (int)$bk['userid'], "Your {$bk['facility_name']} booking on {$bk['booking_date']} is now {$status}.");
            }
            set_flash('success', "Booking #{$bookingId} updated to {$status}.");
        }
    }
    header('Location: bookings.php');
    exit;
}

$facilities = $pdo->query("SELECT * FROM facilities ORDER BY facility_id")->fetchAll();
$bookings = $pdo->query("
    SELECT bk.*, r.name AS resident_name, f.flat_number, fc.facility_name
    FROM bookings bk
    JOIN residents r ON bk.resident_id = r.resident_id
    JOIN flats f ON r.flat_id = f.flat_id
    JOIN facilities fc ON bk.facility_id = fc.facility_id
    ORDER BY FIELD(bk.status, 'Pending', 'Accepted', 'Rejected', 'Cancelled'), bk.booking_date DESC
")->fetchAll();

render_header('Facilities & Bookings', 'Manage society amenities and approve or reject resident booking requests.', 'bookings', $pdo);
?>
<div class="grid-2" style="grid-template-columns:1fr 2fr;">
  <div class="card">
    <div class="card-header"><span class="card-title">Add Facility</span></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_facility">
      <div class="form-group">
        <label>Facility Name</label>
        <input type="text" name="facility_name" required placeholder="e.g. Indoor Badminton Court">
      </div>
      <button type="submit" class="btn btn-primary">Add Facility</button>
    </form>
    <div style="margin-top:1.25rem;border-top:1px solid var(--border);padding-top:1rem;">
      <div style="font-size:0.8rem;color:var(--text-muted);font-weight:700;margin-bottom:0.5rem;">AVAILABLE FACILITIES</div>
      <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
        <?php foreach ($facilities as $fc): ?>
          <span class="badge badge-neutral"><?= e($fc['facility_name']) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Booking Requests (<?= count($bookings) ?>)</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Resident</th><th>Facility</th><th>Date</th><th>Status</th><th>Decision</th></tr></thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
          <tr>
            <td>#<?= (int)$b['booking_id'] ?></td>
            <td><?= e($b['resident_name']) ?> (<?= e($b['flat_number']) ?>)</td>
            <td><strong><?= e($b['facility_name']) ?></strong></td>
            <td><?= e($b['booking_date']) ?></td>
            <td><span class="badge <?= badge_class($b['status']) ?>"><?= e($b['status']) ?></span></td>
            <td>
              <?php if ($b['status'] === 'Pending'): ?>
                <form method="POST" style="display:inline-flex;gap:0.35rem;">
                  <input type="hidden" name="action" value="update_booking">
                  <input type="hidden" name="booking_id" value="<?= (int)$b['booking_id'] ?>">
                  <button class="btn btn-success btn-sm" name="status" value="Accepted" type="submit">Accept</button>
                  <button class="btn btn-danger btn-sm" name="status" value="Rejected" type="submit">Reject</button>
                </form>
              <?php else: ?>
                <span style="color:var(--text-muted);font-size:0.82rem;">Finalized</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php render_footer(); ?>
