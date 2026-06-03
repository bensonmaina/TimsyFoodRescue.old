<?php
require_once __DIR__ . '/auth.php';
require_admin();
$active = 'donors.php';
$adminTitle = 'Donors';

$pdo = db();

// Get unique donors with their donation totals
$donors = $pdo->query("
  SELECT 
    donor_name,
    donor_phone,
    COUNT(*) as donation_count,
    SUM(amount) as total_amount,
    MAX(created_at) as last_donation
  FROM cash_donations
  WHERE status='completed'
  GROUP BY donor_name, donor_phone
  ORDER BY total_amount DESC
")->fetchAll();

require __DIR__ . '/layout.php';
?>
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
  <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
    <h2 class="font-bold text-slate-900">Cash Donors</h2>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 hover:text-emerald-700">
      <i data-lucide="download" class="w-4 h-4"></i> Export CSV
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="donorsTable">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3 text-left font-semibold text-slate-700">Donor Name</th>
          <th class="px-5 py-3 text-left font-semibold text-slate-700">Phone</th>
          <th class="px-5 py-3 text-left font-semibold text-slate-700">Donations</th>
          <th class="px-5 py-3 text-left font-semibold text-slate-700">Total (KES)</th>
          <th class="px-5 py-3 text-left font-semibold text-slate-700">Last Donation</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if(!$donors): ?>
        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No donors yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($donors as $d): ?>
        <tr class="hover:bg-slate-50">
          <td class="px-5 py-4 font-medium text-slate-900"><?= e($d['donor_name']) ?></td>
          <td class="px-5 py-4 text-slate-600"><?= e($d['donor_phone']) ?></td>
          <td class="px-5 py-4 text-slate-600"><?= (int)$d['donation_count'] ?></td>
          <td class="px-5 py-4 font-semibold text-emerald-600"><?= number_format((float)$d['total_amount']) ?></td>
          <td class="px-5 py-4 text-slate-500"><?= date('M j, Y', strtotime($d['last_donation'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function exportToCSV() {
  const table = document.getElementById('donorsTable');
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
  a.download = 'donors.csv';
  a.click();
  window.URL.revokeObjectURL(url);
}
</script>
<?php require __DIR__ . '/layout_end.php'; ?>
