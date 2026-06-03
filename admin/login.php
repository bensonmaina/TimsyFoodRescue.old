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
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image:url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1600&q=80')"></div>
  <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 sm:p-10">
    <div class="flex items-center gap-2 font-extrabold text-xl mb-1">
      <span class="grid place-items-center w-9 h-9 rounded-xl bg-emerald-600 text-white"><i data-lucide="sprout" class="w-5 h-5"></i></span>
      Timsy<span class="text-emerald-500">FoodRescue</span>
    </div>
    <p class="text-slate-500 text-sm mb-7">Admin dashboard sign in</p>
    <?php if ($error): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl px-4 py-3 mb-5"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
        <input name="email" type="email" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none" placeholder="admin@timsyfoodrescue.org">
      </div>
      <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
        <input name="password" type="password" required class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none" placeholder="••••••••">
      </div>
      <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3.5 rounded-xl transition flex items-center justify-center gap-2">
        <i data-lucide="log-in" class="w-5 h-5"></i> Sign in
      </button>
    </form>
    <a href="<?= url('index.php') ?>" class="mt-6 inline-flex items-center gap-1 text-sm text-slate-500 hover:text-emerald-600"><i data-lucide="arrow-left" class="w-4 h-4"></i> Back to site</a>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
