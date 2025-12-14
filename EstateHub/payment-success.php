<?php require_once __DIR__.'/includes/header.php'; ?>
<?php $ref = e($_GET['ref'] ?? ''); ?>
<section class="max-w-md mx-auto px-4 py-20 text-center">
  <div class="text-3xl font-bold mb-4">Payment Successful</div>
  <div class="text-slate-300 mb-6">Reference: <?php echo $ref; ?></div>
  <a href="/EstateHub/user/dashboard.php" class="px-4 py-2 rounded bg-emerald-600">Go to Dashboard</a>
</section>
<?php require_once __DIR__.'/includes/footer.php'; ?>
