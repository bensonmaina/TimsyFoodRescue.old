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
    ['Rescue Food','We collect surplus food and deliver hot meals to children\'s homes.','utensils','https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=70','from-orange-600/90 to-orange-800/95'],
    ['Pads for Girls','Sanitary towels so no girl misses school during her period.','heart','https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=900&q=70','from-pink-600/90 to-rose-800/95'],
    ['Clean Water','Safe drinking water for homes and schools in dry areas.','droplets','https://images.unsplash.com/photo-1541252260730-0412e8e2108e?auto=format&fit=crop&w=900&q=70','from-sky-600/90 to-blue-800/95'],
    ['School Feeding','A daily plate of food keeps children learning, not hungry.','graduation-cap','https://images.unsplash.com/photo-1497486751825-1233686d5d80?auto=format&fit=crop&w=900&q=70','from-indigo-600/90 to-purple-800/95'],
];

// Towns we serve
$places = ['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Machakos','Nyeri','Kakamega','Garissa'];

require __DIR__ . '/includes/header.php';
?>
<!-- HERO -->
<section class="relative min-h-screen flex items-center overflow-hidden">
  <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=2000&q=80'"
       alt="Children in Kenya" class="absolute inset-0 w-full h-full object-cover object-center hero-zoom">
  <!-- Readability overlays -->
  <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/70 to-slate-800/50"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-brand-900/60 via-transparent to-slate-900/30"></div>
  <div class="absolute inset-0 bg-gradient-to-br from-sky-900/20 via-transparent to-brand-900/20"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-16 w-full">
    <div class="max-w-2xl">
      <span class="up d1 inline-flex items-center gap-2 bg-white/10 border border-white/20 text-orange-200 text-xs font-semibold px-3 py-1.5 rounded-full backdrop-blur">
        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> Proudly serving children across Kenya
      </span>
      <h1 class="up d2 text-glow mt-5 text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.05]">
        Feed a child.<br><span class="text-orange-300">Change a life</span> in Kenya.
      </h1>
      <p class="up d3 text-glow mt-6 text-lg text-slate-100 leading-relaxed max-w-xl">
        Got food to share? Tell us what you have, your area and phone number &mdash; we do the rest.
        We also run campaigns for <strong class="text-white">pads, clean water and school meals</strong>.
      </p>
      <div class="up d4 mt-8 flex flex-col sm:flex-row gap-3">
        <a href="<?= url('donate-food.php') ?>" class="btn-press inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold px-7 py-4 rounded-2xl shadow-lg shadow-orange-900/30">
          <i data-lucide="utensils" class="w-5 h-5"></i> Donate Food
        </a>
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 text-white font-semibold px-7 py-4 rounded-2xl shadow-lg shadow-sky-900/30">
          <i data-lucide="heart-handshake" class="w-5 h-5"></i> Give Cash (M-Pesa / PayPal)
        </a>
      </div>
      <div class="up d5 mt-10 grid grid-cols-3 gap-4 max-w-lg">
        <div><p class="text-3xl font-extrabold text-white"><?= number_format($stats['food']) ?>+</p><p class="text-sm text-slate-300">Food donations</p></div>
        <div><p class="text-3xl font-extrabold text-white"><?= number_format($stats['homes']) ?></p><p class="text-sm text-slate-300">Verified homes</p></div>
        <div><p class="text-3xl font-extrabold text-white">KES <?= number_format($stats['cash']) ?></p><p class="text-sm text-slate-300">Raised via M-Pesa</p></div>
      </div>
    </div>
  </div>
  <a href="#how" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/70 animate-bounce hidden sm:block"><i data-lucide="chevron-down" class="w-7 h-7"></i></a>
</section>

<!-- HOW IT WORKS -->
<section id="how" class="py-20 sm:py-28 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="text-orange-600 font-semibold">How it works</span>
      <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Three simple steps to make an impact</h2>
    </div>
    <div class="mt-14 grid gap-6 md:grid-cols-3">
      <?php
      $steps = [
        ['clipboard-list','1. Tell us what you have','Enter the food, your location and phone number. No account needed — it takes under a minute.','bg-orange-100 text-orange-700'],
        ['truck','2. We coordinate pickup','Our team contacts you on phone/WhatsApp to arrange a quick, safe collection of the food.','bg-sky-100 text-sky-700'],
        ['heart','3. Children get fed','We deliver to a verified rescue home near you and share the impact back with you.','bg-pink-100 text-pink-700'],
      ];
      foreach ($steps as $i => $s): ?>
      <div class="reveal card-lift bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl border border-slate-100" style="transition-delay:<?= $i*120 ?>ms">
        <div class="grid place-items-center w-14 h-14 rounded-2xl <?= $s[3] ?> mb-5"><i data-lucide="<?= $s[0] ?>" class="w-7 h-7"></i></div>
        <h3 class="text-xl font-bold text-slate-900"><?= e($s[1]) ?></h3>
        <p class="mt-3 text-slate-600 leading-relaxed"><?= e($s[2]) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CAMPAIGNS -->
