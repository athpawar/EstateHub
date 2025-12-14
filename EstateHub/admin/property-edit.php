<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$id=(int)($_GET['id'] ?? 0);
$stmt=db()->prepare('SELECT * FROM properties WHERE id=?');
$stmt->bind_param('i',$id);
$stmt->execute();
$prop=$stmt->get_result()->fetch_assoc();
if(!$prop){ http_response_code(404); echo '<div class="max-w-7xl mx-auto px-4 py-20">Not found</div>'; require_once __DIR__.'/../includes/footer.php'; exit; }
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  if (!verify_csrf()) { $errors[]='Invalid request'; }
  $title=trim($_POST['title'] ?? '');
  $description=trim($_POST['description'] ?? '');
  $address=trim($_POST['address'] ?? '');
  $city=trim($_POST['city'] ?? '');
  $type=trim($_POST['property_type'] ?? '');
  $status=trim($_POST['status'] ?? 'for_sale');
  $bed=(int)($_POST['bedrooms'] ?? 0);
  $bath=(int)($_POST['bathrooms'] ?? 0);
  $area=(int)($_POST['area_sqft'] ?? 0);
  $price=(float)($_POST['main_price'] ?? 0);
  $token=(float)($_POST['token_amount'] ?? 0);
  $main=$prop['image_main'];
  $img=$_FILES['main_image'] ?? null;
  if($img && ($img['error'] ?? 1)===UPLOAD_ERR_OK){
    $ext=strtolower(pathinfo($img['name'],PATHINFO_EXTENSION));
    if(in_array($ext,['jpg','jpeg','png']) && (int)$img['size']<=5*1024*1024){
      $dir=__DIR__.'/../uploads/properties/'; if(!is_dir($dir)) mkdir($dir,0777,true);
      $new=uniqid('prop_',true).'.'.$ext; $dest=$dir.$new;
      if(move_uploaded_file($img['tmp_name'],$dest)){ $main='/EstateHub/uploads/properties/'.$new; }
    }
  }
  if(!$errors){
    $up=db()->prepare('UPDATE properties SET title=?,description=?,address=?,city=?,property_type=?,status=?,bedrooms=?,bathrooms=?,area_sqft=?,main_price=?,token_amount=?,image_main=? WHERE id=?');
    $up->bind_param('ssssssiiiddsi',$title,$description,$address,$city,$type,$status,$bed,$bath,$area,$price,$token,$main,$id);
    $up->execute();
    header('Location: /EstateHub/admin/properties.php');
    exit;
  }
}
?>
<section class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Edit Property</h1>
  <?php if($errors){ ?><div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors)); ?></div><?php } ?>
  <form method="post" enctype="multipart/form-data" class="grid grid-cols-2 gap-3 bg-slate-800/60 p-4 rounded">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
    <input name="title" value="<?php echo e($prop['title']); ?>" class="px-3 py-2 rounded bg-slate-700 col-span-2" />
    <textarea name="description" class="px-3 py-2 rounded bg-slate-700 col-span-2"><?php echo e($prop['description']); ?></textarea>
    <textarea name="address" class="px-3 py-2 rounded bg-slate-700 col-span-2"><?php echo e($prop['address']); ?></textarea>
    <input name="city" value="<?php echo e($prop['city']); ?>" class="px-3 py-2 rounded bg-slate-700" />
    <select name="property_type" class="px-3 py-2 rounded bg-slate-700">
      <?php foreach(['flat','villa','plot','apartment'] as $o){ ?><option <?php echo $prop['property_type']===$o?'selected':''; ?>><?php echo $o; ?></option><?php } ?>
    </select>
    <select name="status" class="px-3 py-2 rounded bg-slate-700">
      <?php foreach(['for_sale','sold','blocked'] as $o){ ?><option <?php echo $prop['status']===$o?'selected':''; ?>><?php echo $o; ?></option><?php } ?>
    </select>
    <input name="bedrooms" value="<?php echo e($prop['bedrooms']); ?>" class="px-3 py-2 rounded bg-slate-700" />
    <input name="bathrooms" value="<?php echo e($prop['bathrooms']); ?>" class="px-3 py-2 rounded bg-slate-700" />
    <input name="area_sqft" value="<?php echo e($prop['area_sqft']); ?>" class="px-3 py-2 rounded bg-slate-700" />
    <input name="main_price" value="<?php echo e($prop['main_price']); ?>" class="px-3 py-2 rounded bg-slate-700" />
    <input name="token_amount" value="<?php echo e($prop['token_amount']); ?>" class="px-3 py-2 rounded bg-slate-700" />
    <div class="col-span-2">
      <div class="mb-2">Main Image</div>
      <img src="<?php echo e($prop['image_main']); ?>" class="h-24 rounded mb-2" />
      <input type="file" name="main_image" class="px-3 py-2 rounded bg-slate-700 mb-3" />
      <div class="text-sm text-slate-400 mb-3">
        Upload a new main image, or <a href="/EstateHub/admin/property-photos.php?id=<?php echo $id; ?>" class="text-indigo-400 hover:text-indigo-300">manage all property photos →</a>
      </div>
    </div>
    <button class="col-span-2 px-4 py-2 rounded bg-indigo-600">Update Property</button>
    <a href="/EstateHub/admin/property-photos.php?id=<?php echo $id; ?>" class="col-span-2 text-center px-4 py-2 rounded bg-emerald-600 hover:bg-emerald-500 transition-colors">
      📷 Manage Property Photos
    </a>
  </form>
</section>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
