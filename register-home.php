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
<section class="relative pt-28 pb-16 sm:pt-32 sm:pb-20 overflow-hidden">
  <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=2000&q=80"
       onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=2000&q=80'"
       alt="Children's home" class="absolute inset-0 w-full h-full object-cover object-center">
  <div class="absolute inset-0 bg-gradient-to-r from-slate-900/85 via-slate-900/70 to-slate-900/50"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-slate-900/30"></div>
  <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 w-full">
    <div class="max-w-3xl">
      <span class="up d1 inline-flex items-center gap-2 bg-white/10 backdrop-blur-md text-white/90 text-xs font-semibold px-4 py-2 rounded-full border border-white/20">
        <i data-lucide="home" class="w-4 h-4"></i> Register a rescue home
      </span>
      <h1 class="up d2 mt-6 text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-[1.1] tracking-tight">
        Register your <span class="text-brand-400">children's home</span>
      </h1>
      <p class="up d3 mt-6 text-lg sm:text-xl text-white/80 leading-relaxed max-w-xl">
        Join our verified network to receive rescued food, clothes, school supplies, and other donations. We verify every home before it goes live.
      </p>
      <div class="up d4 mt-8 flex items-center gap-8 text-white/60 text-sm">
        <div class="flex items-center gap-2">
          <i data-lucide="shield-check" class="w-5 h-5 text-brand-400"></i>
          <span>Free verification</span>
        </div>
        <div class="flex items-center gap-2">
          <i data-lucide="truck" class="w-5 h-5 text-brand-400"></i>
          <span>Regular deliveries</span>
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
    <div class="absolute top-20 right-20 w-72 h-72 bg-water-100/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-brand-100/30 rounded-full blur-3xl"></div>
  </div>
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #0f172a 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 relative">
    <?php if (isset($_GET['success'])): ?>
      <div class="reveal-zoom glass-card rounded-3xl shadow-lg border border-orange-200 p-6 sm:p-10 text-center">
        <div class="grid place-items-center w-16 h-16 rounded-full bg-gradient-to-br from-coral-400 to-coral-600 text-white mx-auto shadow-lg shadow-coral-500/30 animate-bounce-slow"><i data-lucide="clock" class="w-8 h-8"></i></div>
        <h2 class="mt-4 sm:mt-5 text-xl sm:text-2xl font-bold text-slate-900">Submitted for verification</h2>
        <p class="mt-2 text-sm sm:text-base text-slate-600">Thank you. Our team will review your details and reach out via phone or WhatsApp to complete verification.</p>
        <a href="<?= url('index.php') ?>" class="mt-4 sm:mt-6 inline-flex items-center gap-2 bg-gradient-to-r from-coral-600 to-coral-700 hover:from-coral-700 hover:to-coral-800 text-white font-semibold px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-lg shadow-coral-500/30 hover:shadow-xl hover:shadow-coral-500/40 transition-all duration-300 hover:scale-105">Back to home</a>
      </div>
    <?php else: ?>
      <form method="post" class="reveal-zoom glass-card rounded-3xl shadow-lg border border-white/60 p-5 sm:p-6 lg:p-9 space-y-4 sm:space-y-5">
        <?= csrf_field() ?>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-5">
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Home / organisation name <span class="text-rose-500">*</span></label>
            <input name="home_name" value="<?= e($old['home_name'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="e.g. Hope Children Home">
            <?php if(isset($errors['home_name'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['home_name'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Contact person <span class="text-rose-500">*</span></label>
            <input name="contact_person" value="<?= e($old['contact_person'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="Full name">
            <?php if(isset($errors['contact_person'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['contact_person'] ?></p><?php endif; ?>
          </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-5">
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Phone number <span class="text-rose-500">*</span></label>
            <input name="phone" value="<?= e($old['phone'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="0712 345 678">
            <?php if(isset($errors['phone'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['phone'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">WhatsApp number (optional)</label>
            <input name="whatsapp" value="<?= e($old['whatsapp'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="Same as phone if blank">
          </div>
        </div>
        <div>
          <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Children supported</label>
          <input type="number" min="0" name="children_count" value="<?= e($old['children_count'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="e.g. 40">
        </div>
        <div class="grid sm:grid-cols-2 gap-4 sm:gap-5">
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">County <span class="text-rose-500">*</span></label>
            <select name="county" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 bg-white focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20">
              <option value="">Select county</option>
              <?php foreach (ke_counties() as $c): ?>
                <option <?= (($old['county'] ?? '')===$c)?'selected':'' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if(isset($errors['county'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['county'] ?></p><?php endif; ?>
          </div>
          <div>
            <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Registration / certificate no. (optional)</label>
            <input name="registration_no" value="<?= e($old['registration_no'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="Helps us verify faster">
          </div>
        </div>
        <div>
          <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">Physical location <span class="text-rose-500">*</span></label>
          <input name="location" value="<?= e($old['location'] ?? '') ?>" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="e.g. Kasarani, Nairobi">
          <?php if(isset($errors['location'])): ?><p class="text-rose-600 text-xs sm:text-sm mt-1"><?= $errors['location'] ?></p><?php endif; ?>
        </div>
        <div>
          <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-1.5">About your home</label>
          <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 border px-3 sm:px-4 py-2.5 sm:py-3 focus:ring-2 focus:ring-water-500 focus:border-water-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-water-500/20" placeholder="Tell us about the children you serve and your needs."><?= e($old['description'] ?? '') ?></textarea>
        </div>
        <button class="btn-press w-full bg-gradient-to-r from-coral-600 to-coral-700 hover:from-coral-700 hover:to-coral-800 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-coral-500/30 hover:shadow-xl hover:shadow-coral-500/40 transition-all duration-300 hover:scale-[1.02] flex items-center justify-center gap-2">
          <i data-lucide="shield-check" class="w-5 h-5"></i> Submit for verification
        </button>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
