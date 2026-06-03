<?php
require_once __DIR__ . '/functions.php';
$page = $page ?? '';
$title = isset($pageTitle) ? ($pageTitle . ' · ' . SITE_NAME) : SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e(SITE_TAGLINE) ?>">
<title><?= e($title) ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: { extend: {
    colors: {
      brand: { 50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d' },
      sun: { 400:'#fb923c',500:'#f97316',600:'#ea580c' }
    },
    fontFamily: { sans: ['Plus Jakarta Sans','system-ui','sans-serif'] }
  }}
}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<style>[x-cloak]{display:none!important}</style>
</head>
<body class="font-sans bg-white text-slate-800 antialiased">
<header x-data="{open:false, scrolled:false}" @scroll.window="scrolled = window.pageYOffset > 20"
        class="fixed top-0 inset-x-0 z-50 transition-all"
        :class="scrolled || open ? 'bg-white/95 backdrop-blur shadow-sm' : 'bg-transparent'">
  <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 md:h-20">
      <a href="<?= url('index.php') ?>" class="flex items-center gap-2 font-extrabold text-lg md:text-xl">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-600 text-white"><i data-lucide="sprout" class="w-5 h-5"></i></span>
        <span :class="(scrolled||open)?'text-slate-900':'text-white'" class="<?= $page==='home' ? '' : 'text-slate-900' ?>">Timsy<span class="text-brand-500">FoodRescue</span></span>
      </a>
      <div class="hidden md:flex items-center gap-1">
        <?php
          $nav = [ 'index.php#how'=>'How it works', 'donate-food.php'=>'Donate Food', 'register-home.php'=>'Rescue Homes', 'index.php#impact'=>'Impact' ];
          $linkColor = $page==='home' ? "(scrolled||open)?'text-slate-700':'text-white/90'" : "'text-slate-700'";
          foreach ($nav as $href=>$label): ?>
          <a href="<?= url($href) ?>" :class="<?= $linkColor ?>" class="px-3 py-2 text-sm font-medium hover:text-brand-600 transition rounded-lg"><?= $label ?></a>
        <?php endforeach; ?>
        <a href="<?= url('donate-cash.php') ?>" class="ml-2 inline-flex items-center gap-2 bg-sun-500 hover:bg-sun-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
          <i data-lucide="heart-handshake" class="w-4 h-4"></i> Donate Cash
        </a>
      </div>
      <button @click="open=!open" class="md:hidden grid place-items-center w-10 h-10 rounded-lg"
              :class="(scrolled||open)?'text-slate-900':'text-white'">
        <i x-show="!open" data-lucide="menu"></i>
        <i x-show="open" x-cloak data-lucide="x"></i>
      </button>
    </div>
  </nav>
  <!-- Mobile menu -->
  <div x-show="open" x-cloak x-transition class="md:hidden bg-white border-t border-slate-100 px-4 py-4 space-y-1">
    <a href="<?= url('index.php#how') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">How it works</a>
    <a href="<?= url('donate-food.php') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Donate Food</a>
    <a href="<?= url('register-home.php') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Rescue Homes</a>
    <a href="<?= url('index.php#impact') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Impact</a>
    <a href="<?= url('donate-cash.php') ?>" class="block text-center bg-sun-500 text-white font-semibold px-4 py-3 rounded-xl mt-2">Donate Cash</a>
  </div>
</header>

<?php $flashes = get_flashes(); if ($flashes): ?>
<div class="fixed top-20 inset-x-0 z-[60] px-4 space-y-2 max-w-xl mx-auto" x-data="{show:true}" x-show="show">
  <?php foreach ($flashes as $f):
    $cls = $f['type']==='success' ? 'bg-emerald-600' : ($f['type']==='error' ? 'bg-rose-600' : 'bg-slate-800'); ?>
    <div class="<?= $cls ?> text-white px-4 py-3 rounded-xl shadow-lg flex items-center justify-between">
      <span><?= e($f['msg']) ?></span>
      <button @click="show=false" class="ml-3 opacity-80 hover:opacity-100">&times;</button>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
