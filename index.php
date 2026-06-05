<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'home';
$pageTitle = 'Home';

// Live stats from DB
try {
    $stats = [
        'food'  => (int) db()->query("SELECT COUNT(*) FROM food_donations")->fetchColumn(),
        'homes' => (int) db()->query("SELECT COUNT(*) FROM rescue_homes WHERE status='verified'")->fetchColumn(),
        'cash'  => (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed' AND method='mpesa'")->fetchColumn(),
    ];
    $homes = db()->query("SELECT home_name, county, location, children_count, description FROM rescue_homes WHERE status='verified' ORDER BY created_at DESC LIMIT 3")->fetchAll();
} catch (Throwable $e) {
    $stats = ['food'=>0,'homes'=>0,'cash'=>0]; $homes = [];
}

// Campaigns: [title, short text, icon, image, gradient]
$campaigns = [
    ['Rescue Food','We collect surplus food and deliver hot meals to children\'s homes. Every meal matters.','utensils','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=900&q=70','from-coral-600/90 to-coral-800/95'],
    ['Pads for Girls','Sanitary towels (Kotex, Always) so no girl misses school during her period. Dignity for every girl.','heart','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=70','from-rose-600/90 to-rose-800/95'],
    ['Clean Water','Safe drinking water delivered by tanker for homes and schools in dry areas. Water is life.','droplets','https://images.unsplash.com/photo-1590846406792-0adc7f938f1d?auto=format&fit=crop&w=900&q=70','from-water-600/90 to-water-800/95'],
];

// Towns we serve
$places = ['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Machakos','Nyeri','Kakamega','Garissa'];

require __DIR__ . '/includes/header.php';
?>
<!-- HERO -->
<section class="relative min-h-screen flex items-center overflow-hidden bg-slate-950">
  <!-- Background image - volunteers distributing food -->
  <div class="absolute inset-0 w-full h-full">
    <img src="https://images.unsplash.com/photo-1593113598332-cd59a0c3a9a1?auto=format&fit=crop&w=2400&q=80"
         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=2400&q=80'"
         alt="Volunteers distributing food donations" class="absolute inset-0 w-full h-full object-cover object-center scale-105 animate-slow-zoom">
  </div>

  <!-- Rich gradient overlays for depth -->
  <div class="absolute inset-0 bg-gradient-to-br from-slate-950/95 via-slate-900/85 to-coral-950/75"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent"></div>
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(249,115,22,0.22),transparent_45%)]"></div>
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.15),transparent_50%)]"></div>

  <!-- Subtle grain texture overlay -->
  <div class="absolute inset-0 opacity-[0.03]" style="background-image:url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noise%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noise)%22/%3E%3C/svg%3E')"></div>

  <!-- Floating decorative orbs -->
  <div class="absolute inset-0 pointer-events-none overflow-hidden">
    <div class="absolute -top-20 -right-20 w-96 h-96 bg-coral-500/10 rounded-full blur-[100px]"></div>
    <div class="absolute -bottom-32 -left-20 w-[28rem] h-[28rem] bg-brand-500/10 rounded-full blur-[100px]"></div>
  </div>

  <!-- Animated dots -->
  <div class="absolute inset-0 opacity-20 pointer-events-none">
    <div class="absolute top-24 left-[15%] w-2.5 h-2.5 bg-coral-400 rounded-full animate-pulse"></div>
    <div class="absolute top-[35%] right-[12%] w-3 h-3 bg-brand-400 rounded-full animate-pulse" style="animation-delay:1.2s"></div>
    <div class="absolute bottom-[30%] left-[25%] w-2 h-2 bg-rose-400 rounded-full animate-pulse" style="animation-delay:2.4s"></div>
    <div class="absolute bottom-[18%] right-[30%] w-3.5 h-3.5 bg-gold-400/80 rounded-full animate-pulse" style="animation-delay:0.8s"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 pb-16 sm:pb-24 w-full">
    <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-10 lg:gap-16 items-center">

      <!-- Left: Content (first on all screens) -->
      <div class="max-w-3xl text-center lg:text-left mx-auto lg:mx-0">
        <span class="up d1 inline-flex items-center gap-2.5 bg-white/8 backdrop-blur-2xl text-coral-200 text-[11px] sm:text-xs font-black px-5 sm:px-6 py-2.5 rounded-full border border-white/15 shadow-lg shadow-coral-500/10 tracking-wide uppercase">
          <span class="relative flex h-2.5 w-2.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-coral-400 opacity-80"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-coral-500"></span>
          </span>
          Live across Kenya
        </span>

        <h1 class="up d2 mt-5 sm:mt-10 text-[2.2rem] min-[380px]:text-[2.6rem] sm:text-6xl lg:text-[4.5rem] font-extrabold text-white leading-[1.08] sm:leading-[1.05] tracking-tight text-glow">
          Donate <span class="text-transparent bg-clip-text bg-gradient-to-r from-coral-300 via-gold-300 to-brand-300 animate-gradient-x">Anything</span><br class="hidden sm:block"/>
          <span class="sm:hidden">&nbsp;</span><span class="text-slate-200 font-bold">That Helps.</span>
        </h1>

        <p class="up d3 mt-4 sm:mt-7 text-[15px] sm:text-lg lg:text-xl text-slate-300 leading-snug sm:leading-relaxed max-w-xl mx-auto lg:mx-0">
          Food, clothes, books, or supplies — whatever you can spare becomes hope in a child's hands. We pick up, verify, and deliver to homes that need it most.
        </p>

        <!-- CTAs -->
        <div class="up d4 mt-6 sm:mt-10 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center lg:justify-start">
          <a href="<?= url('donate-food.php') ?>" class="group btn-press relative inline-flex items-center justify-center gap-3 bg-gradient-to-r from-coral-500 to-rose-500 hover:from-coral-600 hover:to-rose-600 text-white font-bold px-8 sm:px-10 py-4 sm:py-5 rounded-2xl shadow-2xl shadow-coral-500/35 transition-all duration-300 hover:shadow-coral-500/55 hover:scale-105 overflow-hidden">
            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-white/0 via-white/25 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></span>
            <i data-lucide="gift" class="w-5 h-5 sm:w-6 sm:h-6 relative z-10"></i>
            <span class="relative z-10">Donate Items</span>
          </a>
          <a href="<?= url('register-home.php') ?>" class="group btn-press relative inline-flex items-center justify-center gap-3 bg-white/8 backdrop-blur-xl hover:bg-white/15 text-white font-bold px-8 sm:px-10 py-4 sm:py-5 rounded-2xl border border-white/20 hover:border-white/40 shadow-2xl transition-all duration-300 hover:scale-105">
            <i data-lucide="home" class="w-5 h-5 sm:w-6 sm:h-6"></i>
            <span>Register a Home</span>
          </a>
        </div>

        <!-- Quick trust pills -->
        <div class="up d5 mt-6 flex flex-wrap items-center justify-center lg:justify-start gap-2.5 text-xs sm:text-sm text-slate-400">
          <span class="inline-flex items-center gap-2 bg-white/6 border border-white/10 rounded-full px-3.5 py-2 backdrop-blur-md">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-brand-400"></i> Verified homes
          </span>
          <span class="inline-flex items-center gap-2 bg-white/6 border border-white/10 rounded-full px-3.5 py-2 backdrop-blur-md">
            <i data-lucide="truck" class="w-3.5 h-3.5 text-coral-400"></i> Free pickup
          </span>
          <span class="inline-flex items-center gap-2 bg-white/6 border border-white/10 rounded-full px-3.5 py-2 backdrop-blur-md">
            <i data-lucide="clock" class="w-3.5 h-3.5 text-gold-400"></i> Same-day delivery
          </span>
        </div>
      </div>

      <!-- Right: Visual collage -->
      <div class="up d3 w-full max-w-xl mx-auto lg:max-w-none">
        <div class="relative">
          <!-- Main large card -->
          <div class="relative rounded-[2rem] sm:rounded-[2.5rem] bg-white/10 border border-white/15 backdrop-blur-2xl p-3.5 sm:p-4 shadow-2xl shadow-black/40">
            <div class="overflow-hidden rounded-[1.5rem] sm:rounded-[2rem] relative">
              <img src="https://images.unsplash.com/photo-1593113630400-ea4288922497?auto=format&fit=crop&w=1200&q=80"
                   alt="Volunteers packing food donations" class="h-56 sm:h-72 lg:h-80 w-full object-cover hover:scale-105 transition-transform duration-700">
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
              <div class="absolute bottom-4 left-4 sm:bottom-5 sm:left-5 flex items-center gap-2 bg-white/90 backdrop-blur-sm text-slate-900 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                <i data-lucide="heart" class="w-3.5 h-3.5 text-rose-500 fill-rose-500"></i>
                <?= $stats['food'] ?>+ meals rescued
              </div>
            </div>

            <!-- Floating child image -->
            <div class="absolute -top-4 -right-3 sm:-right-6 w-20 h-20 sm:w-28 sm:h-28 rounded-2xl border-4 border-slate-950 shadow-2xl overflow-hidden hidden sm:block">
              <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=400&q=80" alt="Children at a home" class="w-full h-full object-cover">
            </div>

            <!-- Floating food image -->
            <div class="absolute -bottom-4 -left-3 sm:-left-8 w-24 h-24 sm:w-32 sm:h-32 rounded-2xl border-4 border-slate-950 shadow-2xl overflow-hidden z-10 hidden sm:block">
              <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80" alt="Fresh food produce" class="w-full h-full object-cover">
            </div>

            <!-- Stats bar inside card -->
            <div class="mt-4 grid grid-cols-2 gap-3">
              <div class="rounded-2xl bg-white p-4 shadow-lg flex items-center gap-3">
                <span class="grid place-items-center w-11 h-11 rounded-xl bg-gradient-to-br from-brand-100 to-brand-200 text-brand-700 shrink-0">
                  <i data-lucide="check-circle" class="w-5 h-5"></i>
                </span>
                <div>
                  <h3 class="font-extrabold text-slate-900 text-sm">Verified delivery</h3>
                  <p class="text-[11px] text-slate-500 mt-0.5">Every home checked</p>
                </div>
              </div>
              <div class="rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 text-white p-4 shadow-lg flex items-center gap-3">
                <span class="grid place-items-center w-11 h-11 rounded-xl bg-gradient-to-br from-coral-500 to-rose-500 text-white shrink-0">
                  <i data-lucide="timer" class="w-5 h-5"></i>
                </span>
                <div>
                  <h3 class="font-extrabold text-sm">Quick match</h3>
                  <p class="text-[11px] text-slate-400 mt-0.5">Minutes, not days</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Floating stat badge -->
          <div class="absolute -top-2 -left-2 sm:top-4 sm:-left-6 bg-gradient-to-br from-gold-400 to-coral-500 text-slate-950 text-xs font-black px-4 py-2 rounded-2xl shadow-xl rotate-[-6deg] z-20 animate-pulse hidden sm:flex items-center gap-1.5">
            <i data-lucide="zap" class="w-3.5 h-3.5"></i> Fast impact
          </div>

          <!-- Trust row below collage -->
          <div class="mt-8 sm:mt-10 grid grid-cols-3 gap-2 sm:gap-4 max-w-md mx-auto lg:max-w-none">
            <div class="rounded-2xl bg-white/8 border border-white/10 backdrop-blur-xl px-3 py-4 text-center hover:bg-white/12 transition-colors">
              <div class="text-2xl sm:text-3xl font-black text-brand-300"><?= $stats['food'] ?>+</div>
              <div class="text-[11px] sm:text-xs text-slate-400 mt-1 font-medium">Donations</div>
            </div>
            <div class="rounded-2xl bg-white/8 border border-white/10 backdrop-blur-xl px-3 py-4 text-center hover:bg-white/12 transition-colors">
              <div class="text-2xl sm:text-3xl font-black text-coral-300"><?= $stats['homes'] ?>+</div>
              <div class="text-[11px] sm:text-xs text-slate-400 mt-1 font-medium">Homes</div>
            </div>
            <div class="rounded-2xl bg-white/8 border border-white/10 backdrop-blur-xl px-3 py-4 text-center hover:bg-white/12 transition-colors">
              <div class="text-2xl sm:text-3xl font-black text-gold-300">10+</div>
              <div class="text-[11px] sm:text-xs text-slate-400 mt-1 font-medium">Counties</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scroll indicator -->
  <a href="#stats" class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/30 hover:text-white/70 transition-colors group hidden sm:block">
    <div class="flex flex-col items-center gap-2">
      <span class="text-[10px] font-semibold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Scroll</span>
      <i data-lucide="chevron-down" class="w-6 h-6 animate-bounce"></i>
    </div>
  </a>
