<?php
require_once __DIR__ . '/auth.php';
require_admin();
$active = 'rescue-homes.php';
$adminTitle = 'Rescue Homes';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id && in_array($status, ['pending','verified','rejected'], true)) {
        $pdo->prepare("UPDATE rescue_homes SET status=? WHERE id=?")->execute([$status, $id]);
        set_flash('success', 'Home status updated to ' . $status . '.');
    }
    header('Location: ' . url('admin/rescue-homes.php' . (!empty($_POST['filter']) ? '?status=' . urlencode($_POST['filter']) : '')));
    exit;
}

$filter = $_GET['status'] ?? '';
if (in_array($filter, ['pending','verified','rejected'], true)) {
    $stmt = $pdo->prepare("SELECT * FROM rescue_homes WHERE status=? ORDER BY created_at DESC");
    $stmt->execute([$filter]);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query("SELECT * FROM rescue_homes ORDER BY FIELD(status,'pending','verified','rejected'), created_at DESC")->fetchAll();
}

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="rescue-homes.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['Home Name', 'Contact Person', 'Phone', 'Email', 'Location', 'County', 'Children Count', 'Registration No', 'Status', 'Description', 'Created At']);
  foreach ($rows as $h) {
    fputcsv($out, [
      $h['home_name'],
      $h['contact_person'],
      $h['phone'],
      $h['email'] ?? '',
      $h['location'],
      $h['county'],
      $h['children_count'],
      $h['registration_no'] ?? '',
      $h['status'],
      $h['description'] ?? '',
      $h['created_at']
    ]);
  }
  fclose($out);
  exit;
}
require __DIR__ . '/layout.php';
?>
<div class="flex flex-wrap items-center justify-between gap-2 mb-5">
  <div class="flex flex-wrap gap-2">
    <?php $filters = ['' => 'All', 'pending'=>'Pending', 'verified'=>'Verified', 'rejected'=>'Rejected'];
    foreach ($filters as $key => $label): $is = $filter === $key; ?>
      <a href="<?= url('admin/rescue-homes.php' . ($key ? '?status=' . $key : '')) ?>" class="px-4 py-2 rounded-xl text-sm font-medium border transition <?= $is ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-slate-600 border-slate-200 hover:border-orange-400' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <a href="<?= url('admin/rescue-homes.php') ?>?export=csv<?= $filter ? '&status=' . urlencode($filter) : '' ?>" class="inline-flex items-center gap-2 text-sm font-medium text-orange-600 hover:text-orange-700">
    <i data-lucide="download" class="w-4 h-4"></i> Export CSV
  </a>
</div>

<div class="grid gap-4 md:grid-cols-2">
  <?php if(!$rows): ?><p class="text-slate-400">No rescue homes found.</p><?php endif; ?>
  <?php foreach ($rows as $h): ?>
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 class="font-bold text-slate-900 text-lg"><?= e($h['home_name']) ?></h3>
        <p class="text-sm text-slate-500"><?= e($h['location']) ?>, <?= e($h['county']) ?></p>
      </div>
      <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full <?= status_badge($h['status']) ?>"><?= e($h['status']) ?></span>
    </div>
    <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
      <div><dt class="text-slate-400">Contact</dt><dd class="font-medium text-slate-700"><?= e($h['contact_person']) ?></dd></div>
      <div><dt class="text-slate-400">Phone</dt><dd class="font-medium text-slate-700"><?= e($h['phone']) ?></dd></div>
      <div><dt class="text-slate-400">Children</dt><dd class="font-medium text-slate-700"><?= (int)$h['children_count'] ?></dd></div>
      <div><dt class="text-slate-400">Reg. No.</dt><dd class="font-medium text-slate-700"><?= e($h['registration_no'] ?: '—') ?></dd></div>
    </dl>
    <?php if ($h['description']): ?><p class="mt-3 text-sm text-slate-600 bg-slate-50 rounded-lg p-3"><?= e($h['description']) ?></p><?php endif; ?>
    <div class="mt-4 flex flex-wrap items-center gap-2">
      <a href="<?= whatsapp_link($h['whatsapp'] ?: $h['phone'], 'Hello ' . $h['contact_person'] . ', this is Timsy Food Rescue. We are reviewing your home registration for verification.') ?>" target="_blank" class="inline-flex items-center gap-1.5 bg-[#25D366] text-white text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp</a>
      <?php if ($h['email']): ?><a href="mailto:<?= e($h['email']) ?>" class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="mail" class="w-4 h-4"></i> Email</a><?php endif; ?>
      <div class="flex-1"></div>
      <?php if ($h['status'] !== 'verified'): ?>
      <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$h['id'] ?>"><input type="hidden" name="filter" value="<?= e($filter) ?>"><input type="hidden" name="status" value="verified">
        <button class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="check" class="w-4 h-4"></i> Verify</button>
      </form>
      <?php endif; ?>
      <?php if ($h['status'] !== 'rejected'): ?>
      <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$h['id'] ?>"><input type="hidden" name="filter" value="<?= e($filter) ?>"><input type="hidden" name="status" value="rejected">
        <button class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="x" class="w-4 h-4"></i> Reject</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/layout_end.php'; ?>
