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
<div class="flex flex-wrap gap-2 mb-5">
  <?php $filters = ['' => 'All', 'new'=>'New', 'contacted'=>'Contacted', 'collected'=>'Collected', 'cancelled'=>'Cancelled'];
  foreach ($filters as $key => $label): $is = $filter === $key; ?>
    <a href="<?= url('admin/donations.php' . ($key ? '?status=' . $key : '')) ?>" class="px-4 py-2 rounded-xl text-sm font-medium border transition <?= $is ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-slate-600 border-slate-200 hover:border-orange-400' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
  <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
    <h2 class="font-bold text-slate-900">Food Donations</h2>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-medium text-orange-600 hover:text-orange-700">
      <i data-lucide="download" class="w-4 h-4"></i> Export CSV
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="donationsTable">
      <thead class="bg-slate-50 text-slate-500 text-left">
        <tr>
          <th class="px-5 py-3 font-semibold">Donor</th>
          <th class="px-5 py-3 font-semibold">Food</th>
          <th class="px-5 py-3 font-semibold">Location</th>
          <th class="px-5 py-3 font-semibold">Pickup</th>
          <th class="px-5 py-3 font-semibold">Status</th>
          <th class="px-5 py-3 font-semibold text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if(!$rows): ?>
          <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">No food donations found.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
        <tr class="hover:bg-slate-50/60">
          <td class="px-5 py-4">
            <p class="font-semibold text-slate-800"><?= e($r['donor_name']) ?></p>
            <p class="text-slate-500"><?= e($r['phone']) ?></p>
          </td>
          <td class="px-5 py-4">
            <p class="font-medium text-slate-800"><?= e($r['food_type']) ?></p>
            <p class="text-slate-500"><?= e($r['quantity']) ?></p>
          </td>
          <td class="px-5 py-4 text-slate-600"><?= e($r['location']) ?><br><span class="text-slate-400"><?= e($r['county']) ?></span></td>
          <td class="px-5 py-4 text-slate-600"><?= e($r['pickup_time'] ?: '—') ?></td>
          <td class="px-5 py-4"><span class="text-xs font-semibold px-2.5 py-1 rounded-full <?= status_badge($r['status']) ?>"><?= e($r['status']) ?></span></td>
          <td class="px-5 py-4">
            <div class="flex items-center justify-end gap-2">
              <a href="<?= whatsapp_link($r['phone'], 'Hello ' . $r['donor_name'] . ', thank you for your food donation to Timsy Food Rescue. We would like to arrange pickup.') ?>" target="_blank" class="inline-flex items-center gap-1 text-[#25D366] font-semibold"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
              <a href="tel:<?= e($r['phone']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <form method="post" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="hidden" name="filter" value="<?= e($filter) ?>">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-200 text-xs px-2 py-1.5 bg-white">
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
