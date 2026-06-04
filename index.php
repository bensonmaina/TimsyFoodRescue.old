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
    ['Rescue Food','We collect surplus food and deliver hot meals to children\'s homes. Every meal matters.','utensils','https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=70','from-coral-600/90 to-coral-800/95'],
    ['Pads for Girls','Sanitary towels so no girl misses school during her period. Dignity for every girl.','heart','https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=900&q=70','from-rose-600/90 to-rose-800/95'],
    ['Clean Water','Safe drinking water for homes and schools in dry areas. Water is life.','droplets','https://images.unsplash.com/photo-1541252260730-0412e8e2108e?auto=format&fit=crop&w=900&q=70','from-water-600/90 to-water-800/95'],
];

// Towns we serve
$places = ['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Machakos','Nyeri','Kakamega','Garissa'];

require __DIR__ . '/includes/header.php';
?>
<!-- HERO -->
<section class="relative min-h-[85vh] flex items-center overflow-hidden">
  <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=2000&q=80'"
       alt="Food donation in Kenya" class="absolute inset-0 w-full h-full object-cover object-center hero-z">
  <!-- Animated gradient overlays -->
  <div class="absolute inset-0 bg-gradient-to-r from-coral-950/95 via-coral-900/80 to-water-900/70 animate-gradient-x"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-coral-950/80 via-transparent to-brand-900/50"></div>
  <div class="absolute inset-0 bg-gradient-to-br from-rose-900/20 via-transparent to-water-900/20"></div>
  <!-- Floating particles effect -->
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-coral-500/15 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-1/3 right-1/4 w-96 h-96 bg-water-500/15 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
    <div class="absolute top-1/2 right-1/3 w-48 h-48 bg-rose-500/15 rounded-full blur-3xl animate-float" style="animation-delay: 4s"></div>
    <div class="absolute top-1/3 right-1/2 w-32 h-32 bg-gold-500/10 rounded-full blur-2xl animate-float" style="animation-delay: 3s"></div>
    <div class="absolute bottom-1/4 left-1/3 w-40 h-40 bg-brand-500/10 rounded-full blur-2xl animate-float" style="animation-delay: 5s"></div>
  </div>
  <!-- Decorative grid pattern -->
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 40px 40px;"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 w-full">
    <div class="max-w-2xl">
      <span class="up d1 inline-flex items-center gap-2 glass text-coral-200 text-xs font-semibold px-4 py-2 rounded-full shadow-lg shadow-coral-500/20 hover:shadow-coral-500/30 transition-all duration-300">
        <i data-lucide="map-pin" class="w-4 h-4"></i> Proudly serving children across Kenya
      </span>
      <h1 class="up d2 text-glow mt-5 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.1] tracking-tight">
        Feed a child.<br><span class="gradient-text">Change a life</span> in Kenya.
      </h1>
      <p class="up d3 text-glow mt-5 text-base sm:text-lg text-slate-100 leading-relaxed max-w-xl">
        Got food to share? Tell us what you have, your area and phone number &mdash; we do the rest.
        We also run campaigns for <strong class="text-white">sanitary towels and clean water</strong>.
      </p>
      <div class="up d4 mt-7 flex flex-col sm:flex-row gap-3">
        <a href="<?= url('donate-food.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-coral-500 to-coral-600 hover:from-coral-600 hover:to-coral-700 text-white font-semibold px-6 sm:px-8 py-3.5 sm:py-4 rounded-2xl shadow-xl shadow-coral-900/40 hover:shadow-2xl hover:shadow-coral-900/50 transition-all duration-300 hover:scale-105">
          <i data-lucide="utensils" class="w-5 h-5"></i> Donate Food
        </a>
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 hover:to-brand-700 text-white font-semibold px-6 sm:px-8 py-3.5 sm:py-4 rounded-2xl shadow-xl shadow-brand-900/40 hover:shadow-2xl hover:shadow-brand-900/50 transition-all duration-300 hover:scale-105">
          <i data-lucide="heart-handshake" class="w-5 h-5"></i> Give Cash (M-Pesa / PayPal)
        </a>
      </div>
    </div>
  </div>
  <a href="#how" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/70 animate-bounce-slow hidden sm:block hover:text-white transition-colors"><i data-lucide="chevron-down" class="w-8 h-8"></i></a>
</section>

<!-- HOW IT WORKS -->
<section id="how" class="py-16 sm:py-20 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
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
<section id="campaigns" class="py-16 sm:py-20 relative overflow-hidden">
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
    <div class="mt-10 sm:mt-12 grid gap-6 sm:gap-8 sm:grid-cols-2 lg:grid-cols-3">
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
<section class="py-8 sm:py-12">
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
<section class="py-16 sm:py-20 relative overflow-hidden">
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
<section id="impact" class="py-16 sm:py-20 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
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

<!-- CTA -->
<section class="py-16 sm:py-20 relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-b from-white via-slate-50 to-white"></div>
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-coral-100/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-rose-100/20 rounded-full blur-3xl animate-float" style="animation-delay: 3s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 bg-water-100/15 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal-zoom rounded-[2rem] sm:rounded-[2.5rem] bg-gradient-to-br from-coral-600 via-rose-600 to-water-600 animate-gradient-xy text-white text-center px-6 sm:px-8 py-12 sm:py-20 shadow-2xl shadow-coral-500/30 relative overflow-hidden">
      <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
      <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
      <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
      <div class="relative">
        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-4 sm:mb-6">
          <i data-lucide="heart" class="w-4 h-4 fill-white"></i> Make a difference today
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Every meal counts. So does every <span class="text-coral-200">shilling</span>.</h2>
        <p class="mt-4 sm:mt-5 text-base sm:text-lg text-coral-100 max-w-xl mx-auto leading-relaxed">Support our logistics and reach more children with a cash gift via M-Pesa or PayPal.</p>
        <div class="mt-8 sm:mt-10 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
          <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-white text-coral-700 font-semibold px-6 sm:px-8 py-3.5 sm:py-4.5 rounded-2xl hover:bg-coral-50 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
            <i data-lucide="smartphone" class="w-5 h-5"></i> Donate via M-Pesa
          </a>
          <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 glass text-white font-semibold px-6 sm:px-8 py-3.5 sm:py-4.5 rounded-2xl hover:bg-white/20 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
            <i data-lucide="globe" class="w-5 h-5"></i> Donate via PayPal
          </a>
        </div>
        <div class="mt-6 sm:mt-8 flex items-center justify-center gap-4 sm:gap-6 text-xs sm:text-sm text-white/80 flex-wrap">
          <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-4 h-4"></i> Secure payments</span>
          <span class="flex items-center gap-1"><i data-lucide="zap" class="w-4 h-4"></i> Instant processing</span>
          <span class="flex items-center gap-1"><i data-lucide="heart-handshake" class="w-4 h-4"></i> 100% transparent</span>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
