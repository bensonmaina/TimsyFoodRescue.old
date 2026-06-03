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
        $pickup   = trim($_POST['pickup_time'] ?? '');
        $desc     = trim($_POST['description'] ?? '');

        if ($donor === '') $errors['donor_name'] = 'Your name is required.';
        if ($phone === '' || !preg_match('/^(\+?254|0)?7\d{8}$/', preg_replace('/\s+/', '', $phone)))
            $errors['phone'] = 'Enter a valid Kenyan phone number (e.g. 0712345678).';
        if ($foodType === '') $errors['food_type'] = 'Tell us what food you want to donate.';
        if ($quantity === '') $errors['quantity'] = 'Approximate quantity is required.';
        if ($county === '')   $errors['county'] = 'Select your county.';
        if ($location === '') $errors['location'] = 'A pickup location is required.';

        if (!$errors) {
            db()->prepare("INSERT INTO food_donations (donor_name,phone,food_type,quantity,description,county,location,pickup_time) VALUES (?,?,?,?,?,?,?,?)")
                ->execute([$donor, normalize_phone_ke($phone), $foodType, $quantity, $desc, $county, $location, $pickup]);
            set_flash('success', 'Thank you! Your food donation has been received. Our team will contact you shortly.');
            header('Location: ' . url('donate-food.php?success=1'));
            exit;
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="pt-28 pb-10 bg-gradient-to-br from-brand-700 to-brand-900 text-white">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
    <h1 class="up d1 text-3xl sm:text-4xl font-extrabold">Donate surplus food</h1>
    <p class="up d2 mt-3 text-brand-100">Just tell us what you have, where you are, and your phone number. We handle the rest.</p>
  </div>
</section>

<section class="py-12 bg-slate-50">
  <div class="max-w-3xl mx-auto px-4 sm:px-6">
    <?php if (isset($_GET['success'])): ?>
      <div class="reveal-zoom bg-white rounded-3xl shadow-sm border border-brand-200 p-10 text-center">
        <div class="grid place-items-center w-16 h-16 rounded-full bg-brand-100 text-brand-600 mx-auto"><i data-lucide="check" class="w-8 h-8"></i></div>
        <h2 class="mt-5 text-2xl font-bold text-slate-900">Donation received!</h2>
        <p class="mt-2 text-slate-600">Asante sana. Our coordination team will reach out by phone or WhatsApp to arrange pickup.</p>
        <a href="<?= url('donate-food.php') ?>" class="mt-6 inline-flex items-center gap-2 bg-brand-600 text-white font-semibold px-6 py-3 rounded-xl">Donate more food</a>
      </div>
    <?php else: ?>
      <form method="post" class="reveal-zoom bg-white rounded-3xl shadow-sm border border-slate-100 p-6 sm:p-9 space-y-5">
        <?= csrf_field() ?>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Your name <span class="text-rose-500">*</span></label>
            <input name="donor_name" value="<?= e($old['donor_name'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="e.g. Mary Wanjiku">
            <?php if(isset($errors['donor_name'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['donor_name'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone number <span class="text-rose-500">*</span></label>
            <input name="phone" value="<?= e($old['phone'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="0712 345 678">
            <?php if(isset($errors['phone'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['phone'] ?></p><?php endif; ?>
          </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">What do you want to donate? <span class="text-rose-500">*</span></label>
            <input name="food_type" value="<?= e($old['food_type'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="e.g. Cooked rice, bread, vegetables">
            <?php if(isset($errors['food_type'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['food_type'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Approx. quantity <span class="text-rose-500">*</span></label>
            <input name="quantity" value="<?= e($old['quantity'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="e.g. 30 servings / 10 kg">
            <?php if(isset($errors['quantity'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['quantity'] ?></p><?php endif; ?>
          </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">County <span class="text-rose-500">*</span></label>
            <select name="county" class="w-full rounded-xl border-slate-300 border px-4 py-3 bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
              <option value="">Select county</option>
              <?php foreach (ke_counties() as $c): ?>
                <option <?= (($old['county'] ?? '')===$c)?'selected':'' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if(isset($errors['county'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['county'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Best pickup time</label>
            <input name="pickup_time" value="<?= e($old['pickup_time'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="e.g. Today before 6pm">
          </div>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pickup location / address <span class="text-rose-500">*</span></label>
          <input name="location" value="<?= e($old['location'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="e.g. Westlands, near Sarit Centre">
          <?php if(isset($errors['location'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['location'] ?></p><?php endif; ?>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Anything else? (optional)</label>
          <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none" placeholder="Packaging, special handling, etc."><?= e($old['description'] ?? '') ?></textarea>
        </div>
        <button class="btn-press w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-brand-900/20 flex items-center justify-center gap-2">
          <i data-lucide="send" class="w-5 h-5"></i> Submit food donation
        </button>
        <p class="text-center text-sm text-slate-500">Prefer to chat? <a href="<?= whatsapp_link(ORG_WHATSAPP,'Hi, I would like to donate food.') ?>" target="_blank" class="text-brand-600 font-semibold">Message us on WhatsApp</a></p>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
