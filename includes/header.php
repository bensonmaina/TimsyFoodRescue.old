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
      brand: { 50:'#fff7ed',100:'#ffedd5',200:'#fed7aa',300:'#fdba74',400:'#fb923c',500:'#f97316',600:'#ea580c',700:'#c2410c',800:'#9a3412',900:'#7c2d12' },
      sky: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' }
    },
    fontFamily: { sans: ['Plus Jakarta Sans','system-ui','sans-serif'] }
  }}
}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<style>
  [x-cloak]{display:none!important}
  @keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}
  @keyframes fadeIn{from{opacity:0}to{opacity:1}}
  @keyframes floaty{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
  @keyframes zoomBg{from{transform:scale(1.12)}to{transform:scale(1)}}
  @keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
  /* scroll reveal */
  .reveal{opacity:0;transform:translateY(30px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
  .reveal.in{opacity:1;transform:none}
  .reveal-zoom{opacity:0;transform:scale(.94);transition:opacity .8s ease,transform .8s cubic-bezier(.22,1,.36,1)}
  .reveal-zoom.in{opacity:1;transform:none}
  /* on-load (above the fold) */
  .up{opacity:0;animation:fadeUp .9s cubic-bezier(.22,1,.36,1) forwards}
  .d1{animation-delay:.12s}.d2{animation-delay:.26s}.d3{animation-delay:.4s}.d4{animation-delay:.54s}.d5{animation-delay:.68s}
  .float{animation:floaty 6s ease-in-out infinite}
  .hero-zoom{animation:zoomBg 1.6s cubic-bezier(.22,1,.36,1) forwards}
  .text-glow{text-shadow:0 2px 18px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.5)}
  .card-lift{transition:transform .35s cubic-bezier(.22,1,.36,1),box-shadow .35s ease}
  .card-lift:hover{transform:translateY(-6px)}
  .btn-press{transition:transform .15s ease,box-shadow .25s ease}
  .btn-press:hover{transform:translateY(-2px)}.btn-press:active{transform:translateY(0) scale(.98)}
  @media (prefers-reduced-motion:reduce){
    .reveal,.reveal-zoom{opacity:1!important;transform:none!important}
    .up{opacity:1!important;animation:none!important}
    .float,.hero-zoom{animation:none!important}
  }
</style>
</head>
<body class="font-sans bg-white text-slate-800 antialiased">
<header x-data="{open:false, scrolled:false}" @scroll.window="scrolled = window.pageYOffset > 20"
        class="fixed top-0 inset-x-0 z-50 transition-all"
        :class="scrolled || open ? 'bg-white/95 backdrop-blur shadow-sm' : 'bg-transparent'">
  <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 md:h-20">
      <a href="<?= url('index.php') ?>" class="flex items-center gap-2 font-extrabold text-lg md:text-xl">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-600 text-white"><i data-lucide="sprout" class="w-5 h-5"></i></span>
        <span :class="(scrolled||open)?'text-slate-900':'text-white'">Timsy<span class="text-sky-500">FoodRescue</span></span>
      </a>
      <div class="hidden md:flex items-center gap-1">
        <?php
          $nav = [ 'index.php#campaigns'=>'Campaigns', 'donate-food.php'=>'Donate Food', 'register-home.php'=>'Rescue Homes', 'index.php#impact'=>'Impact' ];
          $linkColor = "(scrolled||open)?'text-slate-700':'text-white'";
          foreach ($nav as $href=>$label): ?>
          <a href="<?= url($href) ?>" :class="<?= $linkColor ?>" class="px-3 py-2 text-sm font-medium hover:text-brand-600 transition rounded-lg"><?= $label ?></a>
        <?php endforeach; ?>
        <a href="<?= url('donate-cash.php') ?>" class="ml-2 inline-flex items-center gap-2 bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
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
    <a href="<?= url('index.php#campaigns') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Campaigns</a>
    <a href="<?= url('donate-food.php') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Donate Food</a>
    <a href="<?= url('register-home.php') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Rescue Homes</a>
    <a href="<?= url('index.php#impact') ?>" class="block px-3 py-3 rounded-lg text-slate-700 font-medium hover:bg-brand-50">Impact</a>
    <a href="<?= url('donate-cash.php') ?>" class="block text-center bg-sky-500 text-white font-semibold px-4 py-3 rounded-xl mt-2">Donate Cash</a>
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
