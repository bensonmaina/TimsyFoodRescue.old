<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'donate-food';
$pageTitle = 'Donate Food';
$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        set_flash('error', 'Session expired. Please try again.');
    } else {
        $old = $_POST;
        $donor    = trim($_POST['donor_name'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $itemType = trim($_POST['item_type'] ?? '');
        $quantity = trim($_POST['quantity'] ?? '');
        $county   = trim($_POST['county'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $desc     = trim($_POST['description'] ?? '');

        if ($donor === '') $errors['donor_name'] = 'Your name is required.';
        if ($phone === '' || !preg_match('/^(\+?254|0)?7\d{8}$/', preg_replace('/\s+/', '', $phone)))
            $errors['phone'] = 'Enter a valid Kenyan phone number (e.g. 0712345678).';
        if ($category === '') $errors['category'] = 'Please select a category.';
        if ($itemType === '') $errors['item_type'] = 'Please describe what you want to donate.';
        if ($quantity === '') $errors['quantity'] = 'Approximate quantity is required.';
        if ($county === '')   $errors['county'] = 'Select your county.';
        if ($location === '') $errors['location'] = 'A pickup location is required.';

        if (!$errors) {
            $itemDescription = $category . ': ' . $itemType;
            db()->prepare("INSERT INTO food_donations (donor_name,phone,food_type,quantity,description,county,location) VALUES (?,?,?,?,?,?,?)")
                ->execute([$donor, normalize_phone_ke($phone), $itemDescription, $quantity, $desc, $county, $location]);
            set_flash('success', 'Thank you! Your donation has been received. Our team will contact you shortly.');
            header('Location: ' . url('donate-food.php?success=1'));
            exit;
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="relative pt-28 pb-16 sm:pt-32 sm:pb-20 overflow-hidden">
  <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=2000&q=80'"
       alt="Cereals and food supplies for donation" class="absolute inset-0 w-full h-full object-cover object-center">
  <div class="absolute inset-0 bg-gradient-to-r from-slate-900/85 via-slate-900/70 to-slate-900/50"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-slate-900/30"></div>
  <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 w-full">
    <div class="max-w-3xl">
      <span class="up d1 inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white/90 text-xs font-semibold px-4 py-2 rounded-full border border-white/20">
        <i data-lucide="gift" class="w-4 h-4"></i> Make a donation
      </span>
      <h1 class="up d2 mt-6 text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-[1.1] tracking-tight">
        Donate <span class="text-brand-400">anything</span> that helps
      </h1>
      <p class="up d3 mt-6 text-lg sm:text-xl text-white/80 leading-relaxed max-w-xl">
        Food, clothes, school supplies, sanitary towels, books, toys - anything that can help children in Kenya's rescue homes.
      </p>
      <div class="up d4 mt-8 flex items-center gap-8 text-white/60 text-sm">
        <div class="flex items-center gap-2">
          <i data-lucide="clock" class="w-5 h-5 text-brand-400"></i>
          <span>Quick process</span>
        </div>
        <div class="flex items-center gap-2">
          <i data-lucide="truck" class="w-5 h-5 text-brand-400"></i>
          <span>Free pickup</span>
        </div>
        <div class="flex items-center gap-2">
          <i data-lucide="heart" class="w-5 h-5 text-brand-400"></i>
          <span>Help children</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-8 sm:py-12 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-72 h-72 bg-coral-100/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-rose-100/30 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
  </div>
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #0f172a 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 relative">
    <?php if (isset($_GET['success'])): ?>
      <div class="reveal-zoom glass-card rounded-3xl shadow-lg border border-orange-200 p-6 sm:p-10 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-coral-50 to-rose-50 opacity-50"></div>
        <div class="relative">
          <div class="grid place-items-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-coral-400 to-coral-600 text-white mx-auto shadow-lg shadow-coral-500/30 animate-bounce-slow">
            <i data-lucide="check" class="w-8 h-8 sm:w-10 sm:h-10"></i>
          </div>
          <h2 class="mt-4 sm:mt-6 text-xl sm:text-2xl font-bold text-slate-900">Donation received!</h2>
          <p class="mt-2 sm:mt-3 text-sm sm:text-base text-slate-600">Asante sana. Our coordination team will reach out by phone or WhatsApp to arrange pickup.</p>
          <div class="mt-4 sm:mt-6 flex items-center justify-center gap-3 sm:gap-4 text-xs sm:text-sm text-slate-500">
            <span class="flex items-center gap-1"><i data-lucide="phone" class="w-4 h-4"></i> We'll call you</span>
            <span class="flex items-center gap-1"><i data-lucide="message-circle" class="w-4 h-4"></i> Or WhatsApp</span>
          </div>
          <a href="<?= url('donate-food.php') ?>" class="mt-4 sm:mt-6 inline-flex items-center gap-2 bg-gradient-to-r from-coral-600 to-coral-700 hover:from-coral-700 hover:to-coral-800 text-white font-semibold px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-lg shadow-coral-500/30 hover:shadow-xl hover:shadow-coral-500/40 transition-all duration-300 hover:scale-105">Donate more</a>
        </div>
      </div>
    <?php else: ?>
      <form method="post" class="reveal-zoom glass-card rounded-3xl shadow-lg border border-white/60 p-5 sm:p-6 lg:p-9 space-y-4 sm:space-y-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-coral-500/5 to-rose-500/5 rounded-full blur-2xl"></div>
        <div class="relative">
          <div class="flex items-center gap-3 mb-4 sm:mb-6">
            <div class="grid place-items-center w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-coral-500 to-rose-500 text-white shadow-lg">
              <i data-lucide="heart-handshake" class="w-5 h-5 sm:w-6 sm:h-6"></i>
            </div>
            <div>
              <h3 class="text-lg sm:text-xl font-bold text-slate-900">Donation details</h3>
              <p class="text-xs sm:text-sm text-slate-500">Fill in the information below</p>
            </div>
          </div>
          <?= csrf_field() ?>
          <div class="grid sm:grid-cols-2 gap-4 sm:gap-5">
            <div>
              <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Your name <span class="text-rose-500">*</span></label>
              <input name="donor_name" value="<?= e($old['donor_name'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. Mary Wanjiku">
              <?php if(isset($errors['donor_name'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['donor_name'] ?></p><?php endif; ?>
            </div>
            <div>
              <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Phone number <span class="text-rose-500">*</span></label>
              <input name="phone" value="<?= e($old['phone'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="0712 345 678">
              <?php if(isset($errors['phone'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['phone'] ?></p><?php endif; ?>
            </div>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">What do you want to donate? <span class="text-rose-500">*</span></label>
            <select name="category" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 bg-white focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20">
              <option value="">Select category</option>
              <option value="food" <?= (($old['category'] ?? '')==='food')?'selected':'' ?>>Food</option>
              <option value="clothes" <?= (($old['category'] ?? '')==='clothes')?'selected':'' ?>>Clothes</option>
              <option value="school_supplies" <?= (($old['category'] ?? '')==='school_supplies')?'selected':'' ?>>School Supplies (books, pens, etc.)</option>
              <option value="sanitary_towels" <?= (($old['category'] ?? '')==='sanitary_towels')?'selected':'' ?>>Sanitary Towels</option>
              <option value="toiletries" <?= (($old['category'] ?? '')==='toiletries')?'selected':'' ?>>Toiletries</option>
              <option value="toys" <?= (($old['category'] ?? '')==='toys')?'selected':'' ?>>Toys</option>
              <option value="other" <?= (($old['category'] ?? '')==='other')?'selected':'' ?>>Other</option>
            </select>
            <?php if(isset($errors['category'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['category'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Item description <span class="text-rose-500">*</span></label>
            <input name="item_type" value="<?= e($old['item_type'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. Cooked rice, school uniforms, sanitary pads, books">
            <?php if(isset($errors['item_type'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['item_type'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Approx. quantity <span class="text-rose-500">*</span></label>
            <input name="quantity" value="<?= e($old['quantity'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. 30 servings, 10 shirts, 50 books, 20 packs">
            <?php if(isset($errors['quantity'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['quantity'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">County <span class="text-rose-500">*</span></label>
            <select name="county" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 bg-white focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20">
              <option value="">Select county</option>
              <?php foreach (ke_counties() as $c): ?>
                <option <?= (($old['county'] ?? '')===$c)?'selected':'' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if(isset($errors['county'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['county'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Pickup location / address <span class="text-rose-500">*</span></label>
            <input name="location" value="<?= e($old['location'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. Westlands, near Sarit Centre">
            <?php if(isset($errors['location'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['location'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Anything else? (optional)</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="Packaging, special handling, etc."><?= e($old['description'] ?? '') ?></textarea>
          </div>
          <button class="btn-press w-full bg-gradient-to-r from-coral-600 to-coral-700 hover:from-coral-700 hover:to-coral-800 text-white font-semibold py-3 sm:py-4 rounded-2xl shadow-lg shadow-coral-500/30 hover:shadow-xl hover:shadow-coral-500/40 transition-all duration-300 hover:scale-[1.02] flex items-center justify-center gap-2">
            <i data-lucide="send" class="w-5 h-5"></i> Submit donation
          </button>
          <p class="text-center text-xs sm:text-sm text-slate-500">Prefer to chat? <a href="<?= whatsapp_link(ORG_WHATSAPP,'Hi, I would like to donate.') ?>" target="_blank" class="text-coral-600 font-semibold hover:text-coral-700 transition-colors">Message us on WhatsApp</a></p>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
