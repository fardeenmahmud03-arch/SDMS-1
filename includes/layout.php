<?php
function render_header(string $title, string $subtitle, string $activePage, PDO $pdo): void {
    $role = current_role();
    $userId = (int)$_SESSION['userid'];
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND status = 'unread'");
    $stmt->execute([$userId]);
    $unreadCount = (int)$stmt->fetchColumn();
    $flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> — SDMS</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-icon">S</div>
      <div>
        <div>SDMS</div>
        <div style="font-size:0.72rem;color:var(--text-muted);font-weight:500;"><?= strtoupper(e($role)) ?> PANEL</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <?php if ($role === 'admin'): ?>
        <div class="nav-section-label">Overview</div>
        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
        <a class="nav-link <?= $activePage === 'notifications' ? 'active' : '' ?>" href="notifications.php">
          <span>Notifications</span>
          <?php if ($unreadCount > 0): ?><span class="badge badge-warning"><?= $unreadCount ?></span><?php endif; ?>
        </a>

        <div class="nav-section-label">Property & People</div>
        <a class="nav-link <?= $activePage === 'properties' ? 'active' : '' ?>" href="properties.php">Societies, Buildings & Flats</a>
        <a class="nav-link <?= $activePage === 'residents' ? 'active' : '' ?>" href="residents.php">Residents & Roles</a>
        <a class="nav-link <?= $activePage === 'staff' ? 'active' : '' ?>" href="staff.php">Building Staff</a>

        <div class="nav-section-label">Finance & Operations</div>
        <a class="nav-link <?= $activePage === 'payments' ? 'active' : '' ?>" href="payments.php">Payments & Transactions</a>
        <a class="nav-link <?= $activePage === 'bookings' ? 'active' : '' ?>" href="bookings.php">Facilities & Bookings</a>
        <a class="nav-link <?= $activePage === 'complaints' ? 'active' : '' ?>" href="complaints.php">Complaints</a>
        <a class="nav-link <?= $activePage === 'events' ? 'active' : '' ?>" href="events.php">Society Events</a>
        <a class="nav-link <?= $activePage === 'security' ? 'active' : '' ?>" href="security.php">Security Gate Logs</a>
      <?php else: ?>
        <div class="nav-section-label">Resident Menu</div>
        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">My Dashboard</a>
        <a class="nav-link <?= $activePage === 'payments' ? 'active' : '' ?>" href="payments.php">My Bills & Payments</a>
        <a class="nav-link <?= $activePage === 'bookings' ? 'active' : '' ?>" href="bookings.php">Facility Bookings</a>
        <a class="nav-link <?= $activePage === 'complaints' ? 'active' : '' ?>" href="complaints.php">My Complaints</a>
        <a class="nav-link <?= $activePage === 'events' ? 'active' : '' ?>" href="events.php">Society Events & Staff</a>
        <a class="nav-link <?= $activePage === 'profile' ? 'active' : '' ?>" href="profile.php">Profile & Emergency Contacts</a>
        <a class="nav-link <?= $activePage === 'notifications' ? 'active' : '' ?>" href="notifications.php">
          <span>Notifications</span>
          <?php if ($unreadCount > 0): ?><span class="badge badge-warning"><?= $unreadCount ?></span><?php endif; ?>
        </a>
      <?php endif; ?>
    </nav>

    <div style="border-top:1px solid var(--border);padding-top:1rem;margin-top:1rem;">
      <div style="font-size:0.86rem;font-weight:700;"><?= e($_SESSION['name']) ?></div>
      <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.65rem;">@<?= e($_SESSION['username']) ?></div>
      <a href="../logout.php" class="btn btn-secondary btn-sm" style="width:100%;">Sign Out</a>
    </div>
  </aside>

  <main class="main-area">
    <div class="topbar">
      <div>
        <h1><?= e($title) ?></h1>
        <p><?= e($subtitle) ?></p>
      </div>
      <a href="../index.php" class="btn btn-secondary btn-sm">Public Home</a>
    </div>
    <?php if ($flash): ?>
      <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
<?php
}

function render_footer(): void {
?>
  </main>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
<?php
}
