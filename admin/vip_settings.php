<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['superadmin', 'admin']);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $val = isset($_POST['sawa_vip_enabled']) ? '1' : '0';
    db()->prepare("INSERT INTO settings (k,v) VALUES ('sawa_vip_enabled',?) ON DUPLICATE KEY UPDATE v=VALUES(v)")->execute([$val]);
    $msg = 'Saved';
}
$enabled = setting('sawa_vip_enabled','1') === '1';
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>VIP Settings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="p-4">
<div class="container">
  <h2>VIP Subscription Button</h2>
  <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <form method="post">
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" name="sawa_vip_enabled" id="vip" <?= $enabled ? 'checked' : '' ?>>
      <label class="form-check-label" for="vip">Enable floating VIP button</label>
    </div>
    <button class="btn btn-primary" type="submit">Save</button>
  </form>
  <p class="mt-3"><a href="index.php">Back to admin</a></p>
</div></body></html>