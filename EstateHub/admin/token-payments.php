<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$rows = db()->query('SELECT tp.id,tp.user_id,tp.property_id,tp.token_amount,tp.status,tp.payment_reference,tp.created_at,u.email,p.title FROM token_payments tp JOIN users u ON u.id=tp.user_id JOIN properties p ON p.id=tp.property_id ORDER BY tp.created_at DESC');
$payments = $rows ? $rows->fetch_all(MYSQLI_ASSOC) : [];
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='status'){
  if(!verify_csrf()){ $errors[]='Invalid request'; }
  $id=(int)($_POST['id'] ?? 0);
  $status=$_POST['status'] ?? 'pending';
  if(!$errors && $id>0){
    $up=db()->prepare('UPDATE token_payments SET status=? WHERE id=?');
    $up->bind_param('si',$status,$id);
    $up->execute();
    header('Location: /EstateHub/admin/token-payments.php');
    exit;
  }
}
?>
<section class="max-w-7xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Token Payments</h1>
  <?php if($errors){ ?><div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors)); ?></div><?php } ?>
  <div class="overflow-auto bg-slate-800/60 rounded">
    <table class="w-full text-sm">
      <thead><tr class="text-left"><th class="py-2 px-3">User</th><th class="py-2 px-3">Property</th><th class="py-2 px-3">Amount</th><th class="py-2 px-3">Status</th><th class="py-2 px-3">Reference</th><th class="py-2 px-3">Date</th><th class="py-2 px-3">Action</th></tr></thead>
      <tbody>
      <?php foreach($payments as $r){ ?>
        <tr>
          <td class="py-2 px-3"><?php echo e($r['email']); ?></td>
          <td class="py-2 px-3"><?php echo e($r['title']); ?></td>
          <td class="py-2 px-3">₹<?php echo number_format((float)$r['token_amount'],2); ?></td>
          <td class="py-2 px-3"><?php echo e($r['status']); ?></td>
          <td class="py-2 px-3"><?php echo e($r['payment_reference']); ?></td>
          <td class="py-2 px-3"><?php echo e($r['created_at']); ?></td>
          <td class="py-2 px-3">
            <form method="post" class="flex gap-2">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
              <input type="hidden" name="action" value="status" />
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>" />
              <select name="status" class="px-3 py-2 rounded bg-slate-700">
                <?php foreach(['pending','success','failed'] as $s){ ?><option <?php echo $r['status']===$s?'selected':''; ?>><?php echo $s; ?></option><?php } ?>
              </select>
              <button class="px-3 py-2 rounded bg-indigo-600">Update</button>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
