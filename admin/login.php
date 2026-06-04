<?php
require_once __DIR__ . '/auth.php';
if (admin()) { header('Location: ' . url('admin/dashboard.php')); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $error = 'Session expired. Please try again.';
    } elseif (admin_login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login · <?= e(SITE_NAME) ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-cover bg-center opacity-10" style="background-image:url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1600&q=80')"></div>
  <div class="relative w-full max-w-md bg-white/95 backdrop-blur-xl rounded-[2rem] shadow-2xl p-8 sm:p-10 border border-white/20">
    <div class="flex items-center gap-3 mb-2">
      <span class="grid place-items-center w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 text-white shadow-xl shadow-orange-500/30">
        <i data-lucide="sprout" class="w-6 h-6"></i>
      </span>
      <div>
        <span class="font-extrabold text-2xl text-slate-900">Timsy</span><span class="font-extrabold text-2xl text-orange-500">Admin</span>
        <p class="text-slate-500 text-xs mt-0.5">Food Rescue Dashboard</p>
      </div>
    </div>
    <p class="text-slate-500 text-sm mb-8">Sign in to access the admin panel</p>
    <?php if ($error): ?>
      <div class="bg-gradient-to-r from-rose-50 to-rose-100 border border-rose-200 text-rose-700 text-sm rounded-2xl px-5 py-4 mb-6 flex items-center gap-3">
        <span class="grid place-items-center w-8 h-8 rounded-xl bg-rose-500 text-white shrink-0">
          <i data-lucide="alert-triangle" class="w-4 h-4"></i>
        </span>
        <span class="font-medium"><?= e($error) ?></span>
      </div>
    <?php endif; ?>
    <form method="post" class="space-y-5">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">Email address</label>
        <div class="relative">
          <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
          <input name="email" type="email" required class="w-full rounded-2xl border border-slate-200 pl-12 pr-4 py-3.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all bg-slate-50 focus:bg-white" placeholder="admin@timsyfoodrescue.org">
        </div>
      </div>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
        <div class="relative">
          <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
          <input name="password" type="password" required class="w-full rounded-2xl border border-slate-200 pl-12 pr-4 py-3.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition-all bg-slate-50 focus:bg-white" placeholder="••••••••">
        </div>
      </div>
      <button class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold py-4 rounded-2xl transition-all duration-200 flex items-center justify-center gap-2 shadow-lg shadow-orange-500/30 hover:shadow-xl hover:shadow-orange-500/40 hover:-translate-y-0.5">
        <i data-lucide="log-in" class="w-5 h-5"></i> 
        <span>Sign in</span>
      </button>
    </form>
    <a href="<?= url('index.php') ?>" class="mt-8 inline-flex items-center gap-2 text-sm text-slate-500 hover:text-orange-600 transition-colors">
      <i data-lucide="arrow-left" class="w-4 h-4"></i> 
      <span>Back to site</span>
    </a>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
