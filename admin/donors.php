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
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
    <div>
      <h2 class="font-semibold text-gray-900">Cash Donors</h2>
      <p class="text-xs text-gray-500 mt-0.5">Track recurring supporters</p>
    </div>
    <button onclick="exportToCSV()" class="inline-flex items-center gap-2 text-sm font-medium text-orange-600 hover:text-orange-700 bg-orange-50 px-3 py-2 rounded-lg hover:bg-orange-100 transition">
      <i data-lucide="download" class="w-4 h-4"></i> 
      <span>Export CSV</span>
    </button>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm" id="donorsTable">
      <thead class="bg-gray-50 border-b border-gray-200">
        <tr>
          <th class="px-6 py-3 text-left font-medium text-gray-700">Donor Name</th>
          <th class="px-6 py-3 text-left font-medium text-gray-700">Phone</th>
          <th class="px-6 py-3 text-left font-medium text-gray-700">Donations</th>
          <th class="px-6 py-3 text-left font-medium text-gray-700">Total (KES)</th>
          <th class="px-6 py-3 text-left font-medium text-gray-700">Last Donation</th>
          <th class="px-6 py-3 text-right font-medium text-gray-700">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php if(!$donors): ?>
          <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No donors yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($donors as $d): ?>
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <span class="grid place-items-center w-9 h-9 rounded-lg bg-orange-100 text-orange-600 shrink-0"><i data-lucide="users" class="w-4 h-4"></i></span>
              <p class="font-medium text-gray-900"><?= e($d['donor_name']) ?></p>
            </div>
          </td>
          <td class="px-6 py-4 text-gray-600 font-medium"><?= e($d['phone']) ?></td>
          <td class="px-6 py-4 text-gray-600 font-semibold"><?= (int)$d['donation_count'] ?></td>
          <td class="px-6 py-4 font-bold text-orange-600"><?= number_format((float)$d['total_amount']) ?></td>
          <td class="px-6 py-4 text-gray-500"><?= date('M j, Y', strtotime($d['last_donation'])) ?></td>
          <td class="px-6 py-4">
            <div class="flex items-center justify-end gap-2">
              <a href="tel:<?= e($d['phone']) ?>" class="inline-flex items-center text-gray-500 hover:text-gray-700 bg-gray-100 px-2.5 py-1.5 rounded-lg hover:bg-gray-200 transition" title="Call"><i data-lucide="phone" class="w-4 h-4"></i></a>
              <a href="<?= whatsapp_link($d['phone'], 'Hello, thank you for your continued support of Timsy Touch.') ?>" target="_blank" class="inline-flex items-center gap-1 text-[#25D366] bg-[#25D366]/10 px-2.5 py-1.5 rounded-lg hover:bg-[#25D366]/20 transition font-medium text-xs" title="WhatsApp"><i data-lucide="message-circle" class="w-4 h-4"></i></a>
              <button onclick="navigator.clipboard.writeText('<?= e($d['phone']) ?>')" class="inline-flex items-center text-gray-500 hover:text-gray-700 bg-gray-100 px-2.5 py-1.5 rounded-lg hover:bg-gray-200 transition" title="Copy phone"><i data-lucide="copy" class="w-4 h-4"></i></button>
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
