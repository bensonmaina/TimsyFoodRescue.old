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
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <div class="flex flex-wrap gap-2">
    <?php $filters = ['' => 'All', 'pending'=>'Pending', 'verified'=>'Verified', 'rejected'=>'Rejected'];
    foreach ($filters as $key => $label): $is = $filter === $key; ?>
      <a href="<?= url('admin/rescue-homes.php' . ($key ? '?status=' . $key : '')) ?>" class="px-5 py-2.5 rounded-2xl text-sm font-semibold border transition-all duration-200 <?= $is ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white border-orange-500 shadow-lg shadow-orange-500/25' : 'bg-white text-slate-600 border-slate-200 hover:border-orange-400 hover:bg-orange-50' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <a href="<?= url('admin/rescue-homes.php') ?>?export=csv<?= $filter ? '&status=' . urlencode($filter) : '' ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 px-4 py-2.5 rounded-xl hover:bg-orange-100 transition-all duration-200">
    <i data-lucide="download" class="w-4 h-4"></i> 
    <span>Export CSV</span>
  </a>
</div>

<div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
  <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
    <div>
      <h2 class="font-bold text-slate-900">Rescue Homes</h2>
      <p class="text-xs text-slate-500 mt-1">Manage and verify children's homes</p>
    </div>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-slate-50/50 text-slate-500 text-left">
        <tr>
          <th class="px-6 py-4 font-semibold">Home Name</th>
          <th class="px-6 py-4 font-semibold">Contact</th>
          <th class="px-6 py-4 font-semibold">Phone</th>
          <th class="px-6 py-4 font-semibold">Location</th>
          <th class="px-6 py-4 font-semibold">Children</th>
          <th class="px-6 py-4 font-semibold">Reg. No.</th>
          <th class="px-6 py-4 font-semibold">Status</th>
          <th class="px-6 py-4 font-semibold text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100/50">
        <?php if(!$rows): ?><tr><td colspan="8" class="px-6 py-16 text-center text-slate-400">No rescue homes found.</td></tr><?php endif; ?>
        <?php foreach ($rows as $h): ?>
        <tr class="hover:bg-slate-50/50 transition-colors">
          <td class="px-6 py-4.5">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-orange-100 to-orange-200 text-orange-600 shrink-0"><i data-lucide="home" class="w-5 h-5"></i></span>
              <div>
                <p class="font-semibold text-slate-800"><?= e($h['home_name']) ?></p>
                <?php if ($h['description']): ?><p class="text-slate-500 text-xs truncate max-w-xs"><?= e($h['description']) ?></p><?php endif; ?>
              </div>
            </div>
          </td>
          <td class="px-6 py-4.5">
            <p class="font-medium text-slate-800"><?= e($h['contact_person']) ?></p>
            <?php if ($h['email']): ?><p class="text-slate-500 text-xs"><?= e($h['email']) ?></p><?php endif; ?>
          </td>
          <td class="px-6 py-4.5 text-slate-600 font-medium"><?= e($h['phone']) ?></td>
          <td class="px-6 py-4.5">
            <p class="text-slate-700"><?= e($h['location']) ?></p>
            <p class="text-slate-400 text-xs"><?= e($h['county']) ?></p>
          </td>
          <td class="px-6 py-4.5 font-semibold text-slate-800"><?= (int)$h['children_count'] ?></td>
          <td class="px-6 py-4.5 text-slate-600 font-mono text-xs"><?= e($h['registration_no'] ?: '—') ?></td>
          <td class="px-6 py-4.5"><span class="text-xs font-semibold px-3 py-1.5 rounded-full <?= status_badge($h['status']) ?>"><?= e($h['status']) ?></span></td>
          <td class="px-6 py-4.5">
            <div class="flex items-center justify-end gap-2">
              <a href="<?= whatsapp_link($h['whatsapp'] ?: $h['phone'], 'Hello ' . $h['contact_person'] . ', this is Timsy Touch. We are reviewing your home registration for verification.') ?>" target="_blank" class="inline-flex items-center gap-1.5 text-[#25D366] bg-[#25D366]/10 px-3 py-2 rounded-xl hover:bg-[#25D366]/20 transition font-semibold text-xs" title="WhatsApp"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
              <a href="tel:<?= e($h['phone']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Call"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <?php if ($h['email']): ?><a href="mailto:<?= e($h['email']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Email"><i data-lucide="mail" class="w-4 h-4"></i></a><?php endif; ?>
              <button onclick="navigator.clipboard.writeText('<?= e($h['phone']) ?>')" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Copy phone"><i data-lucide="copy" class="w-4 h-4"></i></button>
              <?php if ($h['status'] !== 'verified'): ?>
              <form method="post" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <input type="hidden" name="status" value="verified">
                <button class="inline-flex items-center gap-1.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white text-xs font-semibold px-3 py-2 rounded-xl transition shadow-lg shadow-emerald-500/30" title="Verify"><i data-lucide="check" class="w-4 h-4"></i></button>
              </form>
              <?php endif; ?>
              <?php if ($h['status'] !== 'rejected'): ?>
              <form method="post" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <input type="hidden" name="status" value="rejected">
                <button class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold px-3 py-2 rounded-xl transition" title="Reject"><i data-lucide="x" class="w-4 h-4"></i></button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/layout_end.php'; ?>
