<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$row = db()->query('SELECT * FROM token_settings ORDER BY id DESC LIMIT 1');
$ts = $row ? $row->fetch_assoc() : null;
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!verify_csrf()){ $errors[]='Invalid request'; }
  $is_percentage = isset($_POST['is_percentage']) ? 1 : 0;
  $default_token_amount = (float)($_POST['default_token_amount'] ?? 0);
  $percentage_value = (float)($_POST['percentage_value'] ?? 0);
  if(!$errors){
    if($ts){
      $up=db()->prepare('UPDATE token_settings SET default_token_amount=?,is_percentage=?,percentage_value=? WHERE id=?');
      $up->bind_param('didi',$default_token_amount,$is_percentage,$percentage_value,$ts['id']);
      $up->execute();
    }else{
      $ins=db()->prepare('INSERT INTO token_settings(default_token_amount,is_percentage,percentage_value) VALUES (?,?,?)');
      $ins->bind_param('did',$default_token_amount,$is_percentage,$percentage_value);
      $ins->execute();
    }
    header('Location: /EstateHub/admin/token-settings.php');
    exit;
  }
}
?>
<section class="max-w-xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Token Settings</h1>
  <?php if($errors){ ?><div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors)); ?></div><?php } ?>
  <form method="post" class="space-y-3 bg-slate-800/60 p-4 rounded">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
    <label class="flex items-center gap-2"><input type="checkbox" name="is_percentage" <?php echo ($ts && (int)$ts['is_percentage']===1)?'checked':''; ?> /> Percentage based</label>
    <input name="default_token_amount" value="<?php echo e($ts['default_token_amount'] ?? '5000'); ?>" placeholder="Default token amount" class="w-full px-3 py-2 rounded bg-slate-700" />
    <input name="percentage_value" value="<?php echo e($ts['percentage_value'] ?? '5.00'); ?>" placeholder="Percentage value" class="w-full px-3 py-2 rounded bg-slate-700" />
    <button class="px-4 py-2 rounded bg-fuchsia-600">Save</button>
  </form>
</section>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
