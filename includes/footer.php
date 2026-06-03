<footer class="bg-slate-900 text-slate-300 mt-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid gap-10 md:grid-cols-4">
    <div class="md:col-span-2">
      <div class="flex items-center gap-2 font-extrabold text-xl text-white mb-3">
        <span class="grid place-items-center w-9 h-9 rounded-xl bg-brand-600"><i data-lucide="sprout" class="w-5 h-5"></i></span>
        Timsy<span class="text-brand-400">FoodRescue</span>
      </div>
      <p class="text-slate-400 max-w-sm leading-relaxed"><?= e(SITE_TAGLINE) ?> We connect surplus food to verified children's rescue homes across Kenya.</p>
      <div class="flex gap-3 mt-5">
        <a href="<?= whatsapp_link(ORG_WHATSAPP, 'Hello Timsy Food Rescue!') ?>" target="_blank" class="grid place-items-center w-10 h-10 rounded-full bg-slate-800 hover:bg-brand-600 transition"><i data-lucide="message-circle" class="w-5 h-5"></i></a>
        <a href="mailto:<?= e(ORG_EMAIL) ?>" class="grid place-items-center w-10 h-10 rounded-full bg-slate-800 hover:bg-brand-600 transition"><i data-lucide="mail" class="w-5 h-5"></i></a>
        <a href="tel:<?= e(ORG_PHONE) ?>" class="grid place-items-center w-10 h-10 rounded-full bg-slate-800 hover:bg-brand-600 transition"><i data-lucide="phone" class="w-5 h-5"></i></a>
      </div>
    </div>
    <div>
      <h4 class="text-white font-semibold mb-4">Get involved</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="<?= url('donate-food.php') ?>" class="hover:text-brand-400">Donate food</a></li>
        <li><a href="<?= url('donate-cash.php') ?>" class="hover:text-brand-400">Donate cash</a></li>
        <li><a href="<?= url('register-home.php') ?>" class="hover:text-brand-400">Register a rescue home</a></li>
      </ul>
    </div>
    <div>
      <h4 class="text-white font-semibold mb-4">Contact</h4>
      <ul class="space-y-2 text-sm text-slate-400">
        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4"></i> <?= e(ORG_PHONE) ?></li>
        <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4"></i> <?= e(ORG_EMAIL) ?></li>
        <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Nairobi, Kenya</li>
      </ul>
    </div>
  </div>
  <div class="border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500">
      <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
      <a href="<?= url('admin/login.php') ?>" class="hover:text-brand-400">Admin login</a>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp widget -->
<div x-data="{ open:false, msg:'' }" class="fixed bottom-5 right-5 z-[70] flex flex-col items-end">
  <!-- Popup card -->
  <div x-show="open" x-cloak x-transition.origin.bottom.right
       class="mb-3 w-[19rem] max-w-[calc(100vw-2.5rem)] bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden">
    <div class="bg-[#075E54] text-white px-4 py-3 flex items-center gap-3">
      <span class="relative grid place-items-center w-10 h-10 rounded-full bg-white/15">
        <i data-lucide="message-circle" class="w-5 h-5"></i>
        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 border-2 border-[#075E54] rounded-full"></span>
      </span>
      <div class="leading-tight">
        <p class="font-semibold text-sm"><?= e(SITE_NAME) ?></p>
        <p class="text-xs text-white/70">Typically replies within minutes</p>
      </div>
      <button @click="open=false" class="ml-auto text-white/80 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div class="px-4 py-4 bg-[#ECE5DD]">
      <div class="bg-white rounded-xl rounded-tl-none px-3 py-2 shadow-sm text-sm text-slate-700 max-w-[85%]">
        Hi there! 👋 How can we help you donate food or support a child today?
      </div>
    </div>
    <div class="p-3 bg-white border-t border-slate-100">
      <input x-model="msg" type="text" placeholder="Type a message..."
             @keydown.enter="window.open('https://wa.me/<?= e(ORG_WHATSAPP) ?>' + (msg ? ('?text=' + encodeURIComponent(msg)) : ''), '_blank')"
             class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#25D366] focus:border-[#25D366] outline-none">
      <a :href="'https://wa.me/<?= e(ORG_WHATSAPP) ?>' + (msg ? ('?text=' + encodeURIComponent(msg)) : '')" target="_blank"
         class="mt-2 w-full inline-flex items-center justify-center gap-2 bg-[#25D366] hover:brightness-95 text-white font-semibold py-3 rounded-xl transition">
        <i data-lucide="send" class="w-4 h-4"></i> Start chat on WhatsApp
      </a>
    </div>
  </div>

  <!-- Floating button -->
  <button @click="open=!open" aria-label="Chat on WhatsApp"
          class="relative grid place-items-center w-14 h-14 rounded-full bg-[#25D366] text-white shadow-lg shadow-green-900/30 hover:scale-105 active:scale-95 transition">
    <span x-show="!open" class="absolute inline-flex h-full w-full rounded-full bg-[#25D366] opacity-60 animate-ping"></span>
    <i x-show="!open" data-lucide="message-circle" class="relative w-7 h-7"></i>
    <i x-show="open" x-cloak data-lucide="x" class="relative w-7 h-7"></i>
  </button>
</div>

<script>lucide.createIcons();</script>
<script>
  (function(){
    var els = document.querySelectorAll('.reveal, .reveal-zoom');
    if (!('IntersectionObserver' in window) || !els.length) {
      els.forEach(function(el){ el.classList.add('in'); });
      return;
    }
    var io = new IntersectionObserver(function(entries){
      entries.forEach(function(en){
        if (en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    els.forEach(function(el){ io.observe(el); });
  })();
</script>
</body>
</html>
