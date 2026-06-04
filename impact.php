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
  <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=2000&q=80'"
       alt="Impact" class="absolute inset-0 w-full h-full object-cover object-center">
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

<!-- STATS -->
<section class="py-24 sm:py-32 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-72 h-72 bg-brand-100/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-coral-100/30 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="reveal text-center max-w-2xl mx-auto">
      <span class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-100 to-coral-100 text-brand-700 text-xs font-semibold px-4 py-2 rounded-full shadow-sm">
        <i data-lucide="bar-chart-2" class="w-4 h-4"></i> Our Impact
      </span>
      <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">Making a <span class="gradient-text-blue">real difference</span></h2>
    </div>
    <div class="mt-16 grid gap-8 md:grid-cols-3">
      <div class="reveal card-lift glass-card rounded-3xl p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group" style="transition-delay:120ms">
        <div class="grid place-items-center w-16 h-16 rounded-2xl bg-gradient-to-br from-coral-400 to-coral-600 text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300"><i data-lucide="utensils" class="w-8 h-8"></i></div>
        <p class="text-4xl font-extrabold gradient-text"><?= number_format($stats['food']) ?>+</p>
        <p class="mt-2 text-slate-600 font-medium">Food donations collected</p>
      </div>
      <div class="reveal card-lift glass-card rounded-3xl p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group" style="transition-delay:240ms">
        <div class="grid place-items-center w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300"><i data-lucide="home" class="w-8 h-8"></i></div>
        <p class="text-4xl font-extrabold gradient-text-blue"><?= number_format($stats['homes']) ?></p>
        <p class="mt-2 text-slate-600 font-medium">Verified rescue homes</p>
      </div>
      <div class="reveal card-lift glass-card rounded-3xl p-8 shadow-lg hover:shadow-2xl border border-white/60 transition-all duration-300 group" style="transition-delay:360ms">
        <div class="grid place-items-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300"><i data-lucide="banknote" class="w-8 h-8"></i></div>
        <p class="text-4xl font-extrabold text-coral-600">KES <?= number_format($stats['cash']) ?></p>
        <p class="mt-2 text-slate-600 font-medium">Raised via M-Pesa</p>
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
