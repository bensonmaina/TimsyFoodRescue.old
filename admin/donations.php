<?php
require_once __DIR__ . '/auth.php';
require_admin();
$active = 'donations.php';
$adminTitle = 'Food Donations';
$pdo = db();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id && in_array($status, ['new','contacted','collected','cancelled'], true)) {
        $pdo->prepare("UPDATE food_donations SET status=? WHERE id=?")->execute([$status, $id]);
        set_flash('success', 'Donation status updated.');
    }
    header('Location: ' . url('admin/donations.php' . (isset($_POST['filter']) ? '?status=' . urlencode($_POST['filter']) : '')));
    exit;
}

$filter = $_GET['status'] ?? '';
if (in_array($filter, ['new','contacted','collected','cancelled'], true)) {
    $stmt = $pdo->prepare("SELECT * FROM food_donations WHERE status=? ORDER BY created_at DESC");
    $stmt->execute([$filter]);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query("SELECT * FROM food_donations ORDER BY created_at DESC")->fetchAll();
}
require __DIR__ . '/layout.php';
?>
<!-- Filters -->
<div class="flex flex-wrap gap-2 mb-6">
  <?php $filters = ['' => 'All', 'new'=>'New', 'contacted'=>'Contacted', 'collected'=>'Collected', 'cancelled'=>'Cancelled'];
  foreach ($filters as $key => $label): $is = $filter === $key; ?>
    <a href="<?= url('admin/donations.php' . ($key ? '?status=' . $key : '')) ?>" class="px-5 py-2.5 rounded-2xl text-sm font-semibold border transition-all duration-200 <?= $is ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white border-orange-500 shadow-lg shadow-orange-500/25' : 'bg-white text-slate-600 border-slate-200 hover:border-orange-400 hover:bg-orange-50' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
  <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
    <div>
      <h2 class="font-bold text-slate-900">Food Donations</h2>
      <p class="text-xs text-slate-500 mt-1">Manage all food donation requests</p>
    </div>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 px-4 py-2.5 rounded-xl hover:bg-orange-100 transition-all duration-200">
      <i data-lucide="download" class="w-4 h-4"></i> 
      <span>Export CSV</span>
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="donationsTable">
      <thead class="bg-slate-50/50 text-slate-500 text-left">
        <tr>
          <th class="px-6 py-4 font-semibold">Donor</th>
          <th class="px-6 py-4 font-semibold">Food</th>
          <th class="px-6 py-4 font-semibold">Location</th>
          <th class="px-6 py-4 font-semibold">Pickup</th>
          <th class="px-6 py-4 font-semibold">Status</th>
          <th class="px-6 py-4 font-semibold text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100/50">
        <?php if(!$rows): ?>
          <tr><td colspan="6" class="px-6 py-16 text-center text-slate-400">No food donations found.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
        <tr class="hover:bg-slate-50/50 transition-colors">
          <td class="px-6 py-4.5">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 shrink-0"><i data-lucide="user" class="w-5 h-5"></i></span>
              <div>
                <p class="font-semibold text-slate-800"><?= e($r['donor_name']) ?></p>
                <p class="text-slate-500 text-xs"><?= e($r['phone']) ?></p>
              </div>
            </div>
          </td>
          <td class="px-6 py-4.5">
            <p class="font-medium text-slate-800"><?= e($r['food_type']) ?></p>
            <p class="text-slate-500 text-xs"><?= e($r['quantity']) ?></p>
          </td>
          <td class="px-6 py-4.5">
            <p class="text-slate-700"><?= e($r['location']) ?></p>
            <p class="text-slate-400 text-xs"><?= e($r['county']) ?></p>
          </td>
          <td class="px-6 py-4.5 text-slate-600"><?= e($r['pickup_time'] ?: '—') ?></td>
          <td class="px-6 py-4.5"><span class="text-xs font-semibold px-3 py-1.5 rounded-full <?= status_badge($r['status']) ?>"><?= e($r['status']) ?></span></td>
          <td class="px-6 py-4.5">
            <div class="flex items-center justify-end gap-2">
              <a href="<?= whatsapp_link($r['phone'], 'Hello ' . $r['donor_name'] . ', thank you for your food donation to Timsy Touch. We would like to arrange pickup.') ?>" target="_blank" class="inline-flex items-center gap-1.5 text-[#25D366] bg-[#25D366]/10 px-3 py-2 rounded-xl hover:bg-[#25D366]/20 transition font-semibold text-xs" title="WhatsApp"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
              <a href="tel:<?= e($r['phone']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Call"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <button onclick="navigator.clipboard.writeText('<?= e($r['phone']) ?>')" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Copy phone"><i data-lucide="copy" class="w-4 h-4"></i></button>
              <form method="post" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 text-xs px-3 py-2 bg-white hover:border-slate-300 transition cursor-pointer">
                  <?php foreach (['new','contacted','collected','cancelled'] as $s): ?>
                    <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                  <?php endforeach; ?>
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
  const table = document.getElementById('donationsTable');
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
  a.download = 'food-donations.csv';
  a.click();
  window.URL.revokeObjectURL(url);
}
</script>
<?php require __DIR__ . '/layout_end.php'; ?>