</section>

<!-- DONATE FEATURE -->
<section class="py-8 sm:py-12 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-50 relative overflow-hidden">
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="grid md:grid-cols-2 gap-6 sm:gap-8">
      <!-- Card 1: Donate Food / Items -->
      <div class="reveal card-lift relative overflow-hidden rounded-3xl bg-gradient-to-br from-coral-600 to-rose-600 text-white p-8 sm:p-10 shadow-xl shadow-coral-500/30 hover:shadow-2xl hover:shadow-coral-500/40 transition-all duration-300 group">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        <i data-lucide="gift" class="absolute -right-6 -bottom-6 w-40 sm:w-48 h-40 sm:h-48 text-white/10 group-hover:scale-110 group-hover:rotate-6 transition duration-500"></i>
        <div class="relative">
          <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-4 sm:mb-5">
            <i data-lucide="package" class="w-4 h-4"></i> Make a donation
          </div>
          <h3 class="text-2xl sm:text-3xl font-bold">Donate <span class="text-gold-300">items</span></h3>
          <p class="mt-3 sm:mt-4 text-white/85 max-w-md leading-relaxed text-sm sm:text-base">
            Tell us what you have and where you are. We pick up and deliver to a verified children's home near you.
          </p>
          <div class="mt-5 sm:mt-6 flex flex-wrap items-center gap-4 sm:gap-6 text-xs sm:text-sm text-white/70">
            <span class="flex items-center gap-1.5"><i data-lucide="package" class="w-4 h-4 text-gold-300"></i> Any category</span>
            <span class="flex items-center gap-1.5"><i data-lucide="truck" class="w-4 h-4 text-gold-300"></i> Fast pickup</span>
            <span class="flex items-center gap-1.5"><i data-lucide="map-pin" class="w-4 h-4 text-gold-300"></i> Nearby homes</span>
          </div>
          <a href="<?= url('donate-food.php') ?>" class="btn-press mt-6 sm:mt-8 inline-flex items-center gap-2.5 bg-white text-coral-700 font-bold px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl hover:bg-coral-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">Donate items <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5"></i></a>
        </div>
      </div>

      <!-- Card 2: Donate Cash -->
      <div class="reveal card-lift relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-water-600 text-white p-8 sm:p-10 shadow-xl shadow-brand-500/30 hover:shadow-2xl hover:shadow-brand-500/40 transition-all duration-300 group" style="transition-delay:120ms">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        <i data-lucide="coins" class="absolute -right-6 -bottom-6 w-40 sm:w-48 h-40 sm:h-48 text-white/10 group-hover:scale-110 group-hover:-rotate-6 transition duration-500"></i>
        <div class="relative">
          <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-4 sm:mb-5">
            <i data-lucide="banknote" class="w-4 h-4"></i> Support with cash
          </div>
          <h3 class="text-2xl sm:text-3xl font-bold">Give cash, <span class="text-brand-200">change lives</span></h3>
          <p class="mt-3 sm:mt-4 text-white/85 max-w-md leading-relaxed text-sm sm:text-base">
            Not near a drop-off? Send M-Pesa or mobile money. Every shilling goes directly to feeding and caring for children in verified homes.
          </p>
          <div class="mt-5 sm:mt-6 flex flex-wrap items-center gap-4 sm:gap-6 text-xs sm:text-sm text-white/70">
            <span class="flex items-center gap-1.5"><i data-lucide="smartphone" class="w-4 h-4 text-brand-200"></i> M-Pesa ready</span>
            <span class="flex items-center gap-1.5"><i data-lucide="banknote" class="w-4 h-4 text-brand-200"></i> Any amount</span>
            <span class="flex items-center gap-1.5"><i data-lucide="heart" class="w-4 h-4 text-brand-200"></i> 100% to kids</span>
          </div>
          <a href="<?= url('donate-cash.php') ?>" class="btn-press mt-6 sm:mt-8 inline-flex items-center gap-2.5 bg-white text-brand-700 font-bold px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl hover:bg-brand-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">Give cash <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section id="stats" class="py-8 sm:py-10 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <!-- Background decoration -->
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 left-10 w-72 h-72 bg-brand-100/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-sky-100/30 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-coral-100/20 rounded-full blur-3xl"></div>
  </div>
  <!-- Decorative grid pattern -->
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #0f172a 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-coral-100 to-brand-100 text-coral-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="zap" class="w-4 h-4"></i> How it works
      </span>
      <h2 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">Three simple steps to <span class="gradient-text">make an impact</span></h2>
    </div>
    <div class="mt-10 sm:mt-12 grid gap-6 sm:gap-8 md:grid-cols-3">
      <?php
      $steps = [
        ['clipboard-list','1. Tell us what you have','Enter the food, your location and phone number. No account needed — it takes under a minute.','from-coral-400 to-coral-600','utensils'],
        ['truck','2. We coordinate pickup','Our team contacts you on phone/WhatsApp to arrange a quick, safe collection of the food.','from-brand-400 to-brand-600','phone'],
        ['heart','3. Children get fed','We deliver to a verified rescue home near you and share the impact back with you.','from-coral-400 to-brand-600','smile'],
      ];
      foreach ($steps as $i => $s): ?>
      <div class="reveal card-lift glass-card rounded-3xl p-6 sm:p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group relative overflow-hidden" style="transition-delay:<?= $i*120 ?>ms">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br <?= $s[3] ?>/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative">
          <div class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br <?= $s[3] ?> text-white mb-4 sm:mb-6 shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
            <i data-lucide="<?= $s[0] ?>" class="w-7 h-7 sm:w-8 sm:h-8"></i>
          </div>
          <div class="flex items-center gap-2 mb-2 sm:mb-3">
            <span class="text-xl sm:text-2xl font-extrabold gradient-text opacity-20"><?= $i + 1 ?></span>
            <div class="h-px flex-1 bg-gradient-to-r from-slate-200 to-transparent"></div>
          </div>
          <h3 class="text-lg sm:text-xl font-bold text-slate-900"><?= e($s[1]) ?></h3>
          <p class="mt-3 sm:mt-4 text-sm sm:text-base text-slate-600 leading-relaxed"><?= e($s[2]) ?></p>
          <div class="mt-4 sm:mt-6 flex items-center gap-2 text-xs sm:text-sm text-slate-500">
            <i data-lucide="<?= $s[4] ?>" class="w-4 h-4"></i>
            <span class="font-medium">Quick & easy</span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CAMPAIGNS -->
