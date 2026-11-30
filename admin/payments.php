<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create_invoice') {
        $target = $_POST['target'] ?? 'single';
        $title  = trim($_POST['payment_name']);
        $date   = $_POST['payment_date'];
        $amount = (float)$_POST['amount'];

        if ($amount > 0) {
            if ($target === 'all') {
                $resRows = $pdo->query("SELECT resident_id, userid FROM residents")->fetchAll();
                $ins = $pdo->prepare("INSERT INTO payments (resident_id, payment_name, payment_date, amount, status) VALUES (?, ?, ?, ?, 'Pending')");
                foreach ($resRows as $r) {
                    $ins->execute([(int)$r['resident_id'], $title, $date, $amount]);
                    notify_user($pdo, (int)$r['userid'], "New invoice: {$title} (BDT {$amount}), due {$date}.");
                }
                set_flash('success', 'Invoice issued to all ' . count($resRows) . ' residents.');
            } else {
                $resId = (int)$_POST['resident_id'];
                $pdo->prepare("INSERT INTO payments (resident_id, payment_name, payment_date, amount, status) VALUES (?, ?, ?, ?, 'Pending')")
                    ->execute([$resId, $title, $date, $amount]);
                $uid = $pdo->prepare("SELECT userid FROM residents WHERE resident_id = ?");
                $uid->execute([$resId]);
                if ($u = $uid->fetchColumn()) {
                    notify_user($pdo, (int)$u, "New invoice: {$title} (BDT {$amount}), due {$date}.");
                }
                set_flash('success', 'Invoice created.');
            }
        }
    } elseif ($action === 'mark_paid') {
        $payId  = (int)$_POST['payment_id'];
        $method = trim($_POST['method'] ?? 'Cash');
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE payments SET status = 'Paid' WHERE payment_id = ?")->execute([$payId]);
        $pdo->prepare("INSERT INTO transactions (payment_id, transaction_date, method) VALUES (?, CURRENT_DATE, ?)")
            ->execute([$payId, $method ?: 'Cash']);
        $pdo->commit();
        set_flash('success', "Payment #{$payId} marked Paid & transaction logged.");
    }
    header('Location: payments.php');
    exit;
}

$residents = $pdo->query("SELECT r.resident_id, r.name, f.flat_number FROM residents r JOIN flats f ON r.flat_id = f.flat_id ORDER BY r.name")->fetchAll();
$payments = $pdo->query("
    SELECT p.*, r.name AS resident_name, f.flat_number, t.transaction_id, t.transaction_date, t.method
    FROM payments p
    JOIN residents r ON p.resident_id = r.resident_id
    JOIN flats f ON r.flat_id = f.flat_id
    LEFT JOIN transactions t ON t.payment_id = p.payment_id
    ORDER BY p.payment_id DESC
")->fetchAll();

render_header('Payments & Transactions', 'Issue maintenance/rent bills and settle payments with transaction records.', 'payments', $pdo);
?>
<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-header"><span class="card-title">Issue New Payment Invoice</span></div>
  <form method="POST">
    <input type="hidden" name="action" value="create_invoice">
    <div class="form-grid">
      <div class="form-group">
        <label>Recipient Scope</label>
        <select name="target">
          <option value="single">Single Resident</option>
          <option value="all">Broadcast to ALL Residents</option>
        </select>
      </div>
      <div class="form-group">
        <label>Resident (if single)</label>
        <select name="resident_id">
          <?php foreach ($residents as $r): ?>
            <option value="<?= (int)$r['resident_id'] ?>"><?= e($r['name'] . ' (Flat ' . $r['flat_number'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Payment Title</label>
        <input type="text" name="payment_name" required placeholder="e.g. Monthly Maintenance">
      </div>
      <div class="form-group">
        <label>Amount (BDT)</label>
        <input type="number" step="0.01" min="1" name="amount" required placeholder="2500.00">
      </div>
      <div class="form-group">
        <label>Due Date</label>
        <input type="date" name="payment_date" required value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Generate Invoice</button>
  </form>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">All Invoices & Settled Transactions</span>
    <input type="text" data-table-search="#payTable" placeholder="Search invoices..." style="max-width:240px;">
  </div>
  <div class="table-wrap">
    <table id="payTable">
      <thead><tr><th>ID</th><th>Resident</th><th>Flat</th><th>Title</th><th>Due Date</th><th>Amount</th><th>Status</th><th>Transaction</th></tr></thead>
      <tbody>
        <?php foreach ($payments as $p): ?>
        <tr>
          <td>#<?= (int)$p['payment_id'] ?></td>
          <td><?= e($p['resident_name']) ?></td>
          <td><?= e($p['flat_number']) ?></td>
          <td><strong><?= e($p['payment_name']) ?></strong></td>
          <td><?= e($p['payment_date']) ?></td>
          <td>৳<?= number_format((float)$p['amount'], 2) ?></td>
          <td><span class="badge <?= badge_class($p['status']) ?>"><?= e($p['status']) ?></span></td>
          <td>
            <?php if ($p['status'] === 'Paid'): ?>
              <span style="font-size:0.82rem;color:var(--text-muted);">
                TXN #<?= (int)$p['transaction_id'] ?> • <?= e($p['method']) ?> (<?= e($p['transaction_date']) ?>)
              </span>
            <?php else: ?>
              <form method="POST" style="display:inline-flex;gap:0.35rem;">
                <input type="hidden" name="action" value="mark_paid">
                <input type="hidden" name="payment_id" value="<?= (int)$p['payment_id'] ?>">
                <select name="method" style="padding:0.3rem 0.5rem;font-size:0.8rem;width:auto;">
                  <option>Cash</option>
                  <option>bKash</option>
                  <option>Nagad</option>
                  <option>Bank Transfer</option>
                </select>
                <button class="btn btn-success btn-sm" type="submit">Settle</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
