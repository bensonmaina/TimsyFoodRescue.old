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
    phone,
    COUNT(*) as donation_count,
    SUM(amount) as total_amount,
    MAX(created_at) as last_donation
  FROM cash_donations
  WHERE status='completed'
  GROUP BY donor_name, phone
  ORDER BY total_amount DESC
")->fetchAll();

require __DIR__ . '/layout.php';
?>
<div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
  <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
    <div>
      <h2 class="font-bold text-slate-900">Cash Donors</h2>
      <p class="text-xs text-slate-500 mt-1">Track recurring supporters</p>
    </div>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-semibold text-orange-600 hover:text-orange-700 bg-orange-50 px-4 py-2.5 rounded-xl hover:bg-orange-100 transition-all duration-200">
      <i data-lucide="download" class="w-4 h-4"></i> 
      <span>Export CSV</span>
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="donorsTable">
      <thead class="bg-slate-50/50 border-b border-slate-200/50">
        <tr>
          <th class="px-6 py-4 text-left font-semibold text-slate-700">Donor Name</th>
          <th class="px-6 py-4 text-left font-semibold text-slate-700">Phone</th>
          <th class="px-6 py-4 text-left font-semibold text-slate-700">Donations</th>
          <th class="px-6 py-4 text-left font-semibold text-slate-700">Total (KES)</th>
          <th class="px-6 py-4 text-left font-semibold text-slate-700">Last Donation</th>
          <th class="px-6 py-4 text-right font-semibold text-slate-700">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100/50">
        <?php if(!$donors): ?>
        <tr><td colspan="6" class="px-6 py-16 text-center text-slate-500">No donors yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($donors as $d): ?>
        <tr class="hover:bg-slate-50/50 transition-colors">
          <td class="px-6 py-4.5">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-orange-100 to-orange-200 text-orange-600 shrink-0"><i data-lucide="users" class="w-5 h-5"></i></span>
              <p class="font-semibold text-slate-900"><?= e($d['donor_name']) ?></p>
            </div>
          </td>
          <td class="px-6 py-4.5 text-slate-600 font-medium"><?= e($d['phone']) ?></td>
          <td class="px-6 py-4.5 text-slate-600 font-semibold"><?= (int)$d['donation_count'] ?></td>
          <td class="px-6 py-4.5 font-bold text-orange-600"><?= number_format((float)$d['total_amount']) ?></td>
          <td class="px-6 py-4.5 text-slate-500"><?= date('M j, Y', strtotime($d['last_donation'])) ?></td>
          <td class="px-6 py-4.5">
            <div class="flex items-center justify-end gap-2">
              <a href="tel:<?= e($d['phone']) ?>" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Call"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <a href="<?= whatsapp_link($d['phone'], 'Hello, thank you for your continued support of Timsy Touch.') ?>" target="_blank" class="inline-flex items-center gap-1.5 text-[#25D366] bg-[#25D366]/10 px-3 py-2 rounded-xl hover:bg-[#25D366]/20 transition font-semibold text-xs" title="WhatsApp"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
              <button onclick="navigator.clipboard.writeText('<?= e($d['phone']) ?>')" class="inline-flex items-center text-slate-500 hover:text-slate-800 bg-slate-100 px-3 py-2 rounded-xl hover:bg-slate-200 transition" title="Copy phone"><i data-lucide="copy" class="w-4 h-4"></i></button>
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
