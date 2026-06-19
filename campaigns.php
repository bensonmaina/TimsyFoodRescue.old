<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'campaigns';
$pageTitle = 'Our Campaigns';

// Campaigns data
$campaigns = [
    ['Rescue Food','We collect surplus food, cereals and grains to deliver hot meals to children\'s homes. Every meal matters.','utensils','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=900&q=70','from-coral-600/90 to-coral-800/95'],
    ['Pads for Girls','Sanitary towels (Kotex, Always, Softcare) so no girl misses school during her period. Dignity for every girl.','heart','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=70','from-rose-600/90 to-rose-800/95'],
    ['School Materials','Books, pencils, crayons, and backpacks so every child has the tools to learn and grow. Education is hope.','book-open','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=900&q=70','from-gold-600/90 to-amber-800/95'],
    ['Clean Water','Safe drinking water delivered by tanker for homes and schools in dry areas. Water is life.','droplets','https://images.unsplash.com/photo-1590846406792-0adc7f938f1d?auto=format&fit=crop&w=900&q=70','from-water-600/90 to-water-800/95'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="relative pt-28 pb-16 sm:pt-32 sm:pb-20 overflow-hidden">
  <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=2000&q=80'"
       alt="African children smiling" class="absolute inset-0 w-full h-full object-cover object-center">
  <div class="absolute inset-0 bg-gradient-to-r from-slate-900/85 via-slate-900/70 to-slate-900/50"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-slate-900/30"></div>
  <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 w-full">
    <div class="max-w-3xl">
      <span class="up d1 inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white/90 text-xs font-semibold px-4 py-2 rounded-full border border-white/20">
        <i data-lucide="heart" class="w-4 h-4"></i> Our campaigns
      </span>
      <h1 class="up d2 mt-6 text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-[1.1] tracking-tight">
        Support a <span class="text-brand-400">cause</span>
      </h1>
      <p class="up d3 mt-6 text-lg sm:text-xl text-white/80 leading-relaxed max-w-xl">
        Pick a cause close to your heart. Every gift goes straight to helping children across Kenya.
      </p>
    </div>
  </div>
</section>

<section class="py-6 sm:py-8 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-72 h-72 bg-coral-100/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-brand-100/30 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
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

<!-- CTA -->
<section class="py-6 sm:py-8 relative overflow-hidden">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="reveal-zoom rounded-[2.5rem] bg-gradient-to-br from-coral-600 via-coral-700 to-brand-700 animate-gradient-xy text-white text-center px-8 py-16 shadow-2xl shadow-coral-500/30">
      <h2 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Every donation <span class="text-coral-200">makes a difference</span></h2>
      <p class="mt-5 text-lg text-coral-100 max-w-xl mx-auto leading-relaxed">Support our campaigns and help us reach more children across Kenya.</p>
      <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
        <a href="<?= url('donate-cash.php') ?>" class="btn-press inline-flex items-center justify-center gap-2.5 bg-white text-coral-700 font-semibold px-8 py-4.5 rounded-2xl hover:bg-coral-50 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105"><i data-lucide="heart" class="w-5 h-5"></i> Donate Now</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
