<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'register-home';
$pageTitle = 'Register a Rescue Home';
$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        set_flash('error', 'Session expired. Please try again.');
    } else {
        $old = $_POST;
        $name    = trim($_POST['home_name'] ?? '');
        $contact = trim($_POST['contact_person'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $whatsapp= trim($_POST['whatsapp'] ?? '');
        $county  = trim($_POST['county'] ?? '');
        $location= trim($_POST['location'] ?? '');
        $count   = (int)($_POST['children_count'] ?? 0);
        $regno   = trim($_POST['registration_no'] ?? '');
        $desc    = trim($_POST['description'] ?? '');

        if ($name === '')    $errors['home_name'] = 'Home name is required.';
        if ($contact === '') $errors['contact_person'] = 'Contact person is required.';
        if ($phone === '' || !preg_match('/^(\+?254|0)?7\d{8}$/', preg_replace('/\s+/', '', $phone)))
            $errors['phone'] = 'Enter a valid Kenyan phone number.';
        if ($county === '')  $errors['county'] = 'Select your county.';
        if ($location === '')$errors['location'] = 'Location is required.';

        if (!$errors) {
            db()->prepare("INSERT INTO rescue_homes (home_name,contact_person,phone,whatsapp,county,location,children_count,registration_no,description) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([$name,$contact,normalize_phone_ke($phone), $whatsapp?normalize_phone_ke($whatsapp):normalize_phone_ke($phone),$county,$location,$count,$regno,$desc]);
            set_flash('success', 'Registration submitted. Our team will verify your home and contact you.');
            header('Location: ' . url('register-home.php?success=1'));
            exit;
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="pt-28 pb-10 bg-gradient-to-br from-orange-600 via-orange-700 to-brand-600 animate-gradient-x text-white relative overflow-hidden">
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-white/5 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
  </div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center relative">
    <h1 class="up d1 text-3xl sm:text-4xl font-extrabold">Register your <span class="text-orange-200">children's rescue home</span></h1>
    <p class="up d2 mt-3 text-orange-100">Join our verified network to receive rescued food. We verify every home before it goes live.</p>
  </div>
</section>

<section class="py-12 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-72 h-72 bg-orange-100/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-brand-100/30 rounded-full blur-3xl"></div>
  </div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 relative">
    <?php if (isset($_GET['success'])): ?>
      <div class="reveal-zoom glass-card rounded-3xl shadow-lg border border-orange-200 p-10 text-center">
        <div class="grid place-items-center w-16 h-16 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 text-white mx-auto shadow-lg shadow-orange-500/30 animate-bounce-slow"><i data-lucide="clock" class="w-8 h-8"></i></div>
        <h2 class="mt-5 text-2xl font-bold text-slate-900">Submitted for verification</h2>
        <p class="mt-2 text-slate-600">Thank you. Our team will review your details and reach out via phone or WhatsApp to complete verification.</p>
        <a href="<?= url('index.php') ?>" class="mt-6 inline-flex items-center gap-2 bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-orange-500/30 hover:shadow-xl hover:shadow-orange-500/40 transition-all duration-300 hover:scale-105">Back to home</a>
      </div>
    <?php else: ?>
      <form method="post" class="reveal-zoom glass-card rounded-3xl shadow-lg border border-white/60 p-6 sm:p-9 space-y-5">
        <?= csrf_field() ?>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Home / organisation name <span class="text-rose-500">*</span></label>
            <input name="home_name" value="<?= e($old['home_name'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="e.g. Hope Children Home">
            <?php if(isset($errors['home_name'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['home_name'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Contact person <span class="text-rose-500">*</span></label>
            <input name="contact_person" value="<?= e($old['contact_person'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="Full name">
            <?php if(isset($errors['contact_person'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['contact_person'] ?></p><?php endif; ?>
          </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone number <span class="text-rose-500">*</span></label>
            <input name="phone" value="<?= e($old['phone'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="0712 345 678">
            <?php if(isset($errors['phone'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['phone'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">WhatsApp number (optional)</label>
            <input name="whatsapp" value="<?= e($old['whatsapp'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="Same as phone if blank">
          </div>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Children supported</label>
          <input type="number" min="0" name="children_count" value="<?= e($old['children_count'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="e.g. 40">
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">County <span class="text-rose-500">*</span></label>
            <select name="county" class="w-full rounded-xl border-slate-300 border px-4 py-3 bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20">
              <option value="">Select county</option>
              <?php foreach (ke_counties() as $c): ?>
                <option <?= (($old['county'] ?? '')===$c)?'selected':'' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if(isset($errors['county'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['county'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Registration / certificate no. (optional)</label>
            <input name="registration_no" value="<?= e($old['registration_no'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="Helps us verify faster">
          </div>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Physical location <span class="text-rose-500">*</span></label>
          <input name="location" value="<?= e($old['location'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="e.g. Kasarani, Nairobi">
          <?php if(isset($errors['location'])): ?><p class="text-rose-600 text-sm mt-1"><?= $errors['location'] ?></p><?php endif; ?>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">About your home</label>
          <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-orange-500/20" placeholder="Tell us about the children you serve and your needs."><?= e($old['description'] ?? '') ?></textarea>
        </div>
        <button class="btn-press w-full bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-orange-500/30 hover:shadow-xl hover:shadow-orange-500/40 transition-all duration-300 hover:scale-[1.02] flex items-center justify-center gap-2">
          <i data-lucide="shield-check" class="w-5 h-5"></i> Submit for verification
        </button>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