<section id="campaigns" class="py-8 sm:py-10 relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-b from-white via-slate-50 to-white"></div>
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-96 h-96 bg-coral-100/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 left-20 w-80 h-80 bg-rose-100/20 rounded-full blur-3xl animate-float" style="animation-delay: 3s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 bg-water-100/15 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-coral-100 to-water-100 text-coral-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="heart" class="w-4 h-4"></i> Our campaigns
      </span>
      <h2 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">More than <span class="gradient-text">food</span></h2>
      <p class="mt-3 text-base sm:text-lg text-slate-600">Pick a cause close to your heart. Every gift goes straight to children in Kenya.</p>
    </div>
    <div class="mt-6 sm:mt-8 grid gap-6 sm:gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($campaigns as $i => $c): ?>
      <div class="reveal-zoom group card-lift relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[24rem] sm:min-h-[28rem] flex" style="transition-delay:<?= $i*110 ?>ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('<?= e($c[3]) ?>')"></div>
        <div class="absolute inset-0 bg-gradient-to-t <?= $c[4] ?>"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <div class="absolute top-4 sm:top-6 right-4 sm:right-6 flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1.5 text-xs font-semibold">
            <i data-lucide="star" class="w-3 h-3 fill-yellow-400 text-yellow-400"></i>
            Featured
          </div>
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl glass mb-4 sm:mb-6 group-hover:scale-110 group-hover:rotate-6 transition shadow-xl group-hover:shadow-2xl"><i data-lucide="<?= $c[2] ?>" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold"><?= e($c[0]) ?></h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed"><?= e($c[1]) ?></p>
          <div class="mt-3 sm:mt-4 flex items-center gap-3 sm:gap-4 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="users" class="w-3 h-3"></i> 1000+ helped</span>
            <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i> Nationwide</span>
          </div>
          <a href="<?= url('donate-cash.php') ?>" class="btn-press mt-4 sm:mt-6 inline-flex items-center gap-2 text-sm font-semibold bg-white text-slate-900 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl w-max hover:bg-white/90 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">Support <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- WHERE WE WORK -->
