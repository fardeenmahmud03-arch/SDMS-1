<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_resident();

$userId = (int)$_SESSION['userid'];
$resStmt = $pdo->prepare("SELECT resident_id FROM residents WHERE userid = ?");
$resStmt->execute([$userId]);
$resId = (int)$resStmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $resId > 0) {
    $payId  = (int)$_POST['payment_id'];
    $method = trim($_POST['method'] ?? 'bKash');

    $chk = $pdo->prepare("SELECT payment_name, amount FROM payments WHERE payment_id = ? AND resident_id = ? AND status = 'Pending'");
    $chk->execute([$payId, $resId]);
    $payRow = $chk->fetch();

    if ($payRow) {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE payments SET status = 'Paid' WHERE payment_id = ?")->execute([$payId]);
        $pdo->prepare("INSERT INTO transactions (payment_id, transaction_date, method) VALUES (?, CURRENT_DATE, ?)")
            ->execute([$payId, $method]);
        notify_user($pdo, $userId, "Payment confirmed: {$payRow['payment_name']} (BDT {$payRow['amount']}) via {$method}.");
        $pdo->commit();
        set_flash('success', 'Payment successful! Transaction receipt generated.');
    }
    header('Location: payments.php');
    exit;
}

$payments = [];
if ($resId > 0) {
    $stmt = $pdo->prepare("
        SELECT p.*, t.transaction_id, t.transaction_date, t.method
        FROM payments p
        LEFT JOIN transactions t ON t.payment_id = p.payment_id
        WHERE p.resident_id = ?
        ORDER BY FIELD(p.status, 'Pending', 'Paid'), p.payment_date ASC
    ");
    $stmt->execute([$resId]);
    $payments = $stmt->fetchAll();
}

render_header('My Bills & Payments', 'View pending maintenance/rent bills and settle payments online.', 'payments', $pdo);
?>
<div class="card">
  <div class="card-header"><span class="card-title">My Invoices & Payment History</span></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Invoice #</th><th>Description</th><th>Due Date</th><th>Amount</th><th>Status</th><th>Action / Receipt</th></tr></thead>
      <tbody>
        <?php foreach ($payments as $p): ?>
        <tr>
          <td>#<?= (int)$p['payment_id'] ?></td>
          <td><strong><?= e($p['payment_name']) ?></strong></td>
          <td><?= e($p['payment_date']) ?></td>
          <td>৳<?= number_format((float)$p['amount'], 2) ?></td>
          <td><span class="badge <?= badge_class($p['status']) ?>"><?= e($p['status']) ?></span></td>
          <td>
            <?php if ($p['status'] === 'Pending'): ?>
              <form method="POST" style="display:inline-flex;gap:0.4rem;">
                <input type="hidden" name="payment_id" value="<?= (int)$p['payment_id'] ?>">
                <select name="method" style="width:auto;padding:0.32rem 0.55rem;font-size:0.82rem;">
                  <option>bKash</option>
                  <option>Nagad</option>
                  <option>Card</option>
                  <option>Bank Transfer</option>
                </select>
                <button class="btn btn-primary btn-sm" type="submit">Pay Now</button>
              </form>
            <?php else: ?>
              <span style="font-size:0.82rem;color:var(--text-muted);">
                Receipt #<?= (int)$p['transaction_id'] ?> • <?= e($p['method']) ?> (<?= e($p['transaction_date']) ?>)
              </span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$payments): ?><tr><td colspan="6" style="color:var(--text-muted);">No invoices found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
