<?php 
require_once __DIR__.'/includes/header.php'; 
require_once __DIR__.'/includes/auth.php'; 
require_login();

$purchase_id = (int)($_GET['purchase_id'] ?? 0);

// Get purchase details
$stmt = db()->prepare('SELECT pp.*, p.title, p.city, p.image_main, u.name as buyer_name FROM property_purchases pp JOIN properties p ON p.id = pp.property_id JOIN users u ON u.id = pp.user_id WHERE pp.id = ? AND pp.user_id = ?');
$stmt->bind_param('ii', $purchase_id, $_SESSION['user_id']);
$stmt->execute();
$purchase = $stmt->get_result()->fetch_assoc();

if (!$purchase) {
    header('Location: /EstateHub/user/dashboard.php');
    exit;
}
?>

<section class="max-w-4xl mx-auto px-4 py-10">
    <div class="text-center mb-8">
        <div class="w-20 h-20 mx-auto mb-4 bg-emerald-600 rounded-full flex items-center justify-center">
            <span class="text-3xl">🎉</span>
        </div>
        <h1 class="text-4xl font-bold mb-4">Congratulations!</h1>
        <p class="text-xl text-slate-300">Your property purchase has been completed successfully</p>
    </div>
    
    <div class="bg-slate-800/60 rounded-2xl p-8 mb-8">
        <h2 class="text-2xl font-bold mb-6">Purchase Details</h2>
        
        <div class="grid md:grid-cols-2 gap-8">
            <div>
                <img src="<?php echo e($purchase['image_main']); ?>" alt="Property" class="w-full h-48 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold"><?php echo e($purchase['title']); ?></h3>
                <div class="flex items-center gap-2 text-slate-300 mt-2">
                    <span>📍</span>
                    <span><?php echo e($purchase['city']); ?></span>
                </div>
            </div>
            
            <div class="space-y-4">
                <div class="bg-slate-900/50 rounded-lg p-4">
                    <div class="text-sm text-slate-400 mb-1">Purchase ID</div>
                    <div class="font-mono text-lg">#<?php echo str_pad($purchase['id'], 6, '0', STR_PAD_LEFT); ?></div>
                </div>
                
                <div class="bg-slate-900/50 rounded-lg p-4">
                    <div class="text-sm text-slate-400 mb-1">Purchase Amount</div>
                    <div class="text-2xl font-bold text-emerald-400">₹<?php echo number_format($purchase['purchase_price'], 2); ?></div>
                </div>
                
                <div class="bg-slate-900/50 rounded-lg p-4">
                    <div class="text-sm text-slate-400 mb-1">Purchase Date</div>
                    <div class="font-semibold"><?php echo date('F j, Y g:i A', strtotime($purchase['purchase_date'])); ?></div>
                </div>
                
                <div class="bg-slate-900/50 rounded-lg p-4">
                    <div class="text-sm text-slate-400 mb-1">Buyer Name</div>
                    <div class="font-semibold"><?php echo e($purchase['buyer_name']); ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-indigo-600/20 border border-indigo-600/30 rounded-lg p-6 mb-8">
        <h3 class="text-lg font-bold mb-3">🏠 What's Next?</h3>
        <div class="space-y-2 text-sm text-slate-300">
            <div>• Our team will contact you within 24 hours to complete the documentation</div>
            <div>• Property registration and legal formalities will be handled by our experts</div>
            <div>• You will receive all property documents via email and courier</div>
            <div>• Keys will be handed over after final documentation is complete</div>
        </div>
    </div>
    
    <div class="flex flex-wrap gap-4 justify-center">
        <a href="/EstateHub/user/dashboard.php" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-lg font-semibold transition-colors">
            View My Properties
        </a>
        <a href="/EstateHub/properties.php" class="px-6 py-3 bg-slate-600 hover:bg-slate-500 rounded-lg font-semibold transition-colors">
            Browse More Properties
        </a>
        <a href="/EstateHub/contact.php" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-500 rounded-lg font-semibold transition-colors">
            Contact Support
        </a>
    </div>
</section>

<?php require_once __DIR__.'/includes/footer.php'; ?>