<section class="py-6 sm:py-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal-zoom rounded-3xl bg-gradient-to-r from-coral-600 via-rose-600 to-water-600 animate-gradient-x text-white px-6 sm:px-8 py-8 sm:py-12 text-center shadow-xl shadow-coral-500/30 relative overflow-hidden">
      <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 30px 30px;"></div>
      <div class="absolute top-0 left-0 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
      <div class="absolute bottom-0 right-0 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
      <div class="relative">
        <p class="text-xs sm:text-sm font-semibold text-coral-200 flex items-center justify-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Where we work</p>
        <h3 class="mt-2 sm:mt-3 text-xl sm:text-2xl font-bold">Serving children across Kenya</h3>
        <div class="mt-4 sm:mt-6 flex flex-wrap justify-center gap-2 sm:gap-3">
          <?php foreach ($places as $p): ?>
            <span class="glass text-xs sm:text-sm px-4 sm:px-5 py-2 sm:py-2.5 rounded-full hover:bg-white/20 transition cursor-default shadow-sm hover:shadow-md hover:scale-105 transform duration-300 relative overflow-hidden group">
              <span class="relative z-10"><?= e($p) ?></span>
              <div class="absolute inset-0 bg-white/20 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300"></div>
            </span>
          <?php endforeach; ?>
        </div>
        <div class="mt-4 sm:mt-6 flex items-center justify-center gap-3 sm:gap-4 text-xs sm:text-sm text-white/80">
          <span class="flex items-center gap-1"><i data-lucide="check-circle" class="w-4 h-4"></i> 10+ counties</span>
          <span class="flex items-center gap-1"><i data-lucide="truck" class="w-4 h-4"></i> Daily pickups</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TWO PATHS -->
