<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$property_id = (int)($_GET['id'] ?? 0);

// Get property details
$stmt = db()->prepare('SELECT id, title, image_main FROM properties WHERE id=?');
$stmt->bind_param('i', $property_id);
$stmt->execute();
$property = $stmt->get_result()->fetch_assoc();

if (!$property) {
    http_response_code(404);
    echo '<div class="max-w-7xl mx-auto px-4 py-20">Property not found</div>';
    require_once __DIR__.'/../includes/footer.php';
    exit;
}

// Get existing property images
$imgStmt = db()->prepare('SELECT id, image_path FROM property_images WHERE property_id=? ORDER BY id ASC');
$imgStmt->bind_param('i', $property_id);
$imgStmt->execute();
$existing_images = $imgStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$errors = [];
$success = [];

// Handle photo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) { $errors[] = 'Invalid request'; }
    
    if ($_POST['action'] === 'upload_photos') {
        $imgs = $_FILES['new_images'] ?? null;
        $uploaded_count = 0;
        
        if ($imgs && is_array($imgs['name'])) {
            $dir = __DIR__.'/../uploads/properties/';
            if (!is_dir($dir)) { mkdir($dir, 0777, true); }
            
            for ($i = 0; $i < count($imgs['name']); $i++) {
                $name = $imgs['name'][$i];
                $tmp = $imgs['tmp_name'][$i];
                $size = (int)$imgs['size'][$i];
                $err = (int)$imgs['error'][$i];
                
                if ($err !== UPLOAD_ERR_OK) continue;
                
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png'])) continue;
                if ($size > 5*1024*1024) continue; // 5MB limit
                
                $new_name = uniqid('prop_', true) . '.' . $ext;
                $dest = $dir . $new_name;
                
                if (move_uploaded_file($tmp, $dest)) {
                    $rel_path = '/EstateHub/uploads/properties/' . $new_name;
                    $ins = db()->prepare('INSERT INTO property_images (property_id, image_path) VALUES (?, ?)');
                    $ins->bind_param('is', $property_id, $rel_path);
                    $ins->execute();
                    $uploaded_count++;
                }
            }
        }
        
        if ($uploaded_count > 0) {
            $success[] = "Successfully uploaded $uploaded_count image(s)";
            // Refresh existing images
            $imgStmt->execute();
            $existing_images = $imgStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $errors[] = 'No valid images were uploaded';
        }
    }
    
    if ($_POST['action'] === 'delete_image') {
        $image_id = (int)($_POST['image_id'] ?? 0);
        
        if ($image_id > 0) {
            // Get image path before deletion
            $getImg = db()->prepare('SELECT image_path FROM property_images WHERE id=? AND property_id=?');
            $getImg->bind_param('ii', $image_id, $property_id);
            $getImg->execute();
            $img_data = $getImg->get_result()->fetch_assoc();
            
            if ($img_data) {
                // Check if this is the main image
                $is_main_image = ($img_data['image_path'] === $property['image_main']);
                
                // Delete from database
                $delImg = db()->prepare('DELETE FROM property_images WHERE id=? AND property_id=?');
                $delImg->bind_param('ii', $image_id, $property_id);
                $delImg->execute();
                
                // Delete physical file
                $file_path = __DIR__ . '/../' . ltrim($img_data['image_path'], '/EstateHub/');
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                
                // Refresh existing images to check if any remain
                $imgStmt->execute();
                $existing_images = $imgStmt->get_result()->fetch_all(MYSQLI_ASSOC);
                
                // If this was the main image or no images remain, update main image
                if ($is_main_image || empty($existing_images)) {
                    if (!empty($existing_images)) {
                        // Set first remaining image as main
                        $new_main = $existing_images[0]['image_path'];
                        $updateMain = db()->prepare('UPDATE properties SET image_main=? WHERE id=?');
                        $updateMain->bind_param('si', $new_main, $property_id);
                        $updateMain->execute();
                        $property['image_main'] = $new_main;
                        $success[] = 'Image deleted and main image updated to next available photo';
                    } else {
                        // No images left, clear main image
                        $clearMain = db()->prepare('UPDATE properties SET image_main=NULL WHERE id=?');
                        $clearMain->bind_param('i', $property_id);
                        $clearMain->execute();
                        $property['image_main'] = null;
                        $success[] = 'Image deleted. No photos remaining - main image cleared';
                    }
                } else {
                    $success[] = 'Image deleted successfully';
                }
            }
        }
    }
    
    if ($_POST['action'] === 'set_main_image') {
        $image_id = (int)($_POST['image_id'] ?? 0);
        
        if ($image_id > 0) {
            // Get image path
            $getImg = db()->prepare('SELECT image_path FROM property_images WHERE id=? AND property_id=?');
            $getImg->bind_param('ii', $image_id, $property_id);
            $getImg->execute();
            $img_data = $getImg->get_result()->fetch_assoc();
            
            if ($img_data) {
                // Update property main image
                $updateMain = db()->prepare('UPDATE properties SET image_main=? WHERE id=?');
                $updateMain->bind_param('si', $img_data['image_path'], $property_id);
                $updateMain->execute();
                
                // Update property data
                $property['image_main'] = $img_data['image_path'];
                $success[] = 'Main image updated successfully';
            }
        }
    }
    
    if ($_POST['action'] === 'delete_all_images') {
        // Get all images for this property
        $getAllImg = db()->prepare('SELECT id, image_path FROM property_images WHERE property_id=?');
        $getAllImg->bind_param('i', $property_id);
        $getAllImg->execute();
        $all_images = $getAllImg->get_result()->fetch_all(MYSQLI_ASSOC);
        
        $deleted_count = 0;
        foreach ($all_images as $img) {
            // Delete from database
            $delImg = db()->prepare('DELETE FROM property_images WHERE id=?');
            $delImg->bind_param('i', $img['id']);
            $delImg->execute();
            
            // Delete physical file
            $file_path = __DIR__ . '/../' . ltrim($img['image_path'], '/EstateHub/');
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $deleted_count++;
        }
        
        // Clear main image since all photos are deleted
        $clearMain = db()->prepare('UPDATE properties SET image_main=NULL WHERE id=?');
        $clearMain->bind_param('i', $property_id);
        $clearMain->execute();
        $property['image_main'] = null;
        
        // Clear existing images array
        $existing_images = [];
        
        $success[] = "All $deleted_count photos deleted successfully. Main image cleared.";
    }
    
    if ($_POST['action'] === 'clear_main_image') {
        // Clear the main image reference (for broken links)
        $clearMain = db()->prepare('UPDATE properties SET image_main=NULL WHERE id=?');
        $clearMain->bind_param('i', $property_id);
        $clearMain->execute();
        $property['image_main'] = null;
        
        $success[] = 'Main image reference cleared successfully';
    }
    
    if ($_POST['action'] === 'replace_main_image' || $_POST['action'] === 'upload_main_image') {
        $img = $_FILES['new_main_image'] ?? null;
        
        if ($img && ($img['error'] ?? 1) === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png']) && (int)$img['size'] <= 5*1024*1024) {
                $dir = __DIR__.'/../uploads/properties/';
                if (!is_dir($dir)) { mkdir($dir, 0777, true); }
                
                $new_name = uniqid('prop_', true) . '.' . $ext;
                $dest = $dir . $new_name;
                
                if (move_uploaded_file($img['tmp_name'], $dest)) {
                    $new_main_path = '/EstateHub/uploads/properties/' . $new_name;
                    
                    // Update property main image
                    $updateMain = db()->prepare('UPDATE properties SET image_main=? WHERE id=?');
                    $updateMain->bind_param('si', $new_main_path, $property_id);
                    $updateMain->execute();
                    
                    // Also add to gallery if not replacing
                    if ($_POST['action'] === 'upload_main_image') {
                        $addToGallery = db()->prepare('INSERT INTO property_images (property_id, image_path) VALUES (?, ?)');
                        $addToGallery->bind_param('is', $property_id, $new_main_path);
                        $addToGallery->execute();
                    }
                    
                    // Update property data
                    $property['image_main'] = $new_main_path;
                    
                    // Refresh existing images
                    $imgStmt->execute();
                    $existing_images = $imgStmt->get_result()->fetch_all(MYSQLI_ASSOC);
                    
                    $action_text = ($_POST['action'] === 'replace_main_image') ? 'replaced' : 'uploaded and set as main';
                    $success[] = "Main image $action_text successfully";
                } else {
                    $errors[] = 'Failed to upload image file';
                }
            } else {
                $errors[] = 'Invalid image file. Please use JPG, JPEG, or PNG format (max 5MB)';
            }
        } else {
            $errors[] = 'Please select a valid image file';
        }
    }
}
?>

