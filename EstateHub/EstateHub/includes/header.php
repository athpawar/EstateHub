<?php
require_once __DIR__ . '/config.php';
$u = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EstateHub</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-900 text-white">
<header class="sticky top-0 z-50 backdrop-blur bg-slate-900/70">
  <nav class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="/EstateHub/index.php" class="text-2xl font-bold tracking-tight">EstateHub</a>
    <div class="flex items-center gap-6">
      <a href="/EstateHub/index.php" class="hover:scale-105 transition">Home</a>
      <a href="/EstateHub/properties.php" class="hover:scale-105 transition">Properties</a>
      <a href="/EstateHub/about.php" class="hover:scale-105 transition">About</a>
      <a href="/EstateHub/contact.php" class="hover:scale-105 transition">Contact</a>
      <?php if (!$u) { ?>
        <a href="/EstateHub/login.php" class="px-4 py-2 rounded bg-indigo-600 hover:bg-indigo-500 hover:scale-105 transition">Login</a>
        <a href="/EstateHub/register.php" class="px-4 py-2 rounded bg-slate-700 hover:bg-slate-600 hover:scale-105 transition">Register</a>
      <?php } else { ?>
        <?php if (($_SESSION['role'] ?? '') === 'admin') { ?>
          <a href="/EstateHub/admin/index.php" class="px-4 py-2 rounded bg-fuchsia-600 hover:bg-fuchsia-500 transition">Admin</a>
        <?php } else { ?>
          <a href="/EstateHub/user/dashboard.php" class="px-4 py-2 rounded bg-emerald-600 hover:bg-emerald-500 transition">Dashboard</a>
        <?php } ?>
        <span class="text-sm opacity-80"><?php echo e($u['name'] ?? ''); ?></span>
        <a href="/EstateHub/logout.php" class="px-3 py-2 rounded bg-red-600 hover:bg-red-500 transition">Logout</a>
      <?php } ?>
    </div>
  </nav>
</header>
<script src="/EstateHub/assets/js/app.js"></script>
