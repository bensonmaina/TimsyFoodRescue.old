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
<section class="relative min-h-screen flex items-center overflow-hidden">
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
  </div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20 w-full">
    <div class="max-w-2xl">
      <span class="up d1 inline-flex items-center gap-2 glass text-coral-200 text-xs font-semibold px-4 py-2 rounded-full shadow-lg shadow-coral-500/20 hover:shadow-coral-500/30 transition-all duration-300">
        <i data-lucide="map-pin" class="w-4 h-4"></i> Proudly serving children across Kenya
      </span>
      <h1 class="up d2 text-glow mt-6 text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white leading-[1.05] tracking-tight">
        Feed a child.<br><span class="gradient-text">Change a life</span> in Kenya.
      </h1>
      <p class="up d3 text-glow mt-7 text-lg text-slate-100 leading-relaxed max-w-xl">
        Got food to share? Tell us what you have, your area and phone number &mdash; we do the rest.
        We also run campaigns for <strong class="text-white">sanitary towels and clean water</strong>.
      </p>
      <div class="up d4 mt-9 flex flex-col sm:flex-row gap-4">
        <a href="<?= url('donate-food.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-coral-500 to-coral-600 hover:from-coral-600 hover:to-coral-700 text-white font-semibold px-8 py-4.5 rounded-2xl shadow-xl shadow-coral-900/40 hover:shadow-2xl hover:shadow-coral-900/50 transition-all duration-300 hover:scale-105">
          <i data-lucide="utensils" class="w-5 h-5"></i> Donate Food
        </a>
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 hover:to-brand-700 text-white font-semibold px-8 py-4.5 rounded-2xl shadow-xl shadow-brand-900/40 hover:shadow-2xl hover:shadow-brand-900/50 transition-all duration-300 hover:scale-105">
          <i data-lucide="heart-handshake" class="w-5 h-5"></i> Give Cash (M-Pesa / PayPal)
        </a>
      </div>
      <div class="up d5 mt-12 grid grid-cols-3 gap-5 max-w-lg">
        <div class="glass-card rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
          <p class="text-3xl font-extrabold gradient-text group-hover:animate-wiggle"><?= number_format($stats['food']) ?>+</p>
          <p class="text-sm text-slate-600 mt-1 font-medium">Food donations</p>
        </div>
        <div class="glass-card rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
          <p class="text-3xl font-extrabold gradient-text-blue group-hover:animate-wiggle"><?= number_format($stats['homes']) ?></p>
          <p class="text-sm text-slate-600 mt-1 font-medium">Verified homes</p>
        </div>
        <div class="glass-card rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
          <p class="text-3xl font-extrabold text-coral-600 group-hover:animate-wiggle">KES <?= number_format($stats['cash']) ?></p>
          <p class="text-sm text-slate-600 mt-1 font-medium">Raised via M-Pesa</p>
        </div>
      </div>
    </div>
  </div>
  <a href="#how" class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/70 animate-bounce-slow hidden sm:block hover:text-white transition-colors"><i data-lucide="chevron-down" class="w-8 h-8"></i></a>
</section>

