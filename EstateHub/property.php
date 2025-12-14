<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM properties WHERE id=?');
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
$prop = $res->fetch_assoc();
if (!$prop) { http_response_code(404); echo '<div class="max-w-7xl mx-auto px-4 py-20">Not found</div>'; require_once __DIR__.'/includes/footer.php'; exit; }
$imgsStmt = db()->prepare('SELECT image_path FROM property_images WHERE property_id=?');
$imgsStmt->bind_param('i',$id);
$imgsStmt->execute();
$imgs = $imgsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$token = compute_token_amount($prop);
?>
<section class="max-w-7xl mx-auto px-4 py-10">
  <div class="grid lg:grid-cols-2 gap-8">
    <div>
      <!-- Main Image -->
      <div class="relative group">
        <?php if ($prop['image_main']) { ?>
          <div class="h-80 rounded-2xl bg-center bg-cover cursor-pointer" 
               style="background-image:url('<?php echo e($prop['image_main']); ?>')"
               onclick="openImageModal('<?php echo e($prop['image_main']); ?>')">
          </div>
          <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors rounded-2xl flex items-center justify-center">
            <div class="opacity-0 group-hover:opacity-100 transition-opacity bg-black/50 px-3 py-1 rounded-full text-sm">
              Click to enlarge
            </div>
          </div>
        <?php } else { ?>
          <div class="h-80 rounded-2xl bg-slate-700 flex items-center justify-center">
            <div class="text-center text-slate-400">
              <div class="text-6xl mb-4 opacity-50">📷</div>
              <div class="text-lg font-medium">No Image Available</div>
              <div class="text-sm">Property images will appear here</div>
            </div>
          </div>
        <?php } ?>
      </div>
      
      <!-- Image Gallery -->
      <?php if (!empty($imgs)) { ?>
        <div class="mt-4">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold">Property Gallery (<?php echo count($imgs); ?> photos)</h3>
            <button onclick="openGalleryModal()" class="text-sm text-indigo-400 hover:text-indigo-300">View All →</button>
          </div>
          <div class="grid grid-cols-4 gap-3">
            <?php foreach (array_slice($imgs, 0, 8) as $index => $im) { ?>
              <div class="relative group">
                <div class="h-20 rounded bg-center bg-cover cursor-pointer" 
                     style="background-image:url('<?php echo e($im['image_path']); ?>')"
                     onclick="openImageModal('<?php echo e($im['image_path']); ?>')">
                </div>
                <?php if ($index === 7 && count($imgs) > 8) { ?>
                  <div class="absolute inset-0 bg-black/60 rounded flex items-center justify-center text-sm font-semibold cursor-pointer"
                       onclick="openGalleryModal()">
                    +<?php echo count($imgs) - 8; ?> more
                  </div>
                <?php } ?>
              </div>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
    </div>
    <div class="space-y-3">
      <div class="text-3xl font-bold"><?php echo e($prop['title']); ?></div>
      <div class="text-slate-300"><?php echo e($prop['address']); ?>, <?php echo e($prop['city']); ?></div>
      <div class="text-sm">Type: <?php echo e($prop['property_type']); ?> • Status: <?php echo e($prop['status']); ?></div>
      <div class="text-sm">Bedrooms: <?php echo e($prop['bedrooms']); ?> • Bathrooms: <?php echo e($prop['bathrooms']); ?> • Area: <?php echo e($prop['area_sqft']); ?> sqft</div>
      <?php if (!is_logged_in()) { ?>
        <div class="relative mt-4">
          <div class="text-transparent select-none">₹<?php echo number_format((float)$prop['main_price'],2); ?> • Token ₹<?php echo number_format($token,2); ?></div>
          <div class="absolute inset-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-md">Login to view price & token</div>
        </div>
        <a href="/EstateHub/login.php?redirect=<?php echo urlencode('/EstateHub/property.php?id='.$id); ?>" class="mt-4 inline-block px-4 py-2 rounded bg-indigo-600">Login to view</a>
      <?php } else { ?>
        <div class="mt-2">Property Price: ₹<?php echo number_format((float)$prop['main_price'],2); ?></div>
        <div>Token amount for booking: ₹<?php echo number_format($token,2); ?></div>
        <a href="/EstateHub/payment.php?property_id=<?php echo $id; ?>" class="mt-4 inline-block px-4 py-2 rounded bg-emerald-600 hover:scale-110 transition">Pay Token to Reserve</a>
      <?php } ?>
      <div class="mt-6 text-slate-200"><?php echo nl2br(e($prop['description'])); ?></div>
    </div>
  </div>
</section>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black/80 z-50 hidden items-center justify-center p-4">
  <div class="relative max-w-4xl max-h-full">
    <img id="modalImage" src="" alt="Property Image" class="max-w-full max-h-full object-contain rounded-lg">
    <button onclick="closeImageModal()" class="absolute top-4 right-4 bg-black/50 hover:bg-black/70 text-white p-2 rounded-full transition-colors">
      ✕
    </button>
  </div>
</div>

<!-- Gallery Modal -->
<div id="galleryModal" class="fixed inset-0 bg-black/90 z-50 hidden">
  <div class="h-full flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between p-4 bg-black/50">
      <h3 class="text-xl font-bold text-white">Property Gallery</h3>
      <button onclick="closeGalleryModal()" class="text-white hover:text-gray-300 text-2xl">✕</button>
    </div>
    
    <!-- Gallery Grid -->
    <div class="flex-1 overflow-auto p-4">
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 max-w-6xl mx-auto">
        <!-- Main Image -->
        <div class="relative group">
          <img src="<?php echo e($prop['image_main']); ?>" alt="Main Image" 
               class="w-full h-48 object-cover rounded-lg cursor-pointer hover:scale-105 transition-transform"
               onclick="openImageModal('<?php echo e($prop['image_main']); ?>')">
          <div class="absolute top-2 left-2 bg-indigo-600 text-white px-2 py-1 rounded text-xs font-semibold">Main</div>
        </div>
        
        <!-- Additional Images -->
        <?php foreach ($imgs as $im) { ?>
          <div class="relative group">
            <img src="<?php echo e($im['image_path']); ?>" alt="Property Image" 
                 class="w-full h-48 object-cover rounded-lg cursor-pointer hover:scale-105 transition-transform"
                 onclick="openImageModal('<?php echo e($im['image_path']); ?>')">
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<script>
function openImageModal(imageSrc) {
  document.getElementById('modalImage').src = imageSrc;
  document.getElementById('imageModal').classList.remove('hidden');
  document.getElementById('imageModal').classList.add('flex');
  document.body.style.overflow = 'hidden';
}

function closeImageModal() {
  document.getElementById('imageModal').classList.add('hidden');
  document.getElementById('imageModal').classList.remove('flex');
  document.body.style.overflow = 'auto';
}

function openGalleryModal() {
  document.getElementById('galleryModal').classList.remove('hidden');
  document.body.style.overflow = 'hidden';
}

function closeGalleryModal() {
  document.getElementById('galleryModal').classList.add('hidden');
  document.body.style.overflow = 'auto';
}

// Close modals on escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeImageModal();
    closeGalleryModal();
  }
});

// Close modals on background click
document.getElementById('imageModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeImageModal();
  }
});

document.getElementById('galleryModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeGalleryModal();
  }
});
</script>

<?php require_once __DIR__.'/includes/footer.php'; ?>
