<?php
require_once __DIR__ . '/auth.php';
require_admin();
$active = 'dashboard.php';
$adminTitle = 'Dashboard';

$pdo = db();
$counts = [
  'food_new'    => (int)$pdo->query("SELECT COUNT(*) FROM food_donations WHERE status='new'")->fetchColumn(),
  'food_total'  => (int)$pdo->query("SELECT COUNT(*) FROM food_donations")->fetchColumn(),
  'homes_pending'=> (int)$pdo->query("SELECT COUNT(*) FROM rescue_homes WHERE status='pending'")->fetchColumn(),
  'homes_verified'=> (int)$pdo->query("SELECT COUNT(*) FROM rescue_homes WHERE status='verified'")->fetchColumn(),
  'cash_total'  => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed'")->fetchColumn(),
  'cash_count'  => (int)$pdo->query("SELECT COUNT(*) FROM cash_donations WHERE status='completed'")->fetchColumn(),
  'donors_total'=> (int)$pdo->query("SELECT COUNT(DISTINCT donor_name) FROM cash_donations WHERE status='completed'")->fetchColumn(),
];
$recentFood = $pdo->query("SELECT * FROM food_donations ORDER BY created_at DESC LIMIT 5")->fetchAll();
$pendingHomes = $pdo->query("SELECT * FROM rescue_homes WHERE status='pending' ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Chart data: Donation trends over time (last 7 days)
$trendData = $pdo->query("
  SELECT DATE(created_at) as date, SUM(amount) as total
  FROM cash_donations
  WHERE status='completed' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
  GROUP BY DATE(created_at)
  ORDER BY date ASC
")->fetchAll();

// Chart data: Donation methods
$methodData = $pdo->query("
  SELECT payment_method, COUNT(*) as count
  FROM cash_donations
  WHERE status='completed'
  GROUP BY payment_method
")->fetchAll();

// Chart data: Food donations by county
$countyData = $pdo->query("
  SELECT county, COUNT(*) as count
  FROM food_donations
  GROUP BY county
  ORDER BY count DESC
  LIMIT 10
")->fetchAll();

require __DIR__ . '/layout.php';
?>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <?php
  $cards = [
    ['New food donations',$counts['food_new'],'utensils','bg-blue-500',url('admin/donations.php')],
    ['Homes to verify',$counts['homes_pending'],'shield-alert','bg-orange-500',url('admin/rescue-homes.php')],
    ['Verified homes',$counts['homes_verified'],'badge-check','bg-emerald-500',url('admin/rescue-homes.php')],
    ['Cash raised (KES)',number_format($counts['cash_total']),'wallet','bg-indigo-500',url('admin/cash-donations.php')],
  ];
  foreach ($cards as $c): ?>
  <a href="<?= $c[4] ?>" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition">
    <div class="flex items-center justify-between">
      <span class="grid place-items-center w-11 h-11 rounded-xl text-white <?= $c[3] ?>"><i data-lucide="<?= $c[2] ?>" class="w-5 h-5"></i></span>
    </div>
    <p class="mt-4 text-3xl font-extrabold text-slate-900"><?= e($c[1]) ?></p>
    <p class="text-sm text-slate-500"><?= e($c[0]) ?></p>
  </a>
  <?php endforeach; ?>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">
  <!-- Line chart: Donation trends -->
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100">
      <h2 class="font-bold text-slate-900">Donation trends (7 days)</h2>
    </div>
    <div class="p-5">
      <canvas id="trendChart" height="200"></canvas>
    </div>
  </div>

  <!-- Donut chart: Donation methods -->
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100">
      <h2 class="font-bold text-slate-900">Donation methods</h2>
    </div>
    <div class="p-5">
      <canvas id="methodChart" height="200"></canvas>
    </div>
  </div>

  <!-- Bar chart: Food by county -->
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100">
      <h2 class="font-bold text-slate-900">Food donations by county</h2>
    </div>
    <div class="p-5">
      <canvas id="countyChart" height="200"></canvas>
    </div>
  </div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
  <!-- Recent food -->
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h2 class="font-bold text-slate-900">Recent food donations</h2>
      <a href="<?= url('admin/donations.php') ?>" class="text-sm text-emerald-600 font-medium">View all</a>
    </div>
    <div class="divide-y divide-slate-100">
      <?php if(!$recentFood): ?><p class="p-5 text-slate-500 text-sm">No donations yet.</p><?php endif; ?>
      <?php foreach ($recentFood as $f): ?>
      <div class="px-5 py-4 flex items-center justify-between gap-3">
        <div class="min-w-0">
          <p class="font-semibold text-slate-800 truncate"><?= e($f['food_type']) ?> <span class="text-slate-400 font-normal">· <?= e($f['quantity']) ?></span></p>
          <p class="text-sm text-slate-500 truncate"><?= e($f['donor_name']) ?> · <?= e($f['location']) ?>, <?= e($f['county']) ?></p>
        </div>
        <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full <?= status_badge($f['status']) ?>"><?= e($f['status']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Pending homes -->
  <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h2 class="font-bold text-slate-900">Homes awaiting verification</h2>
      <a href="<?= url('admin/rescue-homes.php') ?>" class="text-sm text-emerald-600 font-medium">View all</a>
    </div>
    <div class="divide-y divide-slate-100">
      <?php if(!$pendingHomes): ?><p class="p-5 text-slate-500 text-sm">Nothing pending. Great job!</p><?php endif; ?>
      <?php foreach ($pendingHomes as $h): ?>
      <div class="px-5 py-4 flex items-center justify-between gap-3">
        <div class="min-w-0">
          <p class="font-semibold text-slate-800 truncate"><?= e($h['home_name']) ?></p>
          <p class="text-sm text-slate-500 truncate"><?= e($h['contact_person']) ?> · <?= e($h['county']) ?></p>
        </div>
        <a href="<?= whatsapp_link($h['whatsapp'] ?: $h['phone'], 'Hello ' . $h['contact_person'] . ', this is Timsy Food Rescue regarding your home registration.') ?>" target="_blank" class="shrink-0 inline-flex items-center gap-1 text-xs font-semibold text-[#25D366]"><i data-lucide="message-circle" class="w-4 h-4"></i> Chat</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
// Line chart: Donation trends
const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
  type: 'line',
  data: {
    labels: <?= json_encode(array_map(fn($d) => date('M j', strtotime($d['date'])), $trendData)) ?>,
    datasets: [{
      label: 'Cash raised (KES)',
      data: <?= json_encode(array_map(fn($d) => (float)$d['total'], $trendData)) ?>,
      borderColor: '#f97316',
      backgroundColor: 'rgba(249, 115, 22, 0.1)',
      fill: true,
      tension: 0.4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
      x: { grid: { display: false } }
    }
  }
});

// Donut chart: Donation methods
const methodCtx = document.getElementById('methodChart').getContext('2d');
new Chart(methodCtx, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_map(fn($d) => ucfirst($d['payment_method']), $methodData)) ?>,
    datasets: [{
      data: <?= json_encode(array_map(fn($d) => (int)$d['count'], $methodData)) ?>,
      backgroundColor: ['#f97316', '#3b82f6', '#f59e0b', '#6366f1'],
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
    }
  }
});

// Bar chart: Food by county
const countyCtx = document.getElementById('countyChart').getContext('2d');
new Chart(countyCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_map(fn($d) => $d['county'], $countyData)) ?>,
    datasets: [{
      label: 'Donations',
      data: <?= json_encode(array_map(fn($d) => (int)$d['count'], $countyData)) ?>,
      backgroundColor: '#3b82f6',
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
      x: { grid: { display: false } }
    }
  }
});
</script>
<?php require __DIR__ . '/layout_end.php'; ?>
