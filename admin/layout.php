<?php
require_once __DIR__ . '/auth.php';
require_admin();
$active = $active ?? '';
$adminTitle = $adminTitle ?? 'Dashboard';
$nav = [
  'dashboard.php'      => ['Dashboard','layout-dashboard'],
  'donations.php'      => ['Food Donations','utensils'],
  'cash-donations.php' => ['Cash Donations','wallet'],
  'rescue-homes.php'   => ['Rescue Homes','home'],
  'donors.php'         => ['Donors','users'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($adminTitle) ?> · Admin · <?= e(SITE_NAME) ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: { extend: {
    colors: {
      brand: { 
        50:'#ecfdf5',100:'#d1fae5',200:'#a7f3d0',300:'#6ee7b7',400:'#34d399',
        500:'#10b981',600:'#059669',700:'#047857',800:'#065f46',900:'#064e3b',950:'#022c22'
      },
      coral: { 
        50:'#fff7ed',100:'#ffedd5',200:'#fed7aa',300:'#fdba74',400:'#fb923c',
        500:'#f97316',600:'#ea580c',700:'#c2410c',800:'#9a3412',900:'#7c2d12'
      }
    }
  }}
}
</script>
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}[x-cloak]{display:none!important}</style>
</head>
<body class="bg-slate-50 min-h-screen" x-data="{sidebar:false}">
<!-- Mobile topbar -->
<div class="lg:hidden fixed top-0 inset-x-0 z-40 bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4">
  <div class="flex items-center gap-2">
    <span class="grid place-items-center w-8 h-8 rounded-lg bg-gradient-to-br from-brand-500 to-brand-600 text-white shadow-lg shadow-brand-500/30"><i data-lucide="sprout" class="w-4 h-4"></i></span>
    <span class="font-bold text-slate-900">TimsyAdmin</span>
  </div>
  <button @click="sidebar=!sidebar" class="w-10 h-10 grid place-items-center rounded-lg bg-slate-100 hover:bg-slate-200 transition"><i data-lucide="menu" class="w-5 h-5 text-slate-600"></i></button>
</div>
<div x-show="sidebar" x-cloak @click="sidebar=false" class="lg:hidden fixed inset-0 bg-black/50 z-40"></div>

<!-- Sidebar -->
<aside :class="sidebar?'translate-x-0':'-translate-x-full'" class="fixed lg:translate-x-0 z-50 inset-y-0 left-0 w-64 bg-gradient-to-b from-brand-950 to-brand-900 text-slate-400 flex flex-col transition-transform">
  <div class="h-16 flex items-center gap-2 px-6 border-b border-brand-800">
    <span class="grid place-items-center w-8 h-8 rounded-lg bg-gradient-to-br from-brand-500 to-brand-600 text-white shadow-lg shadow-brand-500/30"><i data-lucide="sprout" class="w-4 h-4"></i></span>
    <span class="font-bold text-white">TimsyAdmin</span>
  </div>
  <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
    <?php foreach ($nav as $file => $info): $is = $active === $file; ?>
      <a href="<?= url('admin/' . $file) ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition <?= $is ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white shadow-lg shadow-brand-500/20' : 'hover:bg-brand-800/50 hover:text-white' ?>">
        <i data-lucide="<?= $info[1] ?>" class="w-5 h-5"></i> <?= e($info[0]) ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="p-4 border-t border-brand-800">
    <div class="px-4 py-2 text-sm mb-2">
      <p class="text-white font-medium"><?= e(admin()['name']) ?></p>
      <p class="text-slate-500 text-xs truncate"><?= e(admin()['email']) ?></p>
    </div>
    <a href="<?= url('admin/logout.php') ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium hover:bg-brand-800/50 hover:text-white transition">
      <i data-lucide="log-out" class="w-5 h-5"></i> Logout
    </a>
  </div>
</aside>

<!-- Main -->
<main class="lg:pl-64 pt-16 lg:pt-0">
  <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between sticky top-0 z-30">
    <div>
      <h1 class="text-xl font-bold text-slate-900"><?= e($adminTitle) ?></h1>
      <p class="text-sm text-slate-500 mt-0.5"><?= date('l, j F Y') ?></p>
    </div>
    <div class="flex items-center gap-3">
      <a href="<?= url('index.php') ?>" target="_blank" class="hidden sm:inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">
        <i data-lucide="external-link" class="w-4 h-4"></i> View site
      </a>
    </div>
  </header>
  <div class="p-6">
<?php if ($f = get_flashes()): foreach ($f as $fl): ?>
  <div class="mb-4 rounded-lg px-4 py-3 text-sm <?= $fl['type']==='success'?'bg-emerald-50 text-emerald-700 border border-emerald-200':'bg-rose-50 text-rose-700 border border-rose-200' ?>"><?= e($fl['msg']) ?></div>
<?php endforeach; endif; ?>