<section id="campaigns" class="py-20 sm:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="text-orange-600 font-semibold">Our campaigns</span>
      <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">More than food</h2>
      <p class="mt-3 text-slate-600">Pick a cause close to your heart. Every gift goes straight to children in Kenya.</p>
    </div>
    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ($campaigns as $i => $c): ?>
      <div class="reveal-zoom group card-lift relative overflow-hidden rounded-3xl shadow-sm hover:shadow-2xl min-h-[20rem] flex" style="transition-delay:<?= $i*110 ?>ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('<?= e($c[3]) ?>')"></div>
        <div class="absolute inset-0 bg-gradient-to-t <?= $c[4] ?>"></div>
        <div class="relative p-6 flex flex-col justify-end text-white">
          <span class="grid place-items-center w-12 h-12 rounded-2xl bg-white/15 backdrop-blur mb-4 group-hover:scale-110 transition"><i data-lucide="<?= $c[2] ?>" class="w-6 h-6"></i></span>
          <h3 class="text-xl font-bold"><?= e($c[0]) ?></h3>
          <p class="mt-2 text-sm text-white/90 leading-relaxed"><?= e($c[1]) ?></p>
          <a href="<?= url('donate-cash.php') ?>" class="btn-press mt-4 inline-flex items-center gap-1.5 text-sm font-semibold bg-white text-slate-900 px-4 py-2 rounded-xl w-max hover:bg-white/90">Support <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- WHERE WE WORK -->
<section class="pb-4">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal-zoom rounded-3xl bg-gradient-to-r from-orange-600 to-orange-700 text-white px-6 py-10 text-center">
      <p class="text-sm font-semibold text-orange-200 flex items-center justify-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Where we work</p>
      <div class="mt-5 flex flex-wrap justify-center gap-2.5">
        <?php foreach ($places as $p): ?>
          <span class="bg-white/10 border border-white/15 text-sm px-4 py-2 rounded-full hover:bg-white/20 transition cursor-default"><?= e($p) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- TWO PATHS -->
<section class="py-20 sm:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-2">
    <div class="reveal card-lift group relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-600 to-orange-700 text-white p-10">
      <i data-lucide="utensils-crossed" class="absolute -right-6 -bottom-6 w-44 h-44 text-white/10 group-hover:scale-110 group-hover:rotate-6 transition duration-500"></i>
      <h3 class="text-2xl font-bold">Have food to donate?</h3>
      <p class="mt-3 text-orange-100 max-w-md">Restaurants, supermarkets, events or individuals — your surplus can become someone's meal.</p>
      <a href="<?= url('donate-food.php') ?>" class="btn-press mt-6 inline-flex items-center gap-2 bg-white text-orange-700 font-semibold px-6 py-3 rounded-xl hover:bg-orange-50">Donate food <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="reveal card-lift group relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-600 to-sky-700 text-white p-10" style="transition-delay:120ms">
      <i data-lucide="home" class="absolute -right-6 -bottom-6 w-44 h-44 text-white/5 group-hover:scale-110 group-hover:-rotate-6 transition duration-500"></i>
      <h3 class="text-2xl font-bold">Run a children's rescue home?</h3>
      <p class="mt-3 text-sky-100 max-w-md">Register to receive rescued food. We verify every home to keep donors' trust and children safe.</p>
      <a href="<?= url('register-home.php') ?>" class="btn-press mt-6 inline-flex items-center gap-2 bg-white text-sky-700 font-semibold px-6 py-3 rounded-xl hover:bg-sky-50">Register your home <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
  </div>
</section>

<!-- IMPACT / VERIFIED HOMES -->
<section id="impact" class="py-20 sm:py-28 bg-slate-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="text-orange-600 font-semibold">Verified homes</span>
      <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-slate-900">Where your donations go</h2>
      <p class="mt-3 text-slate-600">Every home below has been verified by our team.</p>
    </div>
    <div class="mt-14 grid gap-6 md:grid-cols-3">
      <?php if (!$homes): ?>
        <p class="text-slate-500 col-span-3 text-center">Verified homes will appear here soon.</p>
      <?php else: foreach ($homes as $hi => $h): ?>
      <div class="reveal card-lift bg-white rounded-3xl p-7 shadow-sm hover:shadow-xl border border-slate-100" style="transition-delay:<?= $hi*120 ?>ms">
        <div class="flex items-center justify-between">
          <span class="grid place-items-center w-12 h-12 rounded-2xl bg-orange-100 text-orange-700"><i data-lucide="home" class="w-6 h-6"></i></span>
          <span class="inline-flex items-center gap-1 text-xs font-semibold text-orange-700 bg-orange-50 px-2.5 py-1 rounded-full"><i data-lucide="badge-check" class="w-3.5 h-3.5"></i> Verified</span>
        </div>
        <h3 class="mt-4 text-lg font-bold text-slate-900"><?= e($h['home_name']) ?></h3>
        <p class="text-sm text-slate-500 flex items-center gap-1 mt-1"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i> <?= e($h['location']) ?>, <?= e($h['county']) ?></p>
        <p class="mt-3 text-slate-600 text-sm leading-relaxed line-clamp-3"><?= e($h['description']) ?></p>
        <p class="mt-4 text-sm font-semibold text-slate-700"><?= (int)$h['children_count'] ?> children supported</p>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-20">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal-zoom rounded-[2rem] bg-gradient-to-br from-orange-600 via-orange-700 to-sky-700 text-white text-center px-6 py-16 shadow-xl">
      <h2 class="text-3xl sm:text-4xl font-extrabold">Every meal counts. So does every shilling.</h2>
      <p class="mt-4 text-orange-100 max-w-xl mx-auto">Support our logistics and reach more children with a cash gift via M-Pesa or PayPal.</p>
      <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2 bg-white text-orange-700 font-semibold px-7 py-4 rounded-2xl hover:bg-orange-50"><i data-lucide="smartphone" class="w-5 h-5"></i> Donate via M-Pesa</a>
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2 bg-white/10 border border-white/30 text-white font-semibold px-7 py-4 rounded-2xl hover:bg-white/20"><i data-lucide="globe" class="w-5 h-5"></i> Donate via PayPal</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
