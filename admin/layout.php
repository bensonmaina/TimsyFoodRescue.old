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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}[x-cloak]{display:none!important}</style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-slate-100 to-slate-50 min-h-screen" x-data="{sidebar:false}">
<!-- Mobile topbar -->
<div class="lg:hidden fixed top-0 inset-x-0 z-40 bg-white/80 backdrop-blur-xl border-b border-slate-200/50 h-16 flex items-center justify-between px-4 shadow-sm">
  <div class="flex items-center gap-2">
    <span class="grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/30"><i data-lucide="sprout" class="w-5 h-5"></i></span>
    <span class="font-extrabold text-lg bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">TimsyAdmin</span>
  </div>
  <button @click="sidebar=!sidebar" class="w-10 h-10 grid place-items-center rounded-xl bg-slate-100 hover:bg-slate-200 transition"><i data-lucide="menu" class="w-5 h-5 text-slate-600"></i></button>
</div>
<div x-show="sidebar" x-cloak @click="sidebar=false" class="lg:hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 transition-opacity"></div>

<!-- Sidebar -->
<aside :class="sidebar?'translate-x-0':'-translate-x-full'" class="fixed lg:translate-x-0 z-50 inset-y-0 left-0 w-72 bg-gradient-to-b from-slate-900 via-slate-900 to-slate-800 text-slate-300 flex flex-col transition-transform shadow-2xl border-r border-slate-800/50">
  <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800/50">
    <span class="grid place-items-center w-11 h-11 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-xl shadow-orange-500/30"><i data-lucide="sprout" class="w-6 h-6"></i></span>
    <div>
      <span class="font-extrabold text-xl text-white">Timsy</span><span class="font-extrabold text-xl text-orange-400">Admin</span>
      <p class="text-xs text-slate-500 mt-0.5">Food Rescue Dashboard</p>
    </div>
  </div>
  <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
    <?php foreach ($nav as $file => $info): $is = $active === $file; ?>
      <a href="<?= url('admin/' . $file) ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-200 <?= $is ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/25' : 'hover:bg-slate-800/50 hover:text-white' ?>">
        <i data-lucide="<?= $info[1] ?>" class="w-5 h-5 <?= $is ? '' : 'text-slate-400' ?>"></i> 
        <span><?= e($info[0]) ?></span>
        <?php if ($is): ?><span class="ml-auto w-2 h-2 rounded-full bg-white/80"></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="p-4 border-t border-slate-800/50 bg-slate-900/50">
    <div class="px-4 py-3 mb-2 rounded-2xl bg-slate-800/50 border border-slate-700/50">
      <div class="flex items-center gap-3">
        <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg shadow-emerald-500/20">
          <i data-lucide="user" class="w-5 h-5"></i>
        </span>
        <div class="flex-1 min-w-0">
          <p class="text-white font-semibold text-sm truncate"><?= e(admin()['name']) ?></p>
          <p class="text-slate-500 text-xs truncate"><?= e(admin()['email']) ?></p>
        </div>
      </div>
    </div>
    <a href="<?= url('admin/logout.php') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium hover:bg-rose-500/10 hover:text-rose-400 text-slate-400 transition-all duration-200">
      <i data-lucide="log-out" class="w-5 h-5"></i> 
      <span>Logout</span>
    </a>
  </div>
</aside>

<!-- Main -->
<main class="lg:pl-72 pt-16 lg:pt-0">
  <header class="bg-white/70 backdrop-blur-xl border-b border-slate-200/50 px-6 lg:px-8 py-6 flex items-center justify-between sticky top-0 z-30 shadow-sm">
    <div>
      <h1 class="text-2xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent"><?= e($adminTitle) ?></h1>
      <p class="text-sm text-slate-500 mt-1 flex items-center gap-2">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <?= date('l, j F Y') ?>
      </p>
    </div>
    <div class="flex items-center gap-3">
      <a href="<?= url('index.php') ?>" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all duration-200 shadow-sm">
        <i data-lucide="external-link" class="w-4 h-4"></i> 
        <span>View site</span>
      </a>
    </div>
  </header>
  <div class="p-4 sm:p-6 lg:p-8">
<?php if ($f = get_flashes()): foreach ($f as $fl): ?>
  <div class="mb-6 rounded-2xl px-5 py-4 text-sm flex items-center gap-3 shadow-sm <?= $fl['type']==='success'?'bg-gradient-to-r from-emerald-50 to-emerald-100 text-emerald-700 border border-emerald-200':'bg-gradient-to-r from-rose-50 to-rose-100 text-rose-700 border border-rose-200' ?>">
    <span class="grid place-items-center w-8 h-8 rounded-xl <?= $fl['type']==='success'?'bg-emerald-500 text-white':'bg-rose-500 text-white' ?> shrink-0">
      <i data-lucide="<?= $fl['type']==='success'?'check':'alert-triangle' ?>" class="w-4 h-4"></i>
    </span>
    <span class="font-medium"><?= e($fl['msg']) ?></span>
  </div>
<?php endforeach; endif; ?>
