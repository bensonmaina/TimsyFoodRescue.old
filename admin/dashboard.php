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
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
  <?php
  $cards = [
    ['New food donations',$counts['food_new'],'utensils','from-blue-500 to-blue-600','bg-gradient-to-br from-blue-50 to-blue-100','border-blue-200',url('admin/donations.php')],
    ['Homes to verify',$counts['homes_pending'],'shield-alert','from-orange-500 to-orange-600','bg-gradient-to-br from-orange-50 to-orange-100','border-orange-200',url('admin/rescue-homes.php')],
    ['Verified homes',$counts['homes_verified'],'badge-check','from-emerald-500 to-emerald-600','bg-gradient-to-br from-emerald-50 to-emerald-100','border-emerald-200',url('admin/rescue-homes.php')],
    ['Cash raised (KES)',number_format($counts['cash_total']),'wallet','from-indigo-500 to-indigo-600','bg-gradient-to-br from-indigo-50 to-indigo-100','border-indigo-200',url('admin/cash-donations.php')],
  ];
  foreach ($cards as $c): ?>
  <a href="<?= $c[7] ?>" class="group relative overflow-hidden <?= $c[5] ?> rounded-3xl p-6 shadow-sm border <?= $c[6] ?> hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br <?= $c[4] ?> opacity-20 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:opacity-30 transition-opacity blur-2xl"></div>
    <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-br <?= $c[4] ?> opacity-15 rounded-full translate-y-1/2 -translate-x-1/2 group-hover:opacity-25 transition-opacity blur-xl"></div>
    <div class="relative">
      <div class="flex items-center justify-between mb-5">
        <span class="grid place-items-center w-14 h-14 rounded-2xl bg-gradient-to-br <?= $c[4] ?> text-white shadow-xl shadow-slate-200/50 group-hover:scale-110 transition-transform duration-300"><i data-lucide="<?= $c[3] ?>" class="w-7 h-7"></i></span>
        <span class="text-xs font-semibold text-slate-600 bg-white/80 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-sm">View details →</span>
      </div>
      <p class="text-4xl font-extrabold text-slate-900 group-hover:text-slate-800 transition-colors tracking-tight"><?= e($c[1]) ?></p>
      <p class="text-sm text-slate-600 mt-2 font-semibold"><?= e($c[0]) ?></p>
    </div>
  </a>
  <?php endforeach; ?>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-3">
  <!-- Line chart: Donation trends -->
  <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
    <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
      <div>
        <h2 class="font-bold text-slate-900">Donation trends</h2>
        <p class="text-xs text-slate-500 mt-1">Last 7 days</p>
      </div>
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-orange-100 to-orange-200 text-orange-600"><i data-lucide="trending-up" class="w-5 h-5"></i></span>
    </div>
    <div class="p-6">
      <canvas id="trendChart" height="220"></canvas>
    </div>
  </div>

  <!-- Donut chart: Donation methods -->
  <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
    <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
      <div>
        <h2 class="font-bold text-slate-900">Donation methods</h2>
        <p class="text-xs text-slate-500 mt-1">Payment breakdown</p>
      </div>
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-sky-100 to-sky-200 text-sky-600"><i data-lucide="pie-chart" class="w-5 h-5"></i></span>
    </div>
    <div class="p-6">
      <canvas id="methodChart" height="220"></canvas>
    </div>
  </div>

  <!-- Bar chart: Food by county -->
  <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
    <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
      <div>
        <h2 class="font-bold text-slate-900">Food by county</h2>
        <p class="text-xs text-slate-500 mt-1">Top 10 locations</p>
      </div>
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600"><i data-lucide="bar-chart-3" class="w-5 h-5"></i></span>
    </div>
    <div class="p-6">
      <canvas id="countyChart" height="220"></canvas>
    </div>
  </div>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
  <!-- Recent food -->
  <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
    <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
      <div>
        <h2 class="font-bold text-slate-900">Recent food donations</h2>
        <p class="text-xs text-slate-500 mt-1">Latest submissions</p>
      </div>
      <a href="<?= url('admin/donations.php') ?>" class="text-sm font-semibold text-orange-600 hover:text-orange-700 flex items-center gap-1.5 transition-colors">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="divide-y divide-slate-100/50">
      <?php if(!$recentFood): ?><p class="p-8 text-slate-500 text-sm text-center">No donations yet.</p><?php endif; ?>
      <?php foreach ($recentFood as $f): ?>
      <div class="px-6 py-4.5 flex items-center justify-between gap-3 hover:bg-slate-50/50 transition-colors">
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 shrink-0"><i data-lucide="utensils" class="w-5 h-5"></i></span>
            <div class="min-w-0">
              <p class="font-semibold text-slate-800 truncate"><?= e($f['food_type']) ?></p>
              <p class="text-sm text-slate-500 mt-0.5 truncate"><?= e($f['donor_name']) ?> · <?= e($f['location']) ?>, <?= e($f['county']) ?></p>
            </div>
          </div>
        </div>
        <span class="shrink-0 text-xs font-semibold px-3 py-1.5 rounded-full <?= status_badge($f['status']) ?>"><?= e($f['status']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Pending homes -->
  <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-sm border border-slate-200/50 overflow-hidden hover:shadow-xl transition-all duration-300">
    <div class="px-6 py-5 border-b border-slate-200/50 flex items-center justify-between">
      <div>
        <h2 class="font-bold text-slate-900">Homes awaiting verification</h2>
        <p class="text-xs text-slate-500 mt-1">Need your attention</p>
      </div>
      <a href="<?= url('admin/rescue-homes.php') ?>" class="text-sm font-semibold text-orange-600 hover:text-orange-700 flex items-center gap-1.5 transition-colors">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="divide-y divide-slate-100/50">
      <?php if(!$pendingHomes): ?><p class="p-8 text-slate-500 text-sm text-center">Nothing pending. Great job!</p><?php endif; ?>
      <?php foreach ($pendingHomes as $h): ?>
      <div class="px-6 py-4.5 flex items-center justify-between gap-3 hover:bg-slate-50/50 transition-colors">
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-orange-100 to-orange-200 text-orange-600 shrink-0"><i data-lucide="home" class="w-5 h-5"></i></span>
            <div class="min-w-0">
              <p class="font-semibold text-slate-800 truncate"><?= e($h['home_name']) ?></p>
              <p class="text-sm text-slate-500 mt-0.5 truncate"><?= e($h['contact_person']) ?> · <?= e($h['county']) ?></p>
            </div>
          </div>
        </div>
        <a href="<?= whatsapp_link($h['whatsapp'] ?: $h['phone'], 'Hello ' . $h['contact_person'] . ', this is Timsy Touch regarding your home registration.') ?>" target="_blank" class="shrink-0 inline-flex items-center gap-1.5 text-xs font-semibold text-[#25D366] bg-[#25D366]/10 px-3.5 py-2 rounded-xl hover:bg-[#25D366]/20 transition"><i data-lucide="message-circle" class="w-4 h-4"></i> Chat</a>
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
