<?php 
require_once __DIR__.'/includes/header.php'; 
require_once __DIR__.'/includes/auth.php'; 
require_login();

$token_payment_id = (int)($_GET['token_id'] ?? 0);
$errors = [];

// Get token payment details
$stmt = db()->prepare('SELECT tp.*, p.* FROM token_payments tp JOIN properties p ON p.id = tp.property_id WHERE tp.id = ? AND tp.user_id = ? AND tp.status = "success"');
$stmt->bind_param('ii', $token_payment_id, $_SESSION['user_id']);
$stmt->execute();
$payment_data = $stmt->get_result()->fetch_assoc();

if (!$payment_data) {
    header('Location: /EstateHub/user/dashboard.php');
    exit;
}

// Check if property is already purchased
$check_stmt = db()->prepare('SELECT id FROM property_purchases WHERE property_id = ? AND status = "completed"');
$check_stmt->bind_param('i', $payment_data['property_id']);
$check_stmt->execute();
$already_purchased = $check_stmt->get_result()->fetch_assoc();

if ($already_purchased) {
    $errors[] = 'This property has already been purchased.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$errors) {
    if (!verify_csrf()) { $errors[] = 'Invalid request'; }
    
    $payment_method = $_POST['payment_method'] ?? '';
    $full_payment = $_POST['confirm_purchase'] ?? '';
    
    if ($payment_method === '' || $full_payment !== 'yes') {
        $errors[] = 'Please confirm your purchase and select a payment method.';
    }
    
    if (!$errors) {
        // Start transaction
        db()->autocommit(false);
        
        try {
            // Record the property purchase
            $purchase_stmt = db()->prepare('INSERT INTO property_purchases (user_id, property_id, token_payment_id, purchase_price) VALUES (?, ?, ?, ?)');
            $purchase_stmt->bind_param('iiid', $_SESSION['user_id'], $payment_data['property_id'], $token_payment_id, $payment_data['main_price']);
            $purchase_stmt->execute();
            
            // Update property status to sold
            $update_stmt = db()->prepare('UPDATE properties SET status = "sold" WHERE id = ?');
            $update_stmt->bind_param('i', $payment_data['property_id']);
            $update_stmt->execute();
            
            // Commit transaction
            db()->commit();
            db()->autocommit(true);
            
            // Redirect to success page
            header('Location: /EstateHub/purchase-success.php?purchase_id=' . db()->insert_id);
            exit;
            
        } catch (Exception $e) {
            // Rollback on error
            db()->rollback();
            db()->autocommit(true);
            $errors[] = 'Purchase failed. Please try again.';
        }
    }
}

$remaining_amount = $payment_data['main_price'] - $payment_data['token_amount'];
?>

<section class="max-w-4xl mx-auto px-4 py-10">
    <div class="bg-slate-800/60 rounded-2xl p-8">
        <h1 class="text-3xl font-bold mb-6">Complete Property Purchase</h1>
        
        <?php if($errors){ ?>
            <div class="mb-6 px-4 py-3 rounded-lg bg-red-600/20 border border-red-600/30 text-red-400">
                <?php echo e(implode(', ', $errors)); ?>
            </div>
        <?php } ?>
        
        <!-- Property Details -->
        <div class="grid md:grid-cols-2 gap-8 mb-8">
            <div>
                <img src="<?php echo e($payment_data['image_main']); ?>" alt="Property" class="w-full h-64 object-cover rounded-lg">
            </div>
            <div class="space-y-4">
                <h2 class="text-2xl font-bold"><?php echo e($payment_data['title']); ?></h2>
                <div class="flex items-center gap-2 text-slate-300">
                    <span>📍</span>
                    <span><?php echo e($payment_data['address']); ?>, <?php echo e($payment_data['city']); ?></span>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-slate-400">Type:</span> <?php echo e(ucfirst($payment_data['property_type'])); ?></div>
                    <div><span class="text-slate-400">Bedrooms:</span> <?php echo $payment_data['bedrooms']; ?></div>
                    <div><span class="text-slate-400">Bathrooms:</span> <?php echo $payment_data['bathrooms']; ?></div>
                    <div><span class="text-slate-400">Area:</span> <?php echo number_format($payment_data['area_sqft']); ?> sqft</div>
                </div>
            </div>
        </div>
        
        <!-- Payment Summary -->
        <div class="bg-slate-900/50 rounded-lg p-6 mb-8">
            <h3 class="text-xl font-bold mb-4">Payment Summary</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span>Total Property Price:</span>
                    <span class="font-semibold">₹<?php echo number_format($payment_data['main_price'], 2); ?></span>
                </div>
                <div class="flex justify-between text-emerald-400">
                    <span>Token Amount Paid:</span>
                    <span class="font-semibold">- ₹<?php echo number_format($payment_data['token_amount'], 2); ?></span>
                </div>
                <hr class="border-slate-700">
                <div class="flex justify-between text-xl font-bold">
                    <span>Remaining Amount:</span>
                    <span class="text-indigo-400">₹<?php echo number_format($remaining_amount, 2); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Purchase Form -->
        <form method="post" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
            
            <div>
                <label class="block text-sm font-medium mb-3">Select Payment Method</label>
                <div class="grid sm:grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 p-4 border border-slate-600 rounded-lg hover:border-indigo-500 cursor-pointer">
                        <input type="radio" name="payment_method" value="bank_transfer" class="text-indigo-600">
                        <div>
                            <div class="font-medium">Bank Transfer</div>
                            <div class="text-sm text-slate-400">Direct bank transfer</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-4 border border-slate-600 rounded-lg hover:border-indigo-500 cursor-pointer">
                        <input type="radio" name="payment_method" value="home_loan" class="text-indigo-600">
                        <div>
                            <div class="font-medium">Home Loan</div>
                            <div class="text-sm text-slate-400">Financed purchase</div>
                        </div>
                    </label>
                </div>
            </div>
            
            <div class="bg-yellow-600/20 border border-yellow-600/30 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <span class="text-yellow-400 text-xl">⚠️</span>
                    <div class="text-sm">
                        <div class="font-medium text-yellow-400 mb-1">Important Notice</div>
                        <div class="text-slate-300">By completing this purchase, you agree to pay the remaining amount of ₹<?php echo number_format($remaining_amount, 2); ?>. This action cannot be undone and the property will be marked as sold.</div>
                    </div>
                </div>
            </div>
            
            <div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="confirm_purchase" value="yes" class="text-indigo-600" required>
                    <span class="text-sm">I confirm that I want to purchase this property and agree to pay the remaining amount.</span>
                </label>
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-emerald-600 hover:bg-emerald-500 rounded-lg font-semibold transition-colors">
                    Complete Purchase - ₹<?php echo number_format($remaining_amount, 2); ?>
                </button>
                <a href="/EstateHub/user/dashboard.php" class="px-6 py-3 bg-slate-600 hover:bg-slate-500 rounded-lg font-semibold transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>

<?php require_once __DIR__.'/includes/footer.php'; ?>