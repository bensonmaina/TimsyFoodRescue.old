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
<script>lucide.createIcons();</script>
</body>
</html>
