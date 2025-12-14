<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST'){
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
  if ($title==='') $errors[]='Title required';
  if ($price<=0) $errors[]='Price required';
  $imgs = $_FILES['images'] ?? null;
  $candidates = [];
  if ($imgs && is_array($imgs['name'])){
    for($i=0;$i<count($imgs['name']);$i++){
      $name=$imgs['name'][$i];
      $tmp=$imgs['tmp_name'][$i];
      $size=(int)$imgs['size'][$i];
      $err=(int)$imgs['error'][$i];
      if ($err!==UPLOAD_ERR_OK) continue;
      $ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));
      if (!in_array($ext,['jpg','jpeg','png'])) continue;
      if ($size>5*1024*1024) continue;
      $candidates[]=['name'=>$name,'tmp'=>$tmp,'ext'=>$ext,'size'=>$size];
    }
  }
  if (count($candidates) < 5) $errors[]='Minimum 5 images required';
  $mainPath='';
  if (!$errors){
    $stmt=db()->prepare('INSERT INTO properties(title,description,address,city,property_type,status,bedrooms,bathrooms,area_sqft,main_price,token_amount,image_main) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('ssssssiiidds',$title,$description,$address,$city,$type,$status,$bed,$bath,$area,$price,$token,$mainPath);
    $stmt->execute();
    $pid = db()->insert_id;
    $dir = __DIR__.'/../uploads/properties/';
    if (!is_dir($dir)) { mkdir($dir,0777,true); }
    $saved = [];
    foreach ($candidates as $file){
      $new=uniqid('prop_',true).'.'.$file['ext'];
      $dest=$dir.$new;
      if (move_uploaded_file($file['tmp'],$dest)){
        $rel='/EstateHub/uploads/properties/'.$new;
        $ins=db()->prepare('INSERT INTO property_images(property_id,image_path) VALUES (?,?)');
        $ins->bind_param('is',$pid,$rel);
        $ins->execute();
        $saved[]=$rel;
      }
    }
    if (count($saved) < 5) {
      $d = db()->prepare('DELETE FROM properties WHERE id=?');
      $d->bind_param('i',$pid);
      $d->execute();
      $errors[]='Minimum 5 images required';
    } else {
    if ($saved){
      $main=$saved[0];
      $up=db()->prepare('UPDATE properties SET image_main=? WHERE id=?');
      $up->bind_param('si',$main,$pid);
      $up->execute();
    }
    header('Location: /EstateHub/admin/properties.php');
    exit;
    }
  }
}
?>
<section class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Add Property</h1>
  <?php if($errors){ ?><div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors)); ?></div><?php } ?>
  <form method="post" enctype="multipart/form-data" class="grid grid-cols-2 gap-3 bg-slate-800/60 p-4 rounded">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
    <input name="title" placeholder="Title" class="px-3 py-2 rounded bg-slate-700 col-span-2" />
    <textarea name="description" placeholder="Description" class="px-3 py-2 rounded bg-slate-700 col-span-2"></textarea>
    <textarea name="address" placeholder="Address" class="px-3 py-2 rounded bg-slate-700 col-span-2"></textarea>
    <input name="city" placeholder="City" class="px-3 py-2 rounded bg-slate-700" />
    <select name="property_type" class="px-3 py-2 rounded bg-slate-700"><option>flat</option><option>villa</option><option>plot</option><option>apartment</option></select>
    <select name="status" class="px-3 py-2 rounded bg-slate-700"><option>for_sale</option><option>sold</option><option>blocked</option></select>
    <input name="bedrooms" placeholder="Bedrooms" class="px-3 py-2 rounded bg-slate-700" />
    <input name="bathrooms" placeholder="Bathrooms" class="px-3 py-2 rounded bg-slate-700" />
    <input name="area_sqft" placeholder="Area sqft" class="px-3 py-2 rounded bg-slate-700" />
    <input name="main_price" placeholder="Main price" class="px-3 py-2 rounded bg-slate-700" />
    <input name="token_amount" placeholder="Token override" class="px-3 py-2 rounded bg-slate-700" />
    <div class="col-span-2">
      <div class="mb-3">
        <div class="mb-2 text-sm font-medium">Property Images (minimum 5 required)</div>
        <div class="border-2 border-dashed border-slate-600 rounded-lg p-6 text-center hover:border-indigo-500 transition-colors">
          <div class="mb-4">
            <div class="text-4xl mb-2">📷</div>
            <div class="text-lg font-medium mb-1">Upload Property Photos</div>
            <div class="text-sm text-slate-400">Drag and drop images here, or click to browse</div>
          </div>
          <input type="file" name="images[]" multiple accept="image/jpeg,image/jpg,image/png" 
                 class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none"
                 onchange="previewImages(this)" />
        </div>
        <div class="text-xs text-slate-400 mt-2">
          • Supported formats: JPG, JPEG, PNG<br>
          • Maximum file size: 5MB per image<br>
          • First uploaded image will be set as main image<br>
          • You can upload additional photos after creating the property
        </div>
        
        <!-- Image Preview Area -->
        <div id="imagePreview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 hidden">
          <div class="text-sm font-medium col-span-full">Selected Images:</div>
        </div>
      </div>
    </div>
    <button class="col-span-2 px-4 py-2 rounded bg-indigo-600 hover:bg-indigo-500 transition-colors">Save Property</button>
  </form>
</section>

<script>
function previewImages(input) {
  const previewContainer = document.getElementById('imagePreview');
  const files = input.files;
  
  // Clear previous previews (except the header)
  const existingPreviews = previewContainer.querySelectorAll('.image-preview');
  existingPreviews.forEach(preview => preview.remove());
  
  if (files.length === 0) {
    previewContainer.classList.add('hidden');
    return;
  }
  
  previewContainer.classList.remove('hidden');
  
  Array.from(files).forEach((file, index) => {
    if (file.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const previewDiv = document.createElement('div');
        previewDiv.className = 'image-preview relative group';
        previewDiv.innerHTML = `
          <div class="aspect-square rounded-lg overflow-hidden bg-slate-700">
            <img src="${e.target.result}" alt="Preview ${index + 1}" 
                 class="w-full h-full object-cover">
          </div>
          <div class="absolute top-2 left-2 bg-black/70 text-white px-2 py-1 rounded text-xs">
            ${index === 0 ? 'Main' : index + 1}
          </div>
          <div class="text-xs text-center mt-1 text-slate-400 truncate">
            ${file.name}
          </div>
        `;
        previewContainer.appendChild(previewDiv);
      };
      reader.readAsDataURL(file);
    }
  });
  
  // Update file count info
  const fileCount = files.length;
  const minRequired = 5;
  const statusText = fileCount >= minRequired 
    ? `✅ ${fileCount} images selected (minimum met)` 
    : `⚠️ ${fileCount} images selected (${minRequired - fileCount} more needed)`;
    
  // Add or update status message
  let statusDiv = previewContainer.querySelector('.status-message');
  if (!statusDiv) {
    statusDiv = document.createElement('div');
    statusDiv.className = 'status-message col-span-full text-sm font-medium mt-2';
    previewContainer.appendChild(statusDiv);
  }
  statusDiv.textContent = statusText;
  statusDiv.className = `status-message col-span-full text-sm font-medium mt-2 ${
    fileCount >= minRequired ? 'text-emerald-400' : 'text-yellow-400'
  }`;
}
</script>

<?php require_once __DIR__.'/../includes/footer.php'; ?>
