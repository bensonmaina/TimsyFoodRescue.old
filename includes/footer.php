<footer class="bg-gradient-to-br from-brand-950 via-brand-900 to-slate-900 text-slate-300 mt-24 relative overflow-hidden">
  <!-- Background decoration -->
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-500/8 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-coral-500/6 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-water-500/5 rounded-full blur-3xl"></div>
  </div>
  <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid gap-12 md:grid-cols-4 relative">
    <div class="md:col-span-2">
      <div class="flex items-center gap-2.5 font-extrabold text-xl text-white mb-4">
        <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-coral-500 to-rose-500 shadow-lg shadow-coral-500/30"><i data-lucide="heart" class="w-5 h-5 fill-white"></i></span>
        Timsy<span class="gradient-text">Touch</span>
      </div>
      <p class="text-slate-400 max-w-sm leading-relaxed"><?= e(SITE_TAGLINE) ?> We connect surplus food to verified children's rescue homes across Kenya.</p>
      <div class="flex gap-3 mt-6">
        <a href="<?= whatsapp_link(ORG_WHATSAPP, 'Hello Timsy Touch!') ?>" target="_blank" class="grid place-items-center w-11 h-11 rounded-full bg-slate-800/80 hover:bg-brand-600 hover:shadow-lg hover:shadow-brand-500/30 transition-all duration-300 hover:scale-110"><i data-lucide="message-circle" class="w-5 h-5"></i></a>
        <a href="mailto:<?= e(ORG_EMAIL) ?>" class="grid place-items-center w-11 h-11 rounded-full bg-slate-800/80 hover:bg-rose-600 hover:shadow-lg hover:shadow-rose-500/30 transition-all duration-300 hover:scale-110"><i data-lucide="mail" class="w-5 h-5"></i></a>
        <a href="tel:<?= e(ORG_PHONE) ?>" class="grid place-items-center w-11 h-11 rounded-full bg-slate-800/80 hover:bg-water-600 hover:shadow-lg hover:shadow-water-500/30 transition-all duration-300 hover:scale-110"><i data-lucide="phone" class="w-5 h-5"></i></a>
      </div>
      <div class="mt-6 flex items-center gap-4 text-sm text-slate-500">
        <span class="flex items-center gap-1"><i data-lucide="heart" class="w-3 h-3 fill-rose-500 text-rose-500"></i> Made with love</span>
        <span class="flex items-center gap-1"><i data-lucide="users" class="w-3 h-3"></i> For Kenya's children</span>
      </div>
    </div>
    <div>
      <h4 class="text-white font-semibold mb-5 flex items-center gap-2"><i data-lucide="heart-handshake" class="w-4 h-4 text-coral-400"></i> Get involved</h4>
      <ul class="space-y-3 text-sm">
        <li><a href="<?= url('donate-food.php') ?>" class="hover:text-coral-400 transition-colors duration-300 flex items-center gap-2 group"><i data-lucide="utensils" class="w-4 h-4 group-hover:scale-110 transition-transform"></i> Donate food</a></li>
        <li><a href="<?= url('donate-cash.php') ?>" class="hover:text-gold-400 transition-colors duration-300 flex items-center gap-2 group"><i data-lucide="heart-handshake" class="w-4 h-4 group-hover:scale-110 transition-transform"></i> Donate cash</a></li>
        <li><a href="<?= url('register-home.php') ?>" class="hover:text-water-400 transition-colors duration-300 flex items-center gap-2 group"><i data-lucide="home" class="w-4 h-4 group-hover:scale-110 transition-transform"></i> Register a rescue home</a></li>
      </ul>
    </div>
    <div>
      <h4 class="text-white font-semibold mb-5 flex items-center gap-2"><i data-lucide="contact" class="w-4 h-4 text-water-400"></i> Contact</h4>
      <ul class="space-y-3 text-sm text-slate-400">
        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-coral-400"></i> <?= e(ORG_PHONE) ?></li>
        <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-rose-400"></i> <?= e(ORG_EMAIL) ?></li>
        <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-brand-400"></i> Nairobi, Kenya</li>
      </ul>
    </div>
  </div>
  <div class="border-t border-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500">
      <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
      <a href="<?= url('admin/login.php') ?>" class="hover:text-brand-400 transition-colors duration-300 flex items-center gap-1 group"><i data-lucide="lock" class="w-4 h-4 group-hover:scale-110 transition-transform"></i> Admin login</a>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp widget -->