<section class="py-12 sm:py-16 relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-b from-white via-slate-50 to-white"></div>
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-coral-100/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-brand-100/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 sm:gap-8 lg:grid-cols-2 relative">
    <div class="reveal card-lift group relative overflow-hidden rounded-3xl bg-gradient-to-br from-coral-600 to-rose-600 text-white p-8 sm:p-12 shadow-xl shadow-coral-500/30 hover:shadow-2xl hover:shadow-coral-500/40 transition-all duration-300">
      <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
      <i data-lucide="utensils-crossed" class="absolute -right-8 -bottom-8 w-40 sm:w-52 h-40 sm:h-52 text-white/10 group-hover:scale-110 group-hover:rotate-6 transition duration-500"></i>
      <div class="relative">
        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-4 sm:mb-6">
          <i data-lucide="sparkles" class="w-4 h-4"></i> For donors
        </div>
        <h3 class="text-2xl sm:text-3xl font-bold">Have food to donate?</h3>
        <p class="mt-3 sm:mt-4 text-orange-100 max-w-md leading-relaxed text-sm sm:text-base">Restaurants, supermarkets, events or individuals — your surplus can become someone's meal.</p>
        <div class="mt-4 sm:mt-6 flex items-center gap-3 sm:gap-4 text-xs sm:text-sm text-white/80">
          <span class="flex items-center gap-1"><i data-lucide="clock" class="w-4 h-4"></i> Quick pickup</span>
          <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-4 h-4"></i> Verified homes</span>
        </div>
        <a href="<?= url('donate-food.php') ?>" class="btn-press mt-6 sm:mt-8 inline-flex items-center gap-2.5 bg-white text-coral-700 font-semibold px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl hover:bg-coral-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">Donate food <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5"></i></a>
      </div>
    </div>
    <div class="reveal card-lift group relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-water-600 text-white p-8 sm:p-12 shadow-xl shadow-brand-500/30 hover:shadow-2xl hover:shadow-brand-500/40 transition-all duration-300" style="transition-delay:120ms">
      <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
      <i data-lucide="home" class="absolute -right-8 -bottom-8 w-40 sm:w-52 h-40 sm:h-52 text-white/5 group-hover:scale-110 group-hover:-rotate-6 transition duration-500"></i>
      <div class="relative">
        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-4 sm:mb-6">
          <i data-lucide="building-2" class="w-4 h-4"></i> For homes
        </div>
        <h3 class="text-2xl sm:text-3xl font-bold">Run a children's rescue home?</h3>
        <p class="mt-3 sm:mt-4 text-sky-100 max-w-md leading-relaxed text-sm sm:text-base">Register to receive rescued food. We verify every home to keep donors' trust and children safe.</p>
        <div class="mt-4 sm:mt-6 flex items-center gap-3 sm:gap-4 text-xs sm:text-sm text-white/80">
          <span class="flex items-center gap-1"><i data-lucide="check-circle" class="w-4 h-4"></i> Free verification</span>
          <span class="flex items-center gap-1"><i data-lucide="truck" class="w-4 h-4"></i> Regular deliveries</span>
        </div>
        <a href="<?= url('register-home.php') ?>" class="btn-press mt-6 sm:mt-8 inline-flex items-center gap-2.5 bg-white text-brand-700 font-semibold px-5 sm:px-7 py-3 sm:py-3.5 rounded-xl hover:bg-brand-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">Register your home <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- IMPACT / VERIFIED HOMES -->
