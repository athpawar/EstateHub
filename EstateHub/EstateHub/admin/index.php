<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
// Safe query function to handle missing tables
function safe_count($query) {
    $result = db()->query($query);
    return $result ? ($result->fetch_assoc()['c'] ?? 0) : 0;
}

$c1 = safe_count('SELECT COUNT(*) c FROM properties');
$c2 = safe_count("SELECT COUNT(*) c FROM users WHERE role='customer'");
$c3 = safe_count("SELECT COUNT(*) c FROM token_payments WHERE status='success'");
$c4 = safe_count('SELECT COUNT(*) c FROM token_payments');
$c5 = safe_count('SELECT COUNT(*) c FROM contact_messages');
$c6 = safe_count("SELECT COUNT(*) c FROM contact_messages WHERE status='new'");
?>
<section class="max-w-7xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="rounded-xl bg-slate-800/60 p-4"><div class="text-sm">Properties</div><div class="text-3xl font-bold"><?php echo $c1; ?></div></div>
    <div class="rounded-xl bg-slate-800/60 p-4"><div class="text-sm">Customers</div><div class="text-3xl font-bold"><?php echo $c2; ?></div></div>
    <div class="rounded-xl bg-slate-800/60 p-4"><div class="text-sm">Successful Tokens</div><div class="text-3xl font-bold"><?php echo $c3; ?></div></div>
    <div class="rounded-xl bg-slate-800/60 p-4"><div class="text-sm">Total Payments</div><div class="text-3xl font-bold"><?php echo $c4; ?></div></div>
    <div class="rounded-xl bg-slate-800/60 p-4"><div class="text-sm">Contact Messages</div><div class="text-3xl font-bold"><?php echo $c5; ?></div></div>
    <div class="rounded-xl bg-slate-800/60 p-4 <?php echo $c6 > 0 ? 'border-l-4 border-emerald-500' : ''; ?>">
      <div class="text-sm">New Messages</div>
      <div class="text-3xl font-bold <?php echo $c6 > 0 ? 'text-emerald-400' : ''; ?>"><?php echo $c6; ?></div>
    </div>
  </div>
  <div class="mt-8 flex flex-wrap gap-3">
    <a href="/EstateHub/admin/properties.php" class="px-4 py-2 rounded bg-indigo-600 hover:bg-indigo-500 transition">Manage Properties</a>
    <a href="/EstateHub/admin/token-settings.php" class="px-4 py-2 rounded bg-fuchsia-600 hover:bg-fuchsia-500 transition">Token Settings</a>
    <a href="/EstateHub/admin/token-payments.php" class="px-4 py-2 rounded bg-emerald-600 hover:bg-emerald-500 transition">Token Payments</a>
    <a href="/EstateHub/admin/contact-messages.php" class="px-4 py-2 rounded bg-purple-600 hover:bg-purple-500 transition <?php echo $c6 > 0 ? 'animate-pulse' : ''; ?>">
      Contact Messages <?php echo $c6 > 0 ? "($c6 new)" : ''; ?>
    </a>
  </div>
</section>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
