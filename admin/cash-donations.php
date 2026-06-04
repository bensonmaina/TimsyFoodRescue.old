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
$status = $_GET['status'] ?? 'completed';

// Build query based on filters
$sql = "SELECT * FROM cash_donations WHERE 1=1";
$params = [];

if (in_array($method, ['mpesa','paypal','manual'], true)) {
    $sql .= " AND method=?";
    $params[] = $method;
}

if (in_array($status, ['pending','completed','failed'], true)) {
    $sql .= " AND status=?";
    $params[] = $status;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$totals = [
  'mpesa'  => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed' AND method='mpesa'")->fetchColumn(),
  'paypal' => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed' AND method='paypal'")->fetchColumn(),
  'all'    => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed'")->fetchColumn(),
];
require __DIR__ . '/layout.php';
?>
<div class="grid gap-6 sm:grid-cols-3 mb-6">
  <div class="bg-white rounded-xl p-6 border border-gray-200">
    <div class="flex items-center gap-3 mb-3">
      <span class="grid place-items-center w-12 h-12 rounded-lg bg-indigo-500 text-white"><i data-lucide="wallet" class="w-6 h-6"></i></span>
      <p class="text-sm font-medium text-gray-500">Total raised</p>
    </div>
    <p class="text-3xl font-bold text-gray-900">KES <?= number_format($totals['all']) ?></p>
  </div>
  <div class="bg-white rounded-xl p-6 border border-gray-200">
    <div class="flex items-center gap-3 mb-3">
      <span class="grid place-items-center w-12 h-12 rounded-lg bg-orange-500 text-white"><i data-lucide="smartphone" class="w-6 h-6"></i></span>
      <p class="text-sm font-medium text-gray-500">Via M-Pesa</p>
    </div>
    <p class="text-3xl font-bold text-orange-600">KES <?= number_format($totals['mpesa']) ?></p>
  </div>
  <div class="bg-white rounded-xl p-6 border border-gray-200">
    <div class="flex items-center gap-3 mb-3">
      <span class="grid place-items-center w-12 h-12 rounded-lg bg-sky-500 text-white"><i data-lucide="globe" class="w-6 h-6"></i></span>
      <p class="text-sm font-medium text-gray-500">Via PayPal</p>
    </div>
    <p class="text-3xl font-bold text-sky-600"><?= e(PAYPAL_CURRENCY) ?> <?= number_format($totals['paypal'],2) ?></p>
  </div>
</div>

<div class="flex flex-wrap gap-2 mb-6">
  <?php $methodFilters = ['' => 'All Methods', 'mpesa'=>'M-Pesa', 'paypal'=>'PayPal', 'manual'=>'Manual'];
  foreach ($methodFilters as $key => $label): $is = $method === $key; ?>
    <a href="<?= url('admin/cash-donations.php' . ($key ? '?method=' . $key . '&status=' . $status : '?status=' . $status)) ?>" class="px-4 py-2 rounded-lg text-sm font-medium border transition <?= $is ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="flex flex-wrap gap-2 mb-6">
  <?php $statusFilters = ['completed' => 'Completed', 'failed'=>'Failed', 'pending'=>'Pending'];
  foreach ($statusFilters as $key => $label): $is = $status === $key; ?>
    <a href="<?= url('admin/cash-donations.php' . ($method ? '?method=' . $method . '&status=' . $key : '?status=' . $key)) ?>" class="px-4 py-2 rounded-lg text-sm font-medium border transition <?= $is ? 'bg-emerald-500 text-white border-emerald-500' : ($key === 'failed' ? 'bg-white text-rose-600 border-rose-200 hover:border-rose-300' : ($key === 'pending' ? 'bg-white text-amber-600 border-amber-200 hover:border-amber-300' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300')) ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
    <div>
      <h2 class="font-semibold text-gray-900">Cash Donations</h2>
      <p class="text-xs text-gray-500 mt-0.5">Track all monetary contributions</p>
    </div>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-medium text-orange-600 hover:text-orange-700 bg-orange-50 px-3 py-2 rounded-lg hover:bg-orange-100 transition">
      <i data-lucide="download" class="w-4 h-4"></i> 
      <span>Export CSV</span>
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="cashDonationsTable">
      <thead class="bg-gray-50 text-gray-500 text-left">
        <tr>
          <th class="px-6 py-3 font-medium">Donor</th>
          <th class="px-6 py-3 font-medium">Amount</th>
          <th class="px-6 py-3 font-medium">Method</th>
          <th class="px-6 py-3 font-medium">Reference</th>
          <th class="px-6 py-3 font-medium">Date</th>
          <th class="px-6 py-3 font-medium">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if(!$rows): ?><tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">No cash donations found.</td></tr><?php endif; ?>
        <?php foreach ($rows as $r): ?>
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-9 h-9 rounded-lg bg-orange-100 text-orange-600 shrink-0"><i data-lucide="wallet" class="w-4 h-4"></i></span>
              <div>
                <p class="font-medium text-gray-900"><?= e($r['donor_name']) ?></p>
                <p class="text-gray-500 text-xs"><?= e($r['phone'] ?: $r['email'] ?: '—') ?></p>
              </div>
            </div>
          </td>
          <td class="px-6 py-4 font-bold text-gray-900"><?= $r['method']==='paypal' ? e(PAYPAL_CURRENCY) : 'KES' ?> <?= number_format($r['amount'], 2) ?></td>
          <td class="px-6 py-4">
            <span class="inline-flex items-center gap-2 capitalize text-gray-600 font-medium">
              <?php if($r['method'] === 'mpesa'): ?><i data-lucide="smartphone" class="w-4 h-4 text-orange-500"></i><?php elseif($r['method'] === 'paypal'): ?><i data-lucide="globe" class="w-4 h-4 text-sky-500"></i><?php else: ?><i data-lucide="banknote" class="w-4 h-4 text-gray-400"></i><?php endif; ?>
              <?= e($r['method']) ?>
            </span>
          </td>
          <td class="px-6 py-4 text-gray-500 font-mono text-xs"><?= e($r['reference'] ?: '—') ?></td>
          <td class="px-6 py-4 text-gray-500"><?= date('j M Y, H:i', strtotime($r['created_at'])) ?></td>
          <td class="px-6 py-4">
            <div class="flex items-center justify-end gap-2">
              <?php if($r['phone']): ?>
              <a href="tel:<?= e($r['phone']) ?>" class="inline-flex items-center text-gray-500 hover:text-gray-700 bg-gray-100 px-2.5 py-1.5 rounded-lg hover:bg-gray-200 transition" title="Call"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <?php endif; ?>
              <?php if($r['email']): ?>
              <a href="mailto:<?= e($r['email']) ?>" class="inline-flex items-center text-gray-500 hover:text-gray-700 bg-gray-100 px-2.5 py-1.5 rounded-lg hover:bg-gray-200 transition" title="Email"><i data-lucide="mail" class="w-4 h-4"></i></a>
              <?php endif; ?>
              <form method="post" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="filter" value="<?= e($method) ?>">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-gray-200 text-xs px-2 py-1.5 bg-white hover:border-gray-300 transition cursor-pointer">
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
