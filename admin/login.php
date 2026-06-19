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
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-gray-200 p-8">
    <div class="flex items-center gap-3 mb-6">
      <span class="grid place-items-center w-10 h-10 rounded-lg bg-orange-500 text-white">
        <i data-lucide="sprout" class="w-5 h-5"></i>
      </span>
      <div>
        <span class="font-bold text-xl text-gray-900">TimsyAdmin</span>
        <p class="text-gray-500 text-xs mt-0.5">Food Rescue Dashboard</p>
      </div>
    </div>
    <p class="text-gray-500 text-sm mb-6">Sign in to access the admin panel</p>
    <?php if ($error): ?>
      <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-lg px-4 py-3 mb-4 flex items-center gap-2">
        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
        <span class="font-medium"><?= e($error) ?></span>
      </div>
    <?php endif; ?>
    <form method="post" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
        <input name="email" type="email" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition bg-white" placeholder="admin@timsyfoodrescue.org">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
        <div class="relative">
          <input id="admin_pass" name="password" type="password" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 pr-10 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition bg-white" placeholder="••••••••">
          <button type="button" onclick="togglePass()" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition p-1">
            <i id="eye-icon" data-lucide="eye" class="w-4 h-4"></i>
          </button>
        </div>
      </div>
      <button class="w-full bg-orange-500 hover:bg-orange-600 text-white font-medium py-2.5 rounded-lg transition flex items-center justify-center gap-2">
        <i data-lucide="log-in" class="w-4 h-4"></i> 
        <span>Sign in</span>
      </button>
    </form>
    <a href="<?= url('index.php') ?>" class="mt-6 inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition">
      <i data-lucide="arrow-left" class="w-4 h-4"></i> 
      <span>Back to site</span>
    </a>
  </div>
  <script>
    function togglePass() {
      const input = document.getElementById('admin_pass');
      const icon = document.getElementById('eye-icon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.setAttribute('data-lucide', 'eye-off');
      } else {
        input.type = 'password';
        icon.setAttribute('data-lucide', 'eye');
      }
      lucide.createIcons();
    }
    lucide.createIcons();
  </script>
</body>
</html>
