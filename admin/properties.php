<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'add_society') {
            $pdo->prepare("INSERT INTO society (society_name) VALUES (?)")->execute([trim($_POST['society_name'])]);
            set_flash('success', 'Society added.');
        } elseif ($action === 'add_building') {
            $pdo->prepare("INSERT INTO buildings (society_id, building_name) VALUES (?, ?)")
                ->execute([(int)$_POST['society_id'], trim($_POST['building_name'])]);
            set_flash('success', 'Building added.');
        } elseif ($action === 'add_flat') {
            $pdo->prepare("INSERT INTO flats (flat_number, building_id) VALUES (?, ?)")
                ->execute([trim($_POST['flat_number']), (int)$_POST['building_id']]);
            set_flash('success', 'Flat added.');
        }
    } catch (PDOException $e) {
        set_flash('danger', 'Error: Duplicate name/number or constraint violation.');
    }
    header('Location: properties.php');
    exit;
}

$societies = $pdo->query("SELECT * FROM society ORDER BY society_id")->fetchAll();
$buildings = $pdo->query("SELECT b.*, s.society_name FROM buildings b JOIN society s ON b.society_id = s.society_id ORDER BY b.building_id")->fetchAll();
$flats = $pdo->query("
    SELECT f.*, b.building_name, s.society_name,
           (SELECT COUNT(*) FROM residents r WHERE r.flat_id = f.flat_id) AS resident_count
    FROM flats f
    JOIN buildings b ON f.building_id = b.building_id
    JOIN society s ON b.society_id = s.society_id
    ORDER BY s.society_name, b.building_name, f.flat_number
")->fetchAll();

render_header('Societies, Buildings & Flats', 'Manage the 3-tier property hierarchy (Society → Building → Flat).', 'properties', $pdo);
?>
<div class="grid-2" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
  <div class="card">
    <div class="card-header"><span class="card-title">Add Society</span></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_society">
      <div class="form-group">
        <label>Society Name</label>
        <input type="text" name="society_name" required placeholder="e.g. Uttara Model Society">
      </div>
      <button class="btn btn-primary" type="submit">Add Society</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Add Building</span></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_building">
      <div class="form-group">
        <label>Society</label>
        <select name="society_id" required>
          <?php foreach ($societies as $s): ?>
            <option value="<?= (int)$s['society_id'] ?>"><?= e($s['society_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Building Name</label>
        <input type="text" name="building_name" required placeholder="e.g. Building H">
      </div>
      <button class="btn btn-primary" type="submit">Add Building</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Add Flat</span></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_flat">
      <div class="form-group">
        <label>Building</label>
        <select name="building_id" required>
          <?php foreach ($buildings as $b): ?>
            <option value="<?= (int)$b['building_id'] ?>"><?= e($b['society_name'] . ' — ' . $b['building_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Flat Number</label>
        <input type="text" name="flat_number" required placeholder="e.g. H1">
      </div>
      <button class="btn btn-primary" type="submit">Add Flat</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title">All Flats Directory (<?= count($flats) ?>)</span>
    <input type="text" data-table-search="#flatsTable" placeholder="Filter flats..." style="max-width:240px;">
  </div>
  <div class="table-wrap">
    <table id="flatsTable">
      <thead><tr><th>ID</th><th>Society</th><th>Building</th><th>Flat No.</th><th>Assigned Residents</th></tr></thead>
      <tbody>
        <?php foreach ($flats as $f): ?>
        <tr>
          <td>#<?= (int)$f['flat_id'] ?></td>
          <td><?= e($f['society_name']) ?></td>
          <td><?= e($f['building_name']) ?></td>
          <td><strong><?= e($f['flat_number']) ?></strong></td>
          <td><span class="badge badge-neutral"><?= (int)$f['resident_count'] ?> resident(s)</span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_footer(); ?>