<section class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold">Manage Property Photos</h1>
            <p class="text-slate-400 mt-1"><?php echo e($property['title']); ?></p>
        </div>
        <a href="/EstateHub/admin/property-edit.php?id=<?php echo $property_id; ?>" 
           class="px-4 py-2 bg-slate-600 hover:bg-slate-500 rounded-lg transition-colors">
            ← Back to Edit Property
        </a>
    </div>
    
    <?php if ($errors) { ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-600/20 border border-red-600/30 text-red-400">
            <?php echo e(implode(', ', $errors)); ?>
        </div>
    <?php } ?>
    
    <?php if ($success) { ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-600/20 border border-emerald-600/30 text-emerald-400">
            <?php echo e(implode(', ', $success)); ?>
        </div>
    <?php } ?>
    
    <!-- Current Main Image -->
    <div class="bg-slate-800/60 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Current Main Image</h2>
        <?php if ($property['image_main']) { ?>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <img src="<?php echo e($property['image_main']); ?>" alt="Main Image" class="w-32 h-32 object-cover rounded-lg">
                        <div class="absolute top-1 right-1 bg-emerald-600 text-white px-2 py-1 rounded text-xs font-semibold">
                            MAIN
                        </div>
                    </div>
                    <div>
                        <div class="text-sm text-slate-400">This image appears on property cards and listings</div>
                        <div class="text-xs text-slate-500 mt-1">Path: <?php echo e($property['image_main']); ?></div>
                        <div class="text-xs text-slate-500 mt-1">
                            <?php 
                            // Find the main image in gallery to get its ID
                            $main_image_id = null;
                            foreach ($existing_images as $img) {
                                if ($img['image_path'] === $property['image_main']) {
                                    $main_image_id = $img['id'];
                                    break;
                                }
                            }
                            ?>
                            <?php if ($main_image_id) { ?>
                                Image ID: <?php echo $main_image_id; ?> • <?php echo basename($property['image_main']); ?>
                            <?php } else { ?>
                                <?php echo basename($property['image_main']); ?> (Not in gallery)
                            <?php } ?>
                        </div>
                    </div>
                </div>
                
                <!-- Main Image Actions -->
                <div class="flex flex-col gap-2">
                    <?php if ($main_image_id) { ?>
                        <!-- Delete Main Image (if it exists in gallery) -->
                        <form method="post" class="inline" onsubmit="return confirm('Delete the main image? A new main image will be automatically selected if other photos exist.')">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                            <input type="hidden" name="action" value="delete_image" />
                            <input type="hidden" name="image_id" value="<?php echo $main_image_id; ?>" />
                            <button type="submit" 
                                    class="px-3 py-1 bg-red-600 hover:bg-red-500 rounded text-xs font-medium transition-colors flex items-center gap-1"
                                    title="Delete main image">
                                🗑️ Delete Main Image
                            </button>
                        </form>
                    <?php } else { ?>
                        <!-- Clear Main Image Reference (if main image file doesn't exist in gallery) -->
                        <form method="post" class="inline" onsubmit="return confirm('Clear the main image reference? This will remove the broken image link.')">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                            <input type="hidden" name="action" value="clear_main_image" />
                            <button type="submit" 
                                    class="px-3 py-1 bg-yellow-600 hover:bg-yellow-500 rounded text-xs font-medium transition-colors flex items-center gap-1"
                                    title="Clear broken main image reference">
                                🔧 Clear Reference
                            </button>
                        </form>
                    <?php } ?>
                    
                    <!-- Upload New Main Image -->
                    <form method="post" enctype="multipart/form-data" class="inline">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                        <input type="hidden" name="action" value="replace_main_image" />
                        <div class="flex items-center gap-2">
                            <input type="file" name="new_main_image" accept="image/jpeg,image/jpg,image/png" 
                                   class="hidden" id="mainImageUpload" onchange="this.form.submit()">
                            <label for="mainImageUpload" 
                                   class="px-3 py-1 bg-indigo-600 hover:bg-indigo-500 rounded text-xs font-medium transition-colors cursor-pointer flex items-center gap-1"
                                   title="Replace main image">
                                📷 Replace Main
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        <?php } else { ?>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-32 h-32 bg-slate-700 rounded-lg flex items-center justify-center">
                        <span class="text-4xl opacity-50">📷</span>
                    </div>
                    <div>
                        <div class="text-slate-400 font-medium">No main image set</div>
                        <div class="text-sm text-slate-500 mt-1">Upload photos and set one as the main image</div>
                    </div>
                </div>
                
                <!-- Upload Main Image When None Exists -->
                <div>
                    <form method="post" enctype="multipart/form-data" class="inline">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                        <input type="hidden" name="action" value="upload_main_image" />
                        <div class="flex items-center gap-2">
                            <input type="file" name="new_main_image" accept="image/jpeg,image/jpg,image/png" 
                                   class="hidden" id="uploadMainImage" onchange="this.form.submit()">
                            <label for="uploadMainImage" 
                                   class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg font-medium transition-colors cursor-pointer flex items-center gap-2"
                                   title="Upload main image">
                                📷 Upload Main Image
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
    
    <!-- Upload New Photos -->
    <div class="bg-slate-800/60 rounded-lg p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Upload New Photos</h2>
        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
            <input type="hidden" name="action" value="upload_photos" />
            
            <div>
                <label class="block text-sm font-medium mb-2">Select Images</label>
                <input type="file" name="new_images[]" multiple accept="image/jpeg,image/jpg,image/png" 
                       class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none">
                <div class="text-xs text-slate-400 mt-2">
                    • Supported formats: JPG, JPEG, PNG<br>
                    • Maximum file size: 5MB per image<br>
                    • You can select multiple images at once
                </div>
            </div>
            
            <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-lg font-semibold transition-colors">
                Upload Photos
            </button>
        </form>
    </div>
    
    <!-- Existing Photos Gallery -->
    <div class="bg-slate-800/60 rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">Property Photo Gallery (<?php echo count($existing_images); ?> images)</h2>
        
        <?php if (empty($existing_images)) { ?>
            <div class="text-center py-12 text-slate-400">
                <div class="text-4xl mb-4">📷</div>
                <div class="text-lg mb-2">No additional photos uploaded</div>
                <div class="text-sm">Upload some photos to create a gallery for this property</div>
            </div>
        <?php } else { ?>
            <!-- Bulk Actions -->
            <div class="flex justify-between items-center mb-4">
                <div class="text-sm text-slate-400">
                    Manage all <?php echo count($existing_images); ?> photos
                </div>
                <form method="post" class="inline" onsubmit="return confirm('Delete ALL photos? This will also clear the main image. This cannot be undone!')">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                    <input type="hidden" name="action" value="delete_all_images" />
                    <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-500 rounded text-xs font-medium transition-colors">
                        🗑️ Delete All Photos
                    </button>
                </form>
            </div>
            
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($existing_images as $img) { ?>
                    <div class="relative group">
                        <div class="aspect-square rounded-lg overflow-hidden bg-slate-700">
                            <img src="<?php echo e($img['image_path']); ?>" alt="Property Image" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        
                        <!-- Main Image Indicator -->
                        <?php if ($img['image_path'] === $property['image_main']) { ?>
                            <div class="absolute top-2 left-2 bg-emerald-600 text-white px-2 py-1 rounded text-xs font-semibold">
                                MAIN
                            </div>
                        <?php } ?>
                        
                        <!-- Image Actions -->
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                            <div class="flex gap-2">
                                <!-- Set as Main Image -->
                                <?php if ($img['image_path'] !== $property['image_main']) { ?>
                                    <form method="post" class="inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                                        <input type="hidden" name="action" value="set_main_image" />
                                        <input type="hidden" name="image_id" value="<?php echo $img['id']; ?>" />
                                        <button type="submit" 
                                                class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 rounded text-xs font-medium transition-colors"
                                                title="Set as main image">
                                            Main
                                        </button>
                                    </form>
                                <?php } ?>
                                
                                <!-- Delete Image -->
                                <form method="post" class="inline" onsubmit="return confirm('Delete this image?<?php echo ($img['image_path'] === $property['image_main']) ? ' This is the main image and will be cleared.' : ''; ?>')">
                                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                                    <input type="hidden" name="action" value="delete_image" />
                                    <input type="hidden" name="image_id" value="<?php echo $img['id']; ?>" />
                                    <button type="submit" 
                                            class="px-3 py-1 bg-red-600 hover:bg-red-500 rounded text-xs font-medium transition-colors"
                                            title="Delete image">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Image Info -->
                        <div class="mt-2 text-xs text-slate-400 truncate">
                            ID: <?php echo $img['id']; ?> • <?php echo basename($img['image_path']); ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            
            <div class="mt-6 p-4 bg-slate-900/50 rounded-lg">
                <h3 class="font-semibold mb-2">Photo Management Tips:</h3>
                <ul class="text-sm text-slate-300 space-y-1">
                    <li>• <strong>Main Image:</strong> The main image appears on property cards and listings - manage it from the "Current Main Image" section above</li>
                    <li>• <strong>Set Main:</strong> Click "Main" on any gallery image to make it the new main image</li>
                    <li>• <strong>Delete Main:</strong> Use the delete button in the "Current Main Image" section, or delete from gallery</li>
                    <li>• <strong>Replace Main:</strong> Upload a new image to replace the current main image directly</li>
                    <li>• <strong>Auto-Management:</strong> When you delete the main image, the system automatically selects a new one from remaining photos</li>
                    <li>• <strong>Gallery Order:</strong> Images are displayed in upload order</li>
                    <li>• <strong>Best Practices:</strong> Upload high-quality images showing different angles and features</li>
                </ul>
            </div>
        <?php } ?>
    </div>
</section>

<?php require_once __DIR__.'/../includes/footer.php'; ?>