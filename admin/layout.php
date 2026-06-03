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
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif}[x-cloak]{display:none!important}</style>
</head>
<body class="bg-slate-100 min-h-screen" x-data="{sidebar:false}">
<!-- Mobile topbar -->
<div class="lg:hidden fixed top-0 inset-x-0 z-40 bg-white border-b border-slate-200 h-14 flex items-center justify-between px-4">
  <span class="font-extrabold">Timsy<span class="text-emerald-500">Admin</span></span>
  <button @click="sidebar=!sidebar" class="w-10 h-10 grid place-items-center"><i data-lucide="menu"></i></button>
</div>
<div x-show="sidebar" x-cloak @click="sidebar=false" class="lg:hidden fixed inset-0 bg-black/40 z-40"></div>

<!-- Sidebar -->
<aside :class="sidebar?'translate-x-0':'-translate-x-full'" class="fixed lg:translate-x-0 z-50 inset-y-0 left-0 w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform">
  <div class="h-16 flex items-center gap-2 px-6 font-extrabold text-white text-lg border-b border-slate-800">
    <span class="grid place-items-center w-8 h-8 rounded-lg bg-emerald-600"><i data-lucide="sprout" class="w-4 h-4"></i></span>
    Timsy<span class="text-emerald-400">Admin</span>
  </div>
  <nav class="flex-1 p-3 space-y-1">
    <?php foreach ($nav as $file => $info): $is = $active === $file; ?>
      <a href="<?= url('admin/' . $file) ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition <?= $is ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800' ?>">
        <i data-lucide="<?= $info[1] ?>" class="w-5 h-5"></i> <?= e($info[0]) ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="p-3 border-t border-slate-800">
    <div class="px-4 py-2 text-sm">
      <p class="text-white font-semibold"><?= e(admin()['name']) ?></p>
      <p class="text-slate-500 text-xs truncate"><?= e(admin()['email']) ?></p>
    </div>
    <a href="<?= url('admin/logout.php') ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium hover:bg-slate-800 text-rose-300"><i data-lucide="log-out" class="w-5 h-5"></i> Logout</a>
  </div>
</aside>

<!-- Main -->
<main class="lg:pl-64 pt-14 lg:pt-0">
  <header class="bg-white border-b border-slate-200 px-6 py-5 flex items-center justify-between">
    <div>
      <h1 class="text-xl font-bold text-slate-900"><?= e($adminTitle) ?></h1>
      <p class="text-sm text-slate-500"><?= date('l, j F Y') ?></p>
    </div>
    <a href="<?= url('index.php') ?>" target="_blank" class="hidden sm:inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-emerald-600"><i data-lucide="external-link" class="w-4 h-4"></i> View site</a>
  </header>
  <div class="p-4 sm:p-6">
<?php if ($f = get_flashes()): foreach ($f as $fl): ?>
  <div class="mb-4 rounded-xl px-4 py-3 text-sm <?= $fl['type']==='success'?'bg-emerald-50 text-emerald-700 border border-emerald-200':'bg-rose-50 text-rose-700 border border-rose-200' ?>"><?= e($fl['msg']) ?></div>
<?php endforeach; endif; ?>
