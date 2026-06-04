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
      primary: {
        50:'#f0f9ff',100:'#e0f2fe',200:'#bae6fd',300:'#7dd3fc',400:'#38bdf8',
        500:'#0ea5e9',600:'#0284c7',700:'#0369a1',800:'#075985',900:'#0c4a6e',950:'#082f49'
      },
      navy: {
        50:'#f8fafc',100:'#f1f5f9',200:'#e2e8f0',300:'#cbd5e1',400:'#94a3b8',
        500:'#64748b',600:'#475569',700:'#334155',800:'#1e293b',900:'#0f172a',950:'#020617'
      },
      accent: {
        50:'#fef2f2',100:'#fee2e2',200:'#fecaca',300:'#fca5a5',400:'#f87171',
        500:'#ef4444',600:'#dc2626',700:'#b91c1c',800:'#991b1b',900:'#7f1d1d'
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
      'fade-in': 'fade-in 0.3s ease-in'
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
  
  /* Glassmorphism */
  .glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 0, 0, 0.05);
  }
  .glass-dark {
    background: rgba(15, 23, 42, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }
  .glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 0, 0, 0.08);
  }
  
  /* Gradient text */
  .gradient-text {
    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #0369a1 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .gradient-text-blue {
    background: linear-gradient(135deg, #0284c7 0%, #0369a1 50%, #075985 100%);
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
    background: linear-gradient(45deg, #0ea5e9, #0284c7, #0369a1, #075985, #0ea5e9);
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
<header x-data="{mobileMenu:false, dropdown:false}" class="fixed top-0 inset-x-0 z-50 bg-white border-b border-slate-200 shadow-sm">
  <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      <a href="<?= url('index.php') ?>" class="flex items-center gap-3">
        <span class="grid place-items-center w-12 h-12 rounded-lg bg-gradient-to-br from-primary-600 to-primary-700 text-white shadow-lg">
          <i data-lucide="sprout" class="w-6 h-6"></i>
        </span>
        <div>
          <span class="font-bold text-xl text-navy-900">Timsy<span class="text-primary-600">Touch</span></span>
          <p class="text-xs text-slate-500 hidden sm:block">Feeding Kenya's Future</p>
        </div>
      </a>
      
      <!-- Desktop Navigation -->
      <div class="hidden lg:flex items-center gap-8">
        <div class="relative" x-data="{open:false}" @mouseenter="open=true" @mouseleave="open=false">
          <button class="flex items-center gap-1 text-slate-700 hover:text-primary-600 font-medium transition-colors">
            Get Involved <i data-lucide="chevron-down" class="w-4 h-4"></i>
          </button>
          <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="absolute top-full left-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-slate-100 py-2">
            <a href="<?= url('donate-food.php') ?>" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-primary-600 transition-colors">
              <i data-lucide="utensils" class="w-4 h-4"></i> Donate Food
            </a>
            <a href="<?= url('donate-cash.php') ?>" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-primary-600 transition-colors">
              <i data-lucide="heart-handshake" class="w-4 h-4"></i> Donate Cash
            </a>
          </div>
        </div>
        
        <div class="relative" x-data="{open:false}" @mouseenter="open=true" @mouseleave="open=false">
          <button class="flex items-center gap-1 text-slate-700 hover:text-primary-600 font-medium transition-colors">
            Our Work <i data-lucide="chevron-down" class="w-4 h-4"></i>
          </button>
          <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="absolute top-full left-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-slate-100 py-2">
            <a href="<?= url('campaigns.php') ?>" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-primary-600 transition-colors">
              <i data-lucide="heart" class="w-4 h-4"></i> Campaigns
            </a>
            <a href="<?= url('impact.php') ?>" class="flex items-center gap-3 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-primary-600 transition-colors">
              <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Our Impact
            </a>
          </div>
        </div>
        
        <a href="<?= url('register-home.php') ?>" class="text-slate-700 hover:text-primary-600 font-medium transition-colors">Rescue Homes</a>
        <a href="<?= url('impact.php') ?>" class="text-slate-700 hover:text-primary-600 font-medium transition-colors">Impact</a>
        
        <a href="<?= url('donate-cash.php') ?>" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-2.5 rounded-lg transition-colors shadow-lg shadow-primary-500/30">
          <i data-lucide="heart-handshake" class="w-4 h-4"></i> Donate Now
        </a>
      </div>
      
      <!-- Mobile Menu Button -->
      <button @click="mobileMenu=!mobileMenu" class="lg:hidden grid place-items-center w-10 h-10 rounded-lg hover:bg-slate-100 transition">
        <i x-show="!mobileMenu" data-lucide="menu" class="w-5 h-5 text-slate-700"></i>
        <i x-show="mobileMenu" x-cloak data-lucide="x" class="w-5 h-5 text-slate-700"></i>
      </button>
    </div>
  </nav>
  
  <!-- Mobile Menu -->
  <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
       class="lg:hidden bg-white border-t border-slate-200">
    <div class="px-4 py-6 space-y-4">
      <div x-data="{open:false}">
        <button @click="open=!open" class="flex items-center justify-between w-full text-slate-700 font-medium py-2">
          Get Involved <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="open?'rotate-180':''"></i>
        </button>
        <div x-show="open" x-collapse class="pl-4 space-y-2 mt-2">
          <a href="<?= url('donate-food.php') ?>" class="block py-2 text-slate-600 hover:text-primary-600">Donate Food</a>
          <a href="<?= url('donate-cash.php') ?>" class="block py-2 text-slate-600 hover:text-primary-600">Donate Cash</a>
        </div>
      </div>
      
      <div x-data="{open:false}">
        <button @click="open=!open" class="flex items-center justify-between w-full text-slate-700 font-medium py-2">
          Our Work <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="open?'rotate-180':''"></i>
        </button>
        <div x-show="open" x-collapse class="pl-4 space-y-2 mt-2">
          <a href="<?= url('campaigns.php') ?>" class="block py-2 text-slate-600 hover:text-primary-600">Campaigns</a>
          <a href="<?= url('impact.php') ?>" class="block py-2 text-slate-600 hover:text-primary-600">Our Impact</a>
        </div>
      </div>
      
      <a href="<?= url('register-home.php') ?>" class="block py-2 text-slate-700 font-medium">Rescue Homes</a>
      <a href="<?= url('impact.php') ?>" class="block py-2 text-slate-700 font-medium">Impact</a>
      
      <div class="pt-4 border-t border-slate-200">
        <a href="<?= url('donate-cash.php') ?>" class="block w-full text-center bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 rounded-lg transition-colors">
          Donate Now
        </a>
      </div>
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
