<?php
require_once __DIR__ . '/auth.php';
require_admin();
$active = 'cash-donations.php';
$adminTitle = 'Cash Donations';
$pdo = db();

// Allow manual status correction
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id && in_array($status, ['pending','completed','failed'], true)) {
        $pdo->prepare("UPDATE cash_donations SET status=? WHERE id=?")->execute([$status, $id]);
        set_flash('success', 'Donation status updated.');
    }
    header('Location: ' . url('admin/cash-donations.php' . (!empty($_POST['filter']) ? '?method=' . urlencode($_POST['filter']) : '')));
    exit;
}

$method = $_GET['method'] ?? '';
if (in_array($method, ['mpesa','paypal','manual'], true)) {
    $stmt = $pdo->prepare("SELECT * FROM cash_donations WHERE method=? ORDER BY created_at DESC");
    $stmt->execute([$method]);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query("SELECT * FROM cash_donations ORDER BY created_at DESC")->fetchAll();
}
$totals = [
  'mpesa'  => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed' AND method='mpesa'")->fetchColumn(),
  'paypal' => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed' AND method='paypal'")->fetchColumn(),
  'all'    => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed'")->fetchColumn(),
];
require __DIR__ . '/layout.php';
?>
<div class="grid gap-4 sm:grid-cols-3 mb-6">
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100"><p class="text-sm text-slate-500">Total raised</p><p class="text-2xl font-extrabold text-slate-900">KES <?= number_format($totals['all']) ?></p></div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100"><p class="text-sm text-slate-500">Via M-Pesa</p><p class="text-2xl font-extrabold text-orange-600">KES <?= number_format($totals['mpesa']) ?></p></div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100"><p class="text-sm text-slate-500">Via PayPal</p><p class="text-2xl font-extrabold text-blue-600"><?= e(PAYPAL_CURRENCY) ?> <?= number_format($totals['paypal'],2) ?></p></div>
</div>

<div class="flex flex-wrap gap-2 mb-5">
  <?php $filters = ['' => 'All', 'mpesa'=>'M-Pesa', 'paypal'=>'PayPal', 'manual'=>'Manual'];
  foreach ($filters as $key => $label): $is = $method === $key; ?>
    <a href="<?= url('admin/cash-donations.php' . ($key ? '?method=' . $key : '')) ?>" class="px-4 py-2 rounded-xl text-sm font-medium border transition <?= $is ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-slate-600 border-slate-200 hover:border-orange-400' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-lg transition-shadow">
  <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
    <div>
      <h2 class="font-bold text-slate-900">Cash Donations</h2>
      <p class="text-xs text-slate-500 mt-0.5">Track all monetary contributions</p>
    </div>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-medium text-orange-600 hover:text-orange-700 bg-orange-50 px-3 py-2 rounded-lg hover:bg-orange-100 transition">
      <i data-lucide="download" class="w-4 h-4"></i> Export CSV
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="cashDonationsTable">
      <thead class="bg-slate-50 text-slate-500 text-left">
        <tr>
          <th class="px-6 py-3 font-semibold">Donor</th>
          <th class="px-6 py-3 font-semibold">Amount</th>
          <th class="px-6 py-3 font-semibold">Method</th>
          <th class="px-6 py-3 font-semibold">Reference</th>
          <th class="px-6 py-3 font-semibold">Date</th>
          <th class="px-6 py-3 font-semibold">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if(!$rows): ?><tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">No cash donations found.</td></tr><?php endif; ?>
        <?php foreach ($rows as $r): ?>
        <tr class="hover:bg-slate-50 transition-colors">
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-9 h-9 rounded-lg bg-orange-100 text-orange-600 shrink-0"><i data-lucide="wallet" class="w-4 h-4"></i></span>
              <div>
                <p class="font-semibold text-slate-800"><?= e($r['donor_name']) ?></p>
                <p class="text-slate-500 text-xs"><?= e($r['phone'] ?: $r['email'] ?: '—') ?></p>
              </div>
            </div>
          </td>
          <td class="px-6 py-4 font-bold text-slate-900"><?= $r['method']==='paypal' ? e(PAYPAL_CURRENCY) : 'KES' ?> <?= number_format($r['amount'], 2) ?></td>
          <td class="px-6 py-4">
            <span class="inline-flex items-center gap-1.5 capitalize text-slate-600">
              <?php if($r['method'] === 'mpesa'): ?><i data-lucide="smartphone" class="w-4 h-4 text-orange-500"></i><?php elseif($r['method'] === 'paypal'): ?><i data-lucide="globe" class="w-4 h-4 text-sky-500"></i><?php else: ?><i data-lucide="banknote" class="w-4 h-4 text-slate-400"></i><?php endif; ?>
              <?= e($r['method']) ?>
            </span>
          </td>
          <td class="px-6 py-4 text-slate-500 font-mono text-xs"><?= e($r['reference'] ?: '—') ?></td>
          <td class="px-6 py-4 text-slate-500"><?= date('j M Y, H:i', strtotime($r['created_at'])) ?></td>
          <td class="px-6 py-4">
            <div class="flex items-center justify-end gap-2">
              <?php if($r['phone']): ?>
              <a href="tel:<?= e($r['phone']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-2.5 py-1.5 rounded-lg hover:bg-slate-200 transition" title="Call"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <?php endif; ?>
              <?php if($r['email']): ?>
              <a href="mailto:<?= e($r['email']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-2.5 py-1.5 rounded-lg hover:bg-slate-200 transition" title="Email"><i data-lucide="mail" class="w-4 h-4"></i></a>
              <?php endif; ?>
              <form method="post" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="filter" value="<?= e($method) ?>">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 text-xs px-2 py-1.5 bg-white hover:border-slate-300 transition">
                  <?php foreach (['pending','completed','failed'] as $s): ?><option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
                </select>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function exportToCSV() {
  const table = document.getElementById('cashDonationsTable');
  const rows = table.querySelectorAll('tr');
  const csv = [];
  
  rows.forEach(row => {
    const cols = row.querySelectorAll('th, td');
    const rowData = [];
    cols.forEach(col => rowData.push(col.innerText));
    csv.push(rowData.join(','));
  });
  
  const blob = new Blob([csv.join('\n')], { type: 'text/csv' });
  const url = window.URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'cash-donations.csv';
  a.click();
  window.URL.revokeObjectURL(url);
}
</script>
<?php require __DIR__ . '/layout_end.php'; ?>