<div x-data="{ open:false, msg:'' }" class="fixed bottom-5 right-5 z-[70] flex flex-col items-end">
  <!-- Popup card -->
  <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-4 scale-95"
       class="mb-3 w-[19rem] max-w-[calc(100vw-2.5rem)] bg-white rounded-2xl shadow-2xl shadow-green-500/20 border border-slate-100 overflow-hidden">
    <div class="bg-gradient-to-r from-[#075E54] to-[#128C7E] text-white px-4 py-3 flex items-center gap-3">
      <span class="relative grid place-items-center w-10 h-10 rounded-full bg-white/15">
        <i data-lucide="message-circle" class="w-5 h-5"></i>
        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 border-2 border-[#075E54] rounded-full"></span>
      </span>
      <div class="leading-tight">
        <p class="font-semibold text-sm"><?= e(SITE_NAME) ?></p>
        <p class="text-xs text-white/70">Typically replies within minutes</p>
      </div>
      <button @click="open=false" class="ml-auto text-white/80 hover:text-white transition-colors"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div class="px-4 py-4 bg-[#ECE5DD]">
      <div class="bg-white rounded-xl rounded-tl-none px-3 py-2 shadow-sm text-sm text-slate-700 max-w-[85%]">
        Hi there! 👋 How can we help you donate food or support a child today?
      </div>
    </div>
    <div class="p-3 bg-white border-t border-slate-100">
      <input x-model="msg" type="text" placeholder="Type a message..."
             @keydown.enter="window.open('https://wa.me/<?= e(ORG_WHATSAPP) ?>' + (msg ? ('?text=' + encodeURIComponent(msg)) : ''), '_blank')"
             class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#25D366] focus:border-[#25D366] outline-none transition-all duration-300 focus:shadow-lg focus:shadow-green-500/20">
      <a :href="'https://wa.me/<?= e(ORG_WHATSAPP) ?>' + (msg ? ('?text=' + encodeURIComponent(msg)) : '')" target="_blank"
         class="mt-2 w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#25D366] to-[#128C7E] hover:brightness-95 text-white font-semibold py-3 rounded-xl shadow-lg shadow-green-500/30 hover:shadow-xl hover:shadow-green-500/40 transition-all duration-300 hover:scale-[1.02]">
        <i data-lucide="send" class="w-4 h-4"></i> Start chat on WhatsApp
      </a>
    </div>
  </div>

  <!-- Floating button -->
  <button @click="open=!open" aria-label="Chat on WhatsApp"
          class="relative grid place-items-center w-14 h-14 rounded-full bg-gradient-to-r from-[#25D366] to-[#128C7E] text-white shadow-lg shadow-green-500/30 hover:shadow-xl hover:shadow-green-500/40 hover:scale-110 active:scale-95 transition-all duration-300">
    <span x-show="!open" class="absolute inline-flex h-full w-full rounded-full bg-[#25D366] opacity-60 animate-ping"></span>
    <i x-show="!open" data-lucide="message-circle" class="relative w-7 h-7"></i>
    <i x-show="open" x-cloak data-lucide="x" class="relative w-7 h-7"></i>
  </button>
</div>

<script>lucide.createIcons();</script>
<script>
  (function(){
    var els = document.querySelectorAll('.reveal, .reveal-zoom, .reveal-left, .reveal-right');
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
