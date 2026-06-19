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
      brand: { 
        50:'#ecfdf5',100:'#d1fae5',200:'#a7f3d0',300:'#6ee7b7',400:'#34d399',
        500:'#10b981',600:'#059669',700:'#047857',800:'#065f46',900:'#064e3b',950:'#022c22'
      },
      coral: { 
        50:'#fff7ed',100:'#ffedd5',200:'#fed7aa',300:'#fdba74',400:'#fb923c',
        500:'#f97316',600:'#ea580c',700:'#c2410c',800:'#9a3412',900:'#7c2d12'
      },
      accent: { 
        50:'#f0fdfa',100:'#ccfbf1',200:'#99f6e4',300:'#5eead4',400:'#2dd4bf',
        500:'#14b8a6',600:'#0d9488',700:'#0f766e',800:'#115e59',900:'#134e4a'
      },
      water: {
        50:'#f0f9ff',100:'#e0f2fe',200:'#bae6fd',300:'#7dd3fc',400:'#38bdf8',
        500:'#0ea5e9',600:'#0284c7',700:'#0369a1',800:'#075985',900:'#0c4a6e',950:'#082f49'
      },
      rose: {
        50:'#fff1f2',100:'#ffe4e6',200:'#fecdd3',300:'#fda4af',400:'#fb7185',
        500:'#f43f5e',600:'#e11d48',700:'#be123c',800:'#9f1239',900:'#881337'
      },
      gold: {
        50:'#fefce8',100:'#fef9c3',200:'#fef08a',300:'#fde047',400:'#facc15',
        500:'#eab308',600:'#ca8a04',700:'#a16207',800:'#854d0e',900:'#713f12'
      }
    },
    fontFamily: { sans: ['Plus Jakarta Sans','system-ui','sans-serif'] },
    animation: {
      'gradient-x': 'gradient-x 3s ease infinite',
      'gradient-y': 'gradient-y 3s ease infinite',
      'gradient-xy': 'gradient-xy 5s ease infinite',
      'float': 'float 6s ease-in-out infinite',
      'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
      'spin-slow': 'spin 3s linear infinite',
      'bounce-slow': 'bounce 2s infinite',
      'slide-up': 'slide-up 0.5s ease-out',
      'fade-in': 'fade-in 0.3s ease-in',
      'wiggle': 'wiggle 1s ease-in-out infinite',
      'shimmer': 'shimmer 2s linear infinite'
    },
    keyframes: {
      'gradient-x': {
        '0%, 100%': { 'background-size': '200% 200%', 'background-position': 'left center' },
        '50%': { 'background-size': '200% 200%', 'background-position': 'right center' },
      },
      'gradient-y': {
        '0%, 100%': { 'background-size': '200% 200%', 'background-position': 'center top' },
        '50%': { 'background-size': '200% 200%', 'background-position': 'center bottom' },
      },
      'gradient-xy': {
        '0%, 100%': { 'background-size': '400% 400%', 'background-position': 'left center' },
        '50%': { 'background-size': '400% 400%', 'background-position': 'right center' },
      },
      'float': {
        '0%, 100%': { transform: 'translateY(0)' },
        '50%': { transform: 'translateY(-20px)' },
      },
      'slide-up': {
        '0%': { opacity: '0', transform: 'translateY(20px)' },
        '100%': { opacity: '1', transform: 'translateY(0)' },
      },
      'fade-in': {
        '0%': { opacity: '0' },
        '100%': { opacity: '1' },
      },
      'wiggle': {
        '0%, 100%': { transform: 'rotate(-3deg)' },
        '50%': { transform: 'rotate(3deg)' },
      },
      'shimmer': {
        '0%': { backgroundPosition: '-200% 0' },
        '100%': { backgroundPosition: '200% 0' },
      },
    },
    backdropBlur: { 'xs': '2px' }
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
  @keyframes slideInLeft{from{opacity:0;transform:translateX(-50px)}to{opacity:1;transform:translateX(0)}}
  @keyframes slideInRight{from{opacity:0;transform:translateX(50px)}to{opacity:1;transform:translateX(0)}}
  @keyframes scaleIn{from{opacity:0;transform:scale(0.8)}to{opacity:1;transform:scale(1)}}
  @keyframes rotateIn{from{opacity:0;transform:rotate(-10deg)}to{opacity:1;transform:rotate(0)}}
  @keyframes bounceIn{0%{opacity:0;transform:scale(0.3)}50%{opacity:1;transform:scale(1.05)}70%{transform:scale(0.9)}100%{transform:scale(1)}}
  @keyframes pulseGlow{0%,100%{box-shadow:0 0 20px rgba(249,115,22,0.3)}50%{box-shadow:0 0 40px rgba(249,115,22,0.6)}}
  @keyframes gradientBorder{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
  @keyframes tickDraw{0%{stroke-dashoffset:24}100%{stroke-dashoffset:0}}
  @keyframes slowZoom{0%{transform:scale(1.05)}100%{transform:scale(1.08)}}
  
  /* Glassmorphism */
  .glass {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.25);
  }
  .glass-dark {
    background: rgba(6, 78, 59, 0.75);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.15);
  }
  .glass-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid rgba(255, 255, 255, 0.6);
  }
  
  /* Gradient text */
  .gradient-text {
    background: linear-gradient(135deg, #f97316 0%, #ea580c 50%, #10b981 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .gradient-text-blue {
    background: linear-gradient(135deg, #059669 0%, #0d9488 50%, #065f46 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .gradient-text-water {
    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #0369a1 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .gradient-text-rose {
    background: linear-gradient(135deg, #f43f5e 0%, #e11d48 50%, #be123c 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .gradient-text-gold {
    background: linear-gradient(135deg, #eab308 0%, #ca8a04 50%, #a16207 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  
  /* Animated gradient border */
  .gradient-border {
    position: relative;
    background: white;
    border-radius: 1rem;
  }
  .gradient-border::before {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 1.1rem;
    background: linear-gradient(45deg, #f97316, #ea580c, #10b981, #059669, #f97316);
    background-size: 400% 400%;
    animation: gradientBorder 3s ease infinite;
    z-index: -1;
  }
  
  /* Scroll reveal */
  .reveal{opacity:0;transform:translateY(30px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
  .reveal.in{opacity:1;transform:none}
  .reveal-zoom{opacity:0;transform:scale(.94);transition:opacity .8s ease,transform .8s cubic-bezier(.22,1,.36,1)}
  .reveal-zoom.in{opacity:1;transform:none}
  .reveal-left{opacity:0;transform:translateX(-50px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
  .reveal-left.in{opacity:1;transform:none}
  .reveal-right{opacity:0;transform:translateX(50px);transition:opacity .8s cubic-bezier(.22,1,.36,1),transform .8s cubic-bezier(.22,1,.36,1)}
  .reveal-right.in{opacity:1;transform:none}
  
  /* on-load (above the fold) */
  .up{opacity:0;animation:fadeUp .9s cubic-bezier(.22,1,.36,1) forwards}
  .d1{animation-delay:.12s}.d2{animation-delay:.26s}.d3{animation-delay:.4s}.d4{animation-delay:.54s}.d5{animation-delay:.68s}
  .float{animation:floaty 6s ease-in-out infinite}
  .hero-zoom{animation:zoomBg 1.6s cubic-bezier(.22,1,.36,1) forwards}
  .animate-slow-zoom{animation:slowZoom 20s ease-in-out infinite alternate}
  .text-glow{text-shadow:0 2px 18px rgba(0,0,0,.55),0 1px 3px rgba(0,0,0,.5)}
  .card-lift{transition:transform .35s cubic-bezier(.22,1,.36,1),box-shadow .35s ease}
  .card-lift:hover{transform:translateY(-8px);box-shadow:0 20px 40px rgba(0,0,0,0.1)}
  .btn-press{transition:transform .15s ease,box-shadow .25s ease}
  .btn-press:hover{transform:translateY(-2px)}.btn-press:active{transform:translateY(0) scale(.98)}
  
  /* New hover effects */
  .hover-glow:hover {
    box-shadow: 0 0 30px rgba(249,115,22,0.3);
  }
  .hover-lift:hover {
    transform: translateY(-4px);
  }
  .hover-shimmer {
    position: relative;
    overflow: hidden;
  }
  .hover-shimmer::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
  }
  .hover-shimmer:hover::before {
    left: 100%;
  }
  .icon-pulse:hover {
    animation: pulseGlow 1.5s ease-in-out infinite;
  }
  .text-shine {
    background: linear-gradient(90deg, #f97316, #10b981, #0ea5e9, #f43f5e, #f97316);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: shimmer 3s linear infinite;
  }
  
  /* Custom scrollbar */
  ::-webkit-scrollbar{width:8px}
  ::-webkit-scrollbar-track{background:#f1f5f9}
  ::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}
  ::-webkit-scrollbar-thumb:hover{background:#94a3b8}
  
  @media (prefers-reduced-motion:reduce){
    .reveal,.reveal-zoom,.reveal-left,.reveal-right{opacity:1!important;transform:none!important}
    .up{opacity:1!important;animation:none!important}
    .float,.hero-zoom{animation:none!important}
  }
</style>
</head>
<body class="font-sans bg-white text-slate-800 antialiased">
<header x-data="{open:false, scrolled:false}" @scroll.window="scrolled = window.pageYOffset > 40"
        class="fixed top-0 inset-x-0 z-50 px-3 sm:px-5 pt-3 transition-all duration-500">
  <nav class="max-w-7xl mx-auto rounded-3xl transition-all duration-500"
       :class="scrolled || open ? 'bg-white/95 backdrop-blur-2xl shadow-xl shadow-slate-900/10 border border-white/80' : 'bg-white/10 backdrop-blur-md border border-white/15'">
    <div class="flex items-center justify-between h-16 sm:h-18 px-3 sm:px-5 lg:px-6">
      <a href="<?= url('index.php') ?>" class="group flex items-center gap-2.5 sm:gap-3 font-bold tracking-tight min-w-0">
        <div class="relative grid place-items-center w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-gradient-to-br from-brand-500 via-coral-500 to-rose-500 text-white shadow-lg shadow-coral-500/25 group-hover:scale-105 transition-transform duration-300">
          <i data-lucide="heart-handshake" class="w-6 h-6"></i>
          <span class="absolute -right-1 -top-1 grid place-items-center w-4 h-4 rounded-full bg-gold-400 ring-2 ring-white"></span>
        </div>
        <span :class="(scrolled||open)?'text-slate-950':'text-white'" class="text-lg sm:text-xl transition-colors duration-500 truncate">
          Timsy<span class="text-coral-400">Touch</span>
        </span>
      </a>
      <div class="hidden lg:flex items-center gap-2 rounded-full px-2 py-2"
           :class="scrolled ? 'bg-slate-100/80' : 'bg-white/10'">
        <?php
          $nav = [ 'index.php'=>'Home', 'campaigns.php'=>'Campaigns', 'donate-food.php'=>'Donate', 'register-home.php'=>'Childrens Home', 'impact.php'=>'Impact' ];
          $linkColor = "scrolled ? 'text-slate-700 hover:text-brand-700 hover:bg-white' : 'text-white/90 hover:text-white hover:bg-white/10'";
          foreach ($nav as $href=>$label): ?>
          <a href="<?= url($href) ?>" :class="<?= $linkColor ?>" class="text-sm font-semibold px-4 py-2.5 rounded-full transition-all duration-300"><?= $label ?></a>
        <?php endforeach; ?>
      </div>
      <div class="hidden lg:flex items-center gap-3">
        <a href="<?= whatsapp_link(ORG_WHATSAPP, 'Hello Timsy Touch, I want to help.') ?>" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold px-4 py-2.5 rounded-full transition-all duration-300"
           :class="scrolled ? 'text-brand-700 bg-brand-50 hover:bg-brand-100' : 'text-white bg-white/10 hover:bg-white/20'">
          <i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp
        </a>
        <a href="<?= url('donate-cash.php') ?>" class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-500 to-coral-500 hover:from-brand-600 hover:to-coral-600 text-white text-sm font-bold px-5 py-3 rounded-full shadow-lg shadow-coral-500/25 transition-all duration-300 hover:shadow-coral-500/40 hover:-translate-y-0.5">
          <i data-lucide="heart" class="w-4 h-4"></i> Give Cash
        </a>
      </div>
      <button @click="open=!open" class="lg:hidden grid place-items-center w-11 h-11 rounded-2xl transition-all duration-300"
              :class="(scrolled||open)?'text-slate-900 bg-slate-100':'text-white bg-white/10'">
        <i x-show="!open" data-lucide="menu" class="w-6 h-6"></i>
        <i x-show="open" x-cloak data-lucide="x" class="w-6 h-6"></i>
      </button>
    </div>
  </nav>
  <!-- Mobile menu -->
  <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
       class="lg:hidden max-w-7xl mx-auto mt-3 bg-white/95 backdrop-blur-2xl border border-white/80 rounded-3xl px-4 py-5 shadow-2xl shadow-slate-900/15">
    <div class="grid gap-2">
      <a href="<?= url('index.php') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-700 font-semibold bg-slate-50 hover:bg-brand-50 transition-all duration-300">
        <i data-lucide="home" class="w-5 h-5 text-brand-500"></i> Home
      </a>
      <a href="<?= url('campaigns.php') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-700 font-semibold bg-slate-50 hover:bg-brand-50 transition-all duration-300">
        <i data-lucide="heart" class="w-5 h-5 text-brand-500"></i> Campaigns
      </a>
      <a href="<?= url('donate-food.php') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-700 font-semibold bg-slate-50 hover:bg-coral-50 transition-all duration-300">
        <i data-lucide="gift" class="w-5 h-5 text-coral-500"></i> Donate Food
      </a>
      <a href="<?= url('register-home.php') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-700 font-semibold bg-slate-50 hover:bg-water-50 transition-all duration-300">
        <i data-lucide="home" class="w-5 h-5 text-water-500"></i> Childrens Home
      </a>
      <a href="<?= url('impact.php') ?>" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-slate-700 font-semibold bg-slate-50 hover:bg-rose-50 transition-all duration-300">
        <i data-lucide="bar-chart-3" class="w-5 h-5 text-rose-500"></i> Impact
      </a>
    </div>
    <div class="mt-4 grid sm:grid-cols-2 gap-3">
      <a href="<?= url('donate-cash.php') ?>" class="flex items-center justify-center gap-2.5 bg-gradient-to-r from-brand-500 to-coral-500 text-white font-bold px-4 py-3.5 rounded-2xl shadow-lg shadow-coral-500/25 transition-all duration-300">
        <i data-lucide="heart" class="w-5 h-5"></i> Give Cash
      </a>
      <a href="<?= whatsapp_link(ORG_WHATSAPP, 'Hello Timsy Touch, I want to help.') ?>" target="_blank" class="flex items-center justify-center gap-2.5 bg-slate-900 text-white font-bold px-4 py-3.5 rounded-2xl transition-all duration-300">
        <i data-lucide="message-circle" class="w-5 h-5"></i> WhatsApp
      </a>
    </div>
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
