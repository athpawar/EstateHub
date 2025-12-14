<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_role('customer'); $u=current_user(); ?>
<?php
// Get token payments
$payStmt = db()->prepare('SELECT tp.id,tp.property_id,tp.token_amount,tp.status,tp.payment_reference,tp.created_at,p.title,p.main_price FROM token_payments tp JOIN properties p ON p.id=tp.property_id WHERE tp.user_id=? ORDER BY tp.created_at DESC');
$payStmt->bind_param('i', $_SESSION['user_id']);
$payStmt->execute();
$payments = $payStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get purchased properties
$purchaseStmt = db()->prepare('SELECT pp.*, p.title, p.city, p.image_main, p.property_type FROM property_purchases pp JOIN properties p ON p.id = pp.property_id WHERE pp.user_id = ? ORDER BY pp.purchase_date DESC');
$purchaseStmt->bind_param('i', $_SESSION['user_id']);
$purchaseStmt->execute();
$purchases = $purchaseStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$errors1 = [];
$errors2 = [];
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update_profile') {
    if (!verify_csrf()) { $errors1[]='Invalid request'; }
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name===''||mb_strlen($name)<3) $errors1[]='Invalid name';
    if (!$errors1) {
        $stmt = db()->prepare('UPDATE users SET name=?,phone=? WHERE id=?');
        $stmt->bind_param('ssi',$name,$phone,$_SESSION['user_id']);
        $stmt->execute();
        header('Location: /EstateHub/user/dashboard.php');
        exit;
    }
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='change_password') {
    if (!verify_csrf()) { $errors2[]='Invalid request'; }
    $curr = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $stmt = db()->prepare('SELECT password_hash FROM users WHERE id=?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row || !password_verify($curr, $row['password_hash'])) $errors2[]='Invalid current password';
    if ($new==='' || !preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^\w]).{8,}$/',$new)) $errors2[]='Weak password';
    if ($new!==$confirm) $errors2[]='Passwords mismatch';
    if (!$errors2) {
        $h = password_hash($new, PASSWORD_DEFAULT);
        $up = db()->prepare('UPDATE users SET password_hash=? WHERE id=?');
        $up->bind_param('si',$h,$_SESSION['user_id']);
        $up->execute();
        header('Location: /EstateHub/user/dashboard.php');
        exit;
    }
}
?>
<section class="max-w-7xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
  <!-- My Properties Section -->
  <?php if (!empty($purchases)) { ?>
    <div class="mb-8">
      <h2 class="text-2xl font-bold mb-4">My Properties</h2>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($purchases as $purchase) { ?>
          <div class="bg-slate-800/60 rounded-lg overflow-hidden border border-emerald-500/30">
            <img src="<?php echo e($purchase['image_main']); ?>" alt="Property" class="w-full h-32 object-cover">
            <div class="p-4">
              <h3 class="font-bold mb-2"><?php echo e($purchase['title']); ?></h3>
              <div class="text-sm text-slate-400 mb-2">📍 <?php echo e($purchase['city']); ?></div>
              <div class="text-sm text-emerald-400 mb-2">✅ Purchased</div>
              <div class="text-lg font-bold">₹<?php echo number_format($purchase['purchase_price'], 2); ?></div>
              <div class="text-xs text-slate-500 mt-2">Purchased on <?php echo date('M j, Y', strtotime($purchase['purchase_date'])); ?></div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  <?php } ?>

  <div class="grid lg:grid-cols-2 gap-8">
    <div class="space-y-4">
      <div class="bg-slate-800/60 p-4 rounded">
        <div class="font-semibold mb-2">Profile</div>
        <div>Name: <?php echo e($u['name']); ?></div>
        <div>Email: <?php echo e($u['email']); ?></div>
        <div>Phone: <?php echo e($u['phone']); ?></div>
      </div>
      <div class="bg-slate-800/60 p-4 rounded">
        <div class="font-semibold mb-2">Update Profile</div>
        <?php if ($errors1) { ?><div class="mb-2 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors1)); ?></div><?php } ?>
        <form method="post" class="space-y-3">
          <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
          <input type="hidden" name="action" value="update_profile" />
          <input name="name" value="<?php echo e($u['name']); ?>" class="w-full px-3 py-2 rounded bg-slate-700" />
          <input name="phone" value="<?php echo e($u['phone']); ?>" class="w-full px-3 py-2 rounded bg-slate-700" />
          <button class="px-4 py-2 rounded bg-indigo-600">Save</button>
        </form>
      </div>
      <div class="bg-slate-800/60 p-4 rounded">
        <div class="font-semibold mb-2">Change Password</div>
        <?php if ($errors2) { ?><div class="mb-2 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors2)); ?></div><?php } ?>
        <form method="post" class="space-y-3">
          <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
          <input type="hidden" name="action" value="change_password" />
          <input type="password" name="current_password" placeholder="Current Password" class="w-full px-3 py-2 rounded bg-slate-700" />
          <input type="password" name="new_password" placeholder="New Password" class="w-full px-3 py-2 rounded bg-slate-700" />
          <input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full px-3 py-2 rounded bg-slate-700" />
          <button class="px-4 py-2 rounded bg-emerald-600">Update</button>
        </form>
      </div>
    </div>
    <div class="bg-slate-800/60 p-4 rounded">
      <div class="font-semibold mb-4">Token Payments & Actions</div>
      <div class="overflow-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-left">
              <th class="py-2">Property</th>
              <th class="py-2">Token</th>
              <th class="py-2">Status</th>
              <th class="py-2">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($payments as $pp) { 
            // Check if property is already purchased
            $isPurchased = false;
            foreach ($purchases as $purchase) {
              if ($purchase['property_id'] == $pp['property_id']) {
                $isPurchased = true;
                break;
              }
            }
          ?>
            <tr>
              <td class="py-2"><?php echo e($pp['title']); ?></td>
              <td class="py-2">₹<?php echo number_format((float)$pp['token_amount'],2); ?></td>
              <td class="py-2">
                <span class="px-2 py-1 rounded text-xs <?php 
                  echo $pp['status'] === 'success' ? 'bg-emerald-600' : 
                      ($pp['status'] === 'pending' ? 'bg-yellow-600' : 'bg-red-600'); 
                ?>">
                  <?php echo ucfirst($pp['status']); ?>
                </span>
              </td>
              <td class="py-2">
                <?php if ($pp['status'] === 'success' && !$isPurchased) { ?>
                  <a href="/EstateHub/purchase-property.php?token_id=<?php echo $pp['id']; ?>" 
                     class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 rounded text-xs transition-colors">
                    Complete Purchase
                  </a>
                <?php } elseif ($isPurchased) { ?>
                  <span class="text-emerald-400 text-xs">✅ Purchased</span>
                <?php } else { ?>
                  <span class="text-slate-500 text-xs">-</span>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