<!-- HOW IT WORKS -->
<section id="how" class="py-24 sm:py-32 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <!-- Background decoration -->
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 left-10 w-72 h-72 bg-brand-100/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-sky-100/30 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-coral-100 to-brand-100 text-coral-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="zap" class="w-4 h-4"></i> How it works
      </span>
      <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">Three simple steps to <span class="gradient-text">make an impact</span></h2>
    </div>
    <div class="mt-16 grid gap-8 md:grid-cols-3">
      <?php
      $steps = [
        ['clipboard-list','1. Tell us what you have','Enter the food, your location and phone number. No account needed — it takes under a minute.','from-coral-400 to-coral-600'],
        ['truck','2. We coordinate pickup','Our team contacts you on phone/WhatsApp to arrange a quick, safe collection of the food.','from-brand-400 to-brand-600'],
        ['heart','3. Children get fed','We deliver to a verified rescue home near you and share the impact back with you.','from-coral-400 to-brand-600'],
      ];
      foreach ($steps as $i => $s): ?>
      <div class="reveal card-lift glass-card rounded-3xl p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group" style="transition-delay:<?= $i*120 ?>ms">
        <div class="grid place-items-center w-16 h-16 rounded-2xl bg-gradient-to-br <?= $s[3] ?> text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300"><i data-lucide="<?= $s[0] ?>" class="w-8 h-8"></i></div>
        <h3 class="text-xl font-bold text-slate-900"><?= e($s[1]) ?></h3>
        <p class="mt-4 text-slate-600 leading-relaxed"><?= e($s[2]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CAMPAIGNS -->
<section id="campaigns" class="py-24 sm:py-32 relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-coral-100 to-water-100 text-coral-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="heart" class="w-4 h-4"></i> Our campaigns
      </span>
      <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">More than <span class="gradient-text">food</span></h2>
      <p class="mt-4 text-lg text-slate-600">Pick a cause close to your heart. Every gift goes straight to children in Kenya.</p>
    </div>
    <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($campaigns as $i => $c): ?>
      <div class="reveal-zoom group card-lift relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[26rem] flex" style="transition-delay:<?= $i*110 ?>ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('<?= e($c[3]) ?>')"></div>
        <div class="absolute inset-0 bg-gradient-to-t <?= $c[4] ?>"></div>
        <div class="relative p-8 flex flex-col justify-end text-white">
          <span class="grid place-items-center w-16 h-16 rounded-2xl glass mb-6 group-hover:scale-110 group-hover:rotate-6 transition shadow-xl group-hover:shadow-2xl"><i data-lucide="<?= $c[2] ?>" class="w-8 h-8"></i></span>
          <h3 class="text-2xl font-bold"><?= e($c[0]) ?></h3>
          <p class="mt-3 text-sm text-white/90 leading-relaxed"><?= e($c[1]) ?></p>
          <a href="<?= url('donate-cash.php') ?>" class="btn-press mt-6 inline-flex items-center gap-2 text-sm font-semibold bg-white text-slate-900 px-6 py-3 rounded-xl w-max hover:bg-white/90 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">Support <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- WHERE WE WORK -->
<section class="pb-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal-zoom rounded-3xl bg-gradient-to-r from-coral-600 via-coral-700 to-brand-600 animate-gradient-x text-white px-8 py-12 text-center shadow-xl shadow-coral-500/30">
      <p class="text-sm font-semibold text-coral-200 flex items-center justify-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Where we work</p>
      <div class="mt-6 flex flex-wrap justify-center gap-3">
        <?php foreach ($places as $p): ?>
          <span class="glass text-sm px-5 py-2.5 rounded-full hover:bg-white/20 transition cursor-default shadow-sm hover:shadow-md hover:scale-105 transform duration-300"><?= e($p) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- TWO PATHS -->
<section class="py-24 sm:py-32 relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-2">
    <div class="reveal card-lift group relative overflow-hidden rounded-3xl bg-gradient-to-br from-coral-600 to-coral-700 text-white p-12 shadow-xl shadow-coral-500/30 hover:shadow-2xl hover:shadow-coral-500/40 transition-all duration-300">
      <i data-lucide="utensils-crossed" class="absolute -right-8 -bottom-8 w-52 h-52 text-white/10 group-hover:scale-110 group-hover:rotate-6 transition duration-500"></i>
      <h3 class="text-3xl font-bold">Have food to donate?</h3>
      <p class="mt-4 text-orange-100 max-w-md leading-relaxed">Restaurants, supermarkets, events or individuals — your surplus can become someone's meal.</p>
      <a href="<?= url('donate-food.php') ?>" class="btn-press mt-8 inline-flex items-center gap-2.5 bg-white text-coral-700 font-semibold px-7 py-3.5 rounded-xl hover:bg-coral-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">Donate food <i data-lucide="arrow-right" class="w-5 h-5"></i></a>
    </div>
    <div class="reveal card-lift group relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 to-brand-700 text-white p-12 shadow-xl shadow-brand-500/30 hover:shadow-2xl hover:shadow-brand-500/40 transition-all duration-300" style="transition-delay:120ms">
      <i data-lucide="home" class="absolute -right-8 -bottom-8 w-52 h-52 text-white/5 group-hover:scale-110 group-hover:-rotate-6 transition duration-500"></i>
      <h3 class="text-3xl font-bold">Run a children's rescue home?</h3>
      <p class="mt-4 text-sky-100 max-w-md leading-relaxed">Register to receive rescued food. We verify every home to keep donors' trust and children safe.</p>
      <a href="<?= url('register-home.php') ?>" class="btn-press mt-8 inline-flex items-center gap-2.5 bg-white text-brand-700 font-semibold px-7 py-3.5 rounded-xl hover:bg-brand-50 shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">Register your home <i data-lucide="arrow-right" class="w-5 h-5"></i></a>
    </div>
  </div>
</section>

<!-- IMPACT / VERIFIED HOMES -->
<section id="impact" class="py-24 sm:py-32 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-40 right-20 w-80 h-80 bg-green-100/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-40 left-20 w-72 h-72 bg-brand-100/30 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-100 to-emerald-100 text-brand-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="badge-check" class="w-4 h-4"></i> Verified homes
      </span>
      <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">Where your <span class="gradient-text-blue">donations go</span></h2>
      <p class="mt-4 text-lg text-slate-600">Every home below has been verified by our team.</p>
    </div>
    <div class="mt-16 grid gap-8 md:grid-cols-3">
      <?php if (!$homes): ?>
        <p class="text-slate-500 col-span-3 text-center text-lg">Verified homes will appear here soon.</p>
      <?php else: foreach ($homes as $hi => $h): ?>
      <div class="reveal card-lift glass-card rounded-3xl p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group" style="transition-delay:<?= $hi*120 ?>ms">
        <div class="flex items-center justify-between">
          <span class="grid place-items-center w-14 h-14 rounded-2xl bg-gradient-to-br from-coral-400 to-coral-600 text-white shadow-lg group-hover:scale-110 transition-transform duration-300"><i data-lucide="home" class="w-7 h-7"></i></span>
          <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-3 py-1.5 rounded-full border border-green-200 shadow-sm"><i data-lucide="badge-check" class="w-3.5 h-3.5"></i> Verified</span>
        </div>
        <h3 class="mt-5 text-xl font-bold text-slate-900"><?= e($h['home_name']) ?></h3>
        <p class="text-sm text-slate-500 flex items-center gap-1.5 mt-2"><i data-lucide="map-pin" class="w-4 h-4"></i> <?= e($h['location']) ?>, <?= e($h['county']) ?></p>
        <p class="mt-4 text-slate-600 text-sm leading-relaxed line-clamp-3"><?= e($h['description']) ?></p>
        <p class="mt-5 text-sm font-semibold text-slate-700"><?= (int)$h['children_count'] ?> children supported</p>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-24 sm:py-32 relative overflow-hidden">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal-zoom rounded-[2.5rem] bg-gradient-to-br from-coral-600 via-rose-600 to-water-600 animate-gradient-xy text-white text-center px-8 py-20 shadow-2xl shadow-coral-500/30">
      <h2 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Every meal counts. So does every <span class="text-coral-200">shilling</span>.</h2>
      <p class="mt-5 text-lg text-coral-100 max-w-xl mx-auto leading-relaxed">Support our logistics and reach more children with a cash gift via M-Pesa or PayPal.</p>
      <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-white text-coral-700 font-semibold px-8 py-4.5 rounded-2xl hover:bg-coral-50 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300"><i data-lucide="smartphone" class="w-5 h-5"></i> Donate via M-Pesa</a>
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 glass text-white font-semibold px-8 py-4.5 rounded-2xl hover:bg-white/20 shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300"><i data-lucide="globe" class="w-5 h-5"></i> Donate via PayPal</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
