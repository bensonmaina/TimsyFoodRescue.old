<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'impact';
$pageTitle = 'Our Impact';

// Live stats from DB
try {
    $stats = [
        'food'  => (int) db()->query("SELECT COUNT(*) FROM food_donations")->fetchColumn(),
        'homes' => (int) db()->query("SELECT COUNT(*) FROM rescue_homes WHERE status='verified'")->fetchColumn(),
        'cash'  => (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM cash_donations WHERE status='completed' AND method='mpesa'")->fetchColumn(),
    ];
    $homes = db()->query("SELECT home_name, county, location, children_count, description FROM rescue_homes WHERE status='verified' ORDER BY created_at DESC")->fetchAll();
} catch (Throwable $e) {
    $stats = ['food'=>0,'homes'=>0,'cash'=>0]; $homes = [];
}

require __DIR__ . '/includes/header.php';
?>
<section class="relative pt-28 pb-16 sm:pt-32 sm:pb-20 overflow-hidden">
  <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=2000&q=80'"
       alt="African children" class="absolute inset-0 w-full h-full object-cover object-center">
  <div class="absolute inset-0 bg-gradient-to-r from-slate-900/85 via-slate-900/70 to-slate-900/50"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-slate-900/30"></div>
  <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 w-full">
    <div class="max-w-3xl">
      <span class="up d1 inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white/90 text-xs font-semibold px-4 py-2 rounded-full border border-white/20">
        <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Our impact
      </span>
      <h1 class="up d2 mt-6 text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-[1.1] tracking-tight">
        See the <span class="text-brand-400">difference</span>
      </h1>
      <p class="up d3 mt-6 text-lg sm:text-xl text-white/80 leading-relaxed max-w-xl">
        See how your donations are making a real difference in children's lives across Kenya.
      </p>
    </div>
  </div>
</section>

<!-- IMPACT GALLERY -->
<section class="py-24 sm:py-32 bg-gradient-to-b from-white via-slate-50 to-white relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 left-20 w-80 h-80 bg-water-100/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 right-20 w-72 h-72 bg-rose-100/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-water-100 to-rose-100 text-water-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="image" class="w-4 h-4"></i> Impact in action
      </span>
      <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">See our <span class="gradient-text-water">work on the ground</span></h2>
      <p class="mt-4 text-lg text-slate-600">Real photos of our donations making a difference in children's lives across Kenya.</p>
    </div>
    <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
      <!-- Borehole -->
      <div class="reveal-zoom group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[28rem]" style="transition-delay:120ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('https://images.unsplash.com/photo-1590846406792-0adc7f938f1d?auto=format&fit=crop&w=900&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-water-400 to-water-600 mb-4 sm:mb-6 group-hover:scale-110 transition shadow-xl"><i data-lucide="droplets" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold">Clean Water Projects</h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed">Boreholes being drilled to provide safe drinking water for schools and children's homes in dry areas.</p>
          <div class="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i> Multiple counties</span>
          </div>
        </div>
      </div>
      <!-- Sanitary Towels -->
      <div class="reveal-zoom group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[28rem]" style="transition-delay:240ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=900&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-rose-900/90 via-rose-900/40 to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-rose-400 to-rose-600 mb-4 sm:mb-6 group-hover:scale-110 transition shadow-xl"><i data-lucide="heart" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold">Pads for Girls</h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed">Distributing sanitary towels (Softcare, Always) to ensure no girl misses school during her period. Dignity for every girl.</p>
          <div class="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="users" class="w-3 h-3"></i> 500+ girls supported</span>
          </div>
        </div>
      </div>
      <!-- Food Distribution -->
      <div class="reveal-zoom group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[28rem]" style="transition-delay:360ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=900&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-coral-900/90 via-coral-900/40 to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-coral-400 to-coral-600 mb-4 sm:mb-6 group-hover:scale-110 transition shadow-xl"><i data-lucide="utensils" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold">Food Rescue & Delivery</h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed">Collecting surplus food from restaurants and events, delivering hot meals to children's homes daily.</p>
          <div class="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="truck" class="w-3 h-3"></i> Daily pickups</span>
          </div>
        </div>
      </div>
      <!-- School Supplies -->
      <div class="reveal-zoom group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[28rem]" style="transition-delay:480ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=900&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/40 to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 mb-4 sm:mb-6 group-hover:scale-110 transition shadow-xl"><i data-lucide="book-open" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold">School Supplies</h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed">Providing books, pens, uniforms, and learning materials to help children stay in school and learn.</p>
          <div class="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="graduation-cap" class="w-3 h-3"></i> Education support</span>
          </div>
        </div>
      </div>
      <!-- Clothes -->
      <div class="reveal-zoom group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[28rem]" style="transition-delay:600ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=900&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/40 to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-slate-400 to-slate-600 mb-4 sm:mb-6 group-hover:scale-110 transition shadow-xl"><i data-lucide="shirt" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold">Clothing Distribution</h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed">Collecting and distributing clothes, shoes, and blankets to keep children warm and dignified.</p>
          <div class="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="heart-handshake" class="w-3 h-3"></i> Community support</span>
          </div>
        </div>
      </div>
      <!-- Cash Support -->
      <div class="reveal-zoom group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl min-h-[28rem]" style="transition-delay:720ms">
        <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition duration-700 ease-out" style="background-image:url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-gold-900/90 via-gold-900/40 to-transparent"></div>
        <div class="relative p-6 sm:p-8 flex flex-col justify-end text-white h-full">
          <span class="grid place-items-center w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 mb-4 sm:mb-6 group-hover:scale-110 transition shadow-xl"><i data-lucide="banknote" class="w-7 h-7 sm:w-8 sm:h-8"></i></span>
          <h3 class="text-xl sm:text-2xl font-bold">Cash Donations</h3>
          <p class="mt-2 sm:mt-3 text-sm text-white/90 leading-relaxed">M-Pesa and PayPal contributions funding logistics, fuel, and emergency needs for children's homes.</p>
          <div class="mt-3 sm:mt-4 flex items-center gap-2 text-xs text-white/70">
            <span class="flex items-center gap-1"><i data-lucide="smartphone" class="w-3 h-3"></i> M-Pesa enabled</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VERIFIED HOMES -->
<section class="py-24 sm:py-32 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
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
    <div class="reveal-zoom rounded-[2.5rem] bg-gradient-to-br from-brand-600 via-brand-700 to-coral-700 animate-gradient-xy text-white text-center px-8 py-20 shadow-2xl shadow-brand-500/30">
      <h2 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Be part of the <span class="text-brand-200">impact</span></h2>
      <p class="mt-5 text-lg text-brand-100 max-w-xl mx-auto leading-relaxed">Your donation helps us reach more children and rescue homes across Kenya.</p>
      <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-white text-brand-700 font-semibold px-8 py-4.5 rounded-2xl hover:bg-brand-50 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105"><i data-lucide="heart" class="w-5 h-5"></i> Donate Now</a>
        <a href="<?= url('donate-food.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 glass text-white font-semibold px-8 py-4.5 rounded-2xl hover:bg-white/20 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105"><i data-lucide="utensils" class="w-5 h-5"></i> Donate Food</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
