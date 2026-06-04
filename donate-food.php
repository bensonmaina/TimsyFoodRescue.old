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
        $foodType = trim($_POST['food_type'] ?? '');
        $quantity = trim($_POST['quantity'] ?? '');
        $county   = trim($_POST['county'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $desc     = trim($_POST['description'] ?? '');

        if ($donor === '') $errors['donor_name'] = 'Your name is required.';
        if ($phone === '' || !preg_match('/^(\+?254|0)?7\d{8}$/', preg_replace('/\s+/', '', $phone)))
            $errors['phone'] = 'Enter a valid Kenyan phone number (e.g. 0712345678).';
        if ($foodType === '') $errors['food_type'] = 'Tell us what food you want to donate.';
        if ($quantity === '') $errors['quantity'] = 'Approximate quantity is required.';
        if ($county === '')   $errors['county'] = 'Select your county.';
        if ($location === '') $errors['location'] = 'A pickup location is required.';

        if (!$errors) {
            db()->prepare("INSERT INTO food_donations (donor_name,phone,food_type,quantity,description,county,location) VALUES (?,?,?,?,?,?,?)")
                ->execute([$donor, normalize_phone_ke($phone), $foodType, $quantity, $desc, $county, $location]);
            set_flash('success', 'Thank you! Your food donation has been received. Our team will contact you shortly.');
            header('Location: ' . url('donate-food.php?success=1'));
            exit;
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="pt-24 pb-8 sm:pt-28 sm:pb-10 bg-gradient-to-br from-coral-600 via-coral-700 to-rose-600 animate-gradient-x text-white relative overflow-hidden">
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-white/5 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 bg-white/5 rounded-full blur-2xl"></div>
  </div>
  <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center relative">
    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-3 sm:mb-4">
      <i data-lucide="utensils" class="w-4 h-4"></i> Food donation
    </div>
    <h1 class="up d1 text-2xl sm:text-3xl lg:text-4xl font-extrabold">Donate <span class="text-coral-200">surplus food</span></h1>
    <p class="up d2 mt-2 sm:mt-3 text-sm sm:text-base text-coral-100">Just tell us what you have, where you are, and your phone number. We handle the rest.</p>
    <div class="up d3 mt-4 sm:mt-6 flex items-center justify-center gap-3 sm:gap-6 text-xs sm:text-sm text-white/80 flex-wrap">
      <span class="flex items-center gap-1"><i data-lucide="clock" class="w-4 h-4"></i> Quick process</span>
      <span class="flex items-center gap-1"><i data-lucide="truck" class="w-4 h-4"></i> Free pickup</span>
      <span class="flex items-center gap-1"><i data-lucide="heart" class="w-4 h-4"></i> Help children</span>
    </div>
  </div>
</section>

<section class="py-12 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-72 h-72 bg-coral-100/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-rose-100/30 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
  </div>
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #0f172a 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 relative">
    <?php if (isset($_GET['success'])): ?>
      <div class="reveal-zoom glass-card rounded-3xl shadow-lg border border-orange-200 p-10 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-coral-50 to-rose-50 opacity-50"></div>
        <div class="relative">
          <div class="grid place-items-center w-20 h-20 rounded-full bg-gradient-to-br from-coral-400 to-coral-600 text-white mx-auto shadow-lg shadow-coral-500/30 animate-bounce-slow">
            <i data-lucide="check" class="w-10 h-10"></i>
          </div>
          <h2 class="mt-6 text-2xl font-bold text-slate-900">Donation received!</h2>
          <p class="mt-3 text-slate-600">Asante sana. Our coordination team will reach out by phone or WhatsApp to arrange pickup.</p>
          <div class="mt-6 flex items-center justify-center gap-4 text-sm text-slate-500">
            <span class="flex items-center gap-1"><i data-lucide="phone" class="w-4 h-4"></i> We'll call you</span>
            <span class="flex items-center gap-1"><i data-lucide="message-circle" class="w-4 h-4"></i> Or WhatsApp</span>
          </div>
          <a href="<?= url('donate-food.php') ?>" class="mt-6 inline-flex items-center gap-2 bg-gradient-to-r from-coral-600 to-coral-700 hover:from-coral-700 hover:to-coral-800 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-coral-500/30 hover:shadow-xl hover:shadow-coral-500/40 transition-all duration-300 hover:scale-105">Donate more food</a>
        </div>
      </div>
    <?php else: ?>
      <form method="post" class="reveal-zoom glass-card rounded-3xl shadow-lg border border-white/60 p-6 sm:p-9 space-y-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-coral-500/5 to-rose-500/5 rounded-full blur-2xl"></div>
        <div class="relative">
          <div class="flex items-center gap-3 mb-6">
            <div class="grid place-items-center w-12 h-12 rounded-xl bg-gradient-to-br from-coral-500 to-rose-500 text-white shadow-lg">
              <i data-lucide="utensils" class="w-6 h-6"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold text-slate-900">Food donation details</h3>
              <p class="text-sm text-slate-500">Fill in the information below</p>
            </div>
          </div>
          <?= csrf_field() ?>
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Your name <span class="text-rose-500">*</span></label>
              <input name="donor_name" value="<?= e($old['donor_name'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. Mary Wanjiku">
              <?php if(isset($errors['donor_name'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['donor_name'] ?></p><?php endif; ?>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone number <span class="text-rose-500">*</span></label>
              <input name="phone" value="<?= e($old['phone'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="0712 345 678">
              <?php if(isset($errors['phone'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['phone'] ?></p><?php endif; ?>
            </div>
          </div>
          <div class="grid sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">What do you want to donate? <span class="text-rose-500">*</span></label>
              <input name="food_type" value="<?= e($old['food_type'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. Cooked rice, bread, vegetables">
              <?php if(isset($errors['food_type'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['food_type'] ?></p><?php endif; ?>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Approx. quantity <span class="text-rose-500">*</span></label>
              <input name="quantity" value="<?= e($old['quantity'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. 30 servings / 10 kg">
              <?php if(isset($errors['quantity'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['quantity'] ?></p><?php endif; ?>
            </div>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">County <span class="text-rose-500">*</span></label>
            <select name="county" class="w-full rounded-xl border-slate-300 border px-4 py-3 bg-white focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20">
              <option value="">Select county</option>
              <?php foreach (ke_counties() as $c): ?>
                <option <?= (($old['county'] ?? '')===$c)?'selected':'' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if(isset($errors['county'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['county'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pickup location / address <span class="text-rose-500">*</span></label>
            <input name="location" value="<?= e($old['location'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="e.g. Westlands, near Sarit Centre">
            <?php if(isset($errors['location'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['location'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Anything else? (optional)</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-coral-500 focus:border-coral-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-coral-500/20" placeholder="Packaging, special handling, etc."><?= e($old['description'] ?? '') ?></textarea>
          </div>
          <button class="btn-press w-full bg-gradient-to-r from-coral-600 to-coral-700 hover:from-coral-700 hover:to-coral-800 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-coral-500/30 hover:shadow-xl hover:shadow-coral-500/40 transition-all duration-300 hover:scale-[1.02] flex items-center justify-center gap-2">
            <i data-lucide="send" class="w-5 h-5"></i> Submit food donation
          </button>
          <p class="text-center text-sm text-slate-500">Prefer to chat? <a href="<?= whatsapp_link(ORG_WHATSAPP,'Hi, I would like to donate food.') ?>" target="_blank" class="text-coral-600 font-semibold hover:text-coral-700 transition-colors">Message us on WhatsApp</a></p>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
