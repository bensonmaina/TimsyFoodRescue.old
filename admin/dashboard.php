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
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
  <?php
  $cards = [
    ['New food donations',$counts['food_new'],'utensils','bg-blue-500',url('admin/donations.php')],
    ['Homes to verify',$counts['homes_pending'],'shield-alert','bg-orange-500',url('admin/rescue-homes.php')],
    ['Verified homes',$counts['homes_verified'],'badge-check','bg-emerald-500',url('admin/rescue-homes.php')],
    ['Cash raised (KES)',number_format($counts['cash_total']),'wallet','bg-indigo-500',url('admin/cash-donations.php')],
  ];
  foreach ($cards as $c): ?>
  <a href="<?= $c[5] ?>" class="group bg-white rounded-xl p-6 border border-gray-200 hover:border-gray-300 hover:shadow-md transition-all">
    <div class="flex items-center justify-between mb-4">
      <span class="grid place-items-center w-12 h-12 rounded-lg <?= $c[3] ?> text-white"><i data-lucide="<?= $c[2] ?>" class="w-6 h-6"></i></span>
      <span class="text-xs font-medium text-gray-500">View details →</span>
    </div>
    <p class="text-3xl font-bold text-gray-900"><?= e($c[1]) ?></p>
    <p class="text-sm text-gray-500 mt-1"><?= e($c[0]) ?></p>
  </a>
  <?php endforeach; ?>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-3">
  <!-- Line chart: Donation trends -->
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-gray-900">Donation trends</h2>
        <p class="text-xs text-gray-500 mt-0.5">Last 7 days</p>
      </div>
      <span class="grid place-items-center w-8 h-8 rounded-lg bg-orange-100 text-orange-600"><i data-lucide="trending-up" class="w-4 h-4"></i></span>
    </div>
    <div class="p-5">
      <canvas id="trendChart" height="200"></canvas>
    </div>
  </div>

  <!-- Donut chart: Donation methods -->
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-gray-900">Donation methods</h2>
        <p class="text-xs text-gray-500 mt-0.5">Payment breakdown</p>
      </div>
      <span class="grid place-items-center w-8 h-8 rounded-lg bg-sky-100 text-sky-600"><i data-lucide="pie-chart" class="w-4 h-4"></i></span>
    </div>
    <div class="p-5">
      <canvas id="methodChart" height="200"></canvas>
    </div>
  </div>

  <!-- Bar chart: Food by county -->
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-gray-900">Food by county</h2>
        <p class="text-xs text-gray-500 mt-0.5">Top 10 locations</p>
      </div>
      <span class="grid place-items-center w-8 h-8 rounded-lg bg-blue-100 text-blue-600"><i data-lucide="bar-chart-3" class="w-4 h-4"></i></span>
    </div>
    <div class="p-5">
      <canvas id="countyChart" height="200"></canvas>
    </div>
  </div>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
  <!-- Recent food -->
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-gray-900">Recent food donations</h2>
        <p class="text-xs text-gray-500 mt-0.5">Latest submissions</p>
      </div>
      <a href="<?= url('admin/donations.php') ?>" class="text-sm font-medium text-orange-600 hover:text-orange-700 flex items-center gap-1">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="divide-y divide-gray-100">
      <?php if(!$recentFood): ?><p class="p-6 text-gray-500 text-sm text-center">No donations yet.</p><?php endif; ?>
      <?php foreach ($recentFood as $f): ?>
      <div class="px-6 py-4 flex items-center justify-between gap-3 hover:bg-gray-50 transition-colors">
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-3">
            <span class="grid place-items-center w-9 h-9 rounded-lg bg-blue-100 text-blue-600 shrink-0"><i data-lucide="utensils" class="w-4 h-4"></i></span>
            <div class="min-w-0">
              <p class="font-medium text-gray-900 truncate"><?= e($f['food_type']) ?></p>
              <p class="text-sm text-gray-500 mt-0.5 truncate"><?= e($f['donor_name']) ?> · <?= e($f['location']) ?>, <?= e($f['county']) ?></p>
            </div>
          </div>
        </div>
        <span class="shrink-0 text-xs font-medium px-2.5 py-1 rounded-full <?= status_badge($f['status']) ?>"><?= e($f['status']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Pending homes -->
  <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
      <div>
        <h2 class="font-semibold text-gray-900">Homes awaiting verification</h2>
        <p class="text-xs text-gray-500 mt-0.5">Need your attention</p>
      </div>
      <a href="<?= url('admin/rescue-homes.php') ?>" class="text-sm font-medium text-orange-600 hover:text-orange-700 flex items-center gap-1">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="divide-y divide-gray-100">
      <?php if(!$pendingHomes): ?><p class="p-6 text-gray-500 text-sm text-center">Nothing pending. Great job!</p><?php endif; ?>
      <?php foreach ($pendingHomes as $h): ?>
      <div class="px-6 py-4 flex items-center justify-between gap-3 hover:bg-gray-50 transition-colors">
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-3">
            <span class="grid place-items-center w-9 h-9 rounded-lg bg-orange-100 text-orange-600 shrink-0"><i data-lucide="home" class="w-4 h-4"></i></span>
            <div class="min-w-0">
              <p class="font-medium text-gray-900 truncate"><?= e($h['home_name']) ?></p>
              <p class="text-sm text-gray-500 mt-0.5 truncate"><?= e($h['contact_person']) ?> · <?= e($h['county']) ?></p>
            </div>
          </div>
        </div>
        <a href="<?= whatsapp_link($h['whatsapp'] ?: $h['phone'], 'Hello ' . $h['contact_person'] . ', this is Timsy Touch regarding your home registration.') ?>" target="_blank" class="shrink-0 inline-flex items-center gap-1 text-xs font-medium text-[#25D366] bg-[#25D366]/10 px-3 py-1.5 rounded-lg hover:bg-[#25D366]/20 transition"><i data-lucide="message-circle" class="w-4 h-4"></i> Chat</a>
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