<section id="impact" class="py-8 sm:py-10 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-40 right-20 w-80 h-80 bg-green-100/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-40 left-20 w-72 h-72 bg-brand-100/30 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-coral-100/20 rounded-full blur-3xl"></div>
  </div>
  <!-- Decorative grid pattern -->
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #0f172a 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-100 to-emerald-100 text-brand-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="badge-check" class="w-4 h-4"></i> Verified homes
      </span>
      <h2 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">Where your <span class="gradient-text-blue">donations go</span></h2>
      <p class="mt-3 text-base sm:text-lg text-slate-600">Every home below has been verified by our team.</p>
    </div>
    <div class="mt-10 sm:mt-12 grid gap-6 sm:gap-8 md:grid-cols-3">
      <?php if (!$homes): ?>
        <p class="text-slate-500 col-span-3 text-center text-base sm:text-lg">Verified homes will appear here soon.</p>
      <?php else: foreach ($homes as $hi => $h): ?>
      <div class="reveal card-lift glass-card rounded-3xl p-6 sm:p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group relative overflow-hidden" style="transition-delay:<?= $hi*120 ?>ms">
        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-coral-500/10 to-rose-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative">
          <div class="flex items-center justify-between">
            <span class="grid place-items-center w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-br from-coral-400 to-coral-600 text-white shadow-lg group-hover:scale-110 group-hover:rotate-6 transition-all duration-300"><i data-lucide="home" class="w-6 h-6 sm:w-7 sm:h-7"></i></span>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-3 py-1.5 rounded-full border border-green-200 shadow-sm"><i data-lucide="badge-check" class="w-3.5 h-3.5"></i> Verified</span>
          </div>
          <h3 class="mt-4 sm:mt-5 text-lg sm:text-xl font-bold text-slate-900"><?= e($h['home_name']) ?></h3>
          <p class="text-xs sm:text-sm text-slate-500 flex items-center gap-1.5 mt-2"><i data-lucide="map-pin" class="w-4 h-4"></i> <?= e($h['location']) ?>, <?= e($h['county']) ?></p>
          <p class="mt-3 sm:mt-4 text-slate-600 text-sm leading-relaxed line-clamp-3"><?= e($h['description']) ?></p>
          <div class="mt-4 sm:mt-5 flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
              <i data-lucide="users" class="w-4 h-4 text-coral-500"></i>
              <?= (int)$h['children_count'] ?> children
            </div>
            <div class="flex items-center gap-1 text-xs text-slate-400">
              <i data-lucide="heart" class="w-3 h-3 fill-rose-500 text-rose-500"></i>
              Active
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
