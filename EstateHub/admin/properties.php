<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$q = trim($_GET['q'] ?? '');
$conds = [];$params=[];$types='';
if ($q!==''){ $conds[]='title LIKE ?'; $params[]="%$q%"; $types.='s'; }
$sql='SELECT id,title,city,property_type,status,main_price FROM properties'.($conds?' WHERE '.implode(' AND ',$conds):'').' ORDER BY created_at DESC';
$stmt = db()->prepare($sql);
if ($types!==''){ $stmt->bind_param($types, ...$params); }
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$delErrors=[];
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action'] ?? '')==='delete'){
  if (!verify_csrf()) { $delErrors[]='Invalid request'; }
  $id=(int)($_POST['id'] ?? 0);
  if (!$delErrors && $id>0){
    $d = db()->prepare('DELETE FROM properties WHERE id=?');
    $d->bind_param('i',$id);
    $d->execute();
    header('Location: /EstateHub/admin/properties.php');
    exit;
  }
}
?>
<section class="max-w-7xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Properties</h1>
    <a href="/EstateHub/admin/property-add.php" class="px-4 py-2 rounded bg-indigo-600">Add Property</a>
  </div>
  <form method="get" class="mb-4 flex gap-2">
    <input name="q" value="<?php echo e($q); ?>" placeholder="Search title" class="px-3 py-2 rounded bg-slate-700" />
    <button class="px-4 py-2 rounded bg-slate-600">Search</button>
  </form>
  <?php if($delErrors){ ?><div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$delErrors)); ?></div><?php } ?>
  <div class="overflow-auto bg-slate-800/60 rounded">
    <table class="w-full text-sm">
      <thead><tr class="text-left"><th class="py-2 px-3">Title</th><th class="py-2 px-3">City</th><th class="py-2 px-3">Type</th><th class="py-2 px-3">Status</th><th class="py-2 px-3">Price</th><th class="py-2 px-3">Actions</th></tr></thead>
      <tbody>
      <?php foreach($rows as $r){ ?>
        <tr>
          <td class="py-2 px-3"><?php echo e($r['title']); ?></td>
          <td class="py-2 px-3"><?php echo e($r['city']); ?></td>
          <td class="py-2 px-3"><?php echo e($r['property_type']); ?></td>
          <td class="py-2 px-3"><?php echo e($r['status']); ?></td>
          <td class="py-2 px-3">₹<?php echo number_format((float)$r['main_price'],2); ?></td>
          <td class="py-2 px-3 flex gap-2 flex-wrap">
            <a href="/EstateHub/admin/property-edit.php?id=<?php echo (int)$r['id']; ?>" class="px-3 py-1 rounded bg-slate-600 hover:bg-slate-500 transition-colors text-xs">Edit</a>
            <a href="/EstateHub/admin/property-photos.php?id=<?php echo (int)$r['id']; ?>" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-500 transition-colors text-xs">Photos</a>
            <form method="post" onsubmit="return confirm('Delete?')" class="inline">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>" />
              <button class="px-3 py-1 rounded bg-red-600 hover:bg-red-500 transition-colors text-xs">Delete</button>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
