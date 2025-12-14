<?php require_once __DIR__.'/includes/header.php'; require_once __DIR__.'/includes/auth.php'; require_login(); ?>
<?php
$pid = (int)($_GET['property_id'] ?? 0);
$stmt = db()->prepare('SELECT id,title,main_price,token_amount,image_main,city,property_type FROM properties WHERE id=? AND status="for_sale"');
$stmt->bind_param('i',$pid);
$stmt->execute();
$prop = $stmt->get_result()->fetch_assoc();
if (!$prop) { http_response_code(404); echo '<div class="max-w-7xl mx-auto px-4 py-20">Property not found or not available</div>'; require_once __DIR__.'/includes/footer.php'; exit; }

// Check if user already has a successful token payment for this property
$checkStmt = db()->prepare('SELECT id FROM token_payments WHERE user_id=? AND property_id=? AND status="success"');
$checkStmt->bind_param('ii', $_SESSION['user_id'], $pid);
$checkStmt->execute();
$existingPayment = $checkStmt->get_result()->fetch_assoc();

if ($existingPayment) {
    header('Location: /EstateHub/user/dashboard.php');
    exit;
}

$token = compute_token_amount($prop);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[]='Invalid request'; }
    $method = $_POST['method'] ?? '';
    $cardNumber = $_POST['card_number'] ?? '';
    $upiId = $_POST['upi_id'] ?? '';
    
    if ($method === '') $errors[]='Please select a payment method';
    
    if ($method === 'card') {
        if ($cardNumber === '' || strlen($cardNumber) < 16) {
            $errors[] = 'Please enter a valid card number';
        }
    } elseif ($method === 'upi') {
        if ($upiId === '' || !filter_var($upiId, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid UPI ID';
        }
    }
    
    if (!$errors) {
        // Simulate payment processing delay
        sleep(1);
        
        $ref = 'TKN'.strtoupper(bin2hex(random_bytes(6)));
        $st = 'success';
        $stmt = db()->prepare('INSERT INTO token_payments(user_id,property_id,token_amount,status,payment_reference) VALUES (?,?,?,?,?)');
        $stmt->bind_param('iidss', $_SESSION['user_id'], $pid, $token, $st, $ref);
        $stmt->execute();
        header('Location: /EstateHub/payment-success.php?ref='.$ref);
        exit;
    }
}
?>
<section class="max-w-2xl mx-auto px-4 py-12">
  <div class="bg-slate-800/60 rounded-2xl p-8">
    <h1 class="text-3xl font-bold mb-6">Reserve Property with Token Payment</h1>
    
    <!-- Property Details -->
    <div class="bg-slate-900/50 rounded-lg p-4 mb-6">
      <div class="flex gap-4">
        <img src="<?php echo e($prop['image_main']); ?>" alt="Property" class="w-20 h-20 object-cover rounded-lg">
        <div class="flex-1">
          <h3 class="font-bold text-lg"><?php echo e($prop['title']); ?></h3>
          <div class="text-slate-400 text-sm">📍 <?php echo e($prop['city']); ?> • <?php echo ucfirst($prop['property_type']); ?></div>
          <div class="mt-2">
            <div class="text-sm text-slate-400">Total Price: ₹<?php echo number_format($prop['main_price'], 2); ?></div>
            <div class="text-lg font-bold text-emerald-400">Token Amount: ₹<?php echo number_format($token,2); ?></div>
          </div>
        </div>
      </div>
    </div>
    
    <?php if ($errors) { ?>
      <div class="mb-6 px-4 py-3 rounded-lg bg-red-600/20 border border-red-600/30 text-red-400">
        <?php echo e(implode(', ',$errors)); ?>
      </div>
    <?php } ?>
    
    <form method="post" class="space-y-6" id="paymentForm">
      <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
      
      <div>
        <label class="block text-sm font-medium mb-3">Select Payment Method</label>
        <div class="space-y-3">
          <label class="flex items-center gap-3 p-4 border border-slate-600 rounded-lg hover:border-indigo-500 cursor-pointer">
            <input type="radio" name="method" value="card" class="text-indigo-600" onchange="togglePaymentFields()">
            <div class="flex items-center gap-2">
              <span class="text-xl">💳</span>
              <div>
                <div class="font-medium">Credit/Debit Card</div>
                <div class="text-sm text-slate-400">Visa, Mastercard, RuPay</div>
              </div>
            </div>
          </label>
          <label class="flex items-center gap-3 p-4 border border-slate-600 rounded-lg hover:border-indigo-500 cursor-pointer">
            <input type="radio" name="method" value="upi" class="text-indigo-600" onchange="togglePaymentFields()">
            <div class="flex items-center gap-2">
              <span class="text-xl">📱</span>
              <div>
                <div class="font-medium">UPI Payment</div>
                <div class="text-sm text-slate-400">PhonePe, GPay, Paytm</div>
              </div>
            </div>
          </label>
        </div>
      </div>
      
      <!-- Card Payment Fields -->
      <div id="cardFields" class="space-y-4" style="display: none;">
        <div>
          <label class="block text-sm font-medium mb-2">Card Number</label>
          <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" 
                 class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none"
                 oninput="formatCardNumber(this)">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-2">Expiry Date</label>
            <input type="text" placeholder="MM/YY" maxlength="5" 
                   class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none"
                   oninput="formatExpiry(this)">
          </div>
          <div>
            <label class="block text-sm font-medium mb-2">CVV</label>
            <input type="text" placeholder="123" maxlength="3" 
                   class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none">
          </div>
        </div>
      </div>
      
      <!-- UPI Payment Fields -->
      <div id="upiFields" class="space-y-4" style="display: none;">
        <div>
          <label class="block text-sm font-medium mb-2">UPI ID</label>
          <input type="text" name="upi_id" placeholder="yourname@paytm" 
                 class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none">
        </div>
      </div>
      
      <div class="bg-yellow-600/20 border border-yellow-600/30 rounded-lg p-4">
        <div class="flex items-start gap-3">
          <span class="text-yellow-400 text-xl">ℹ️</span>
          <div class="text-sm">
            <div class="font-medium text-yellow-400 mb-1">Token Payment Information</div>
            <div class="text-slate-300">This token payment reserves the property for you. You can complete the full purchase from your dashboard after this payment is successful.</div>
          </div>
        </div>
      </div>
      
      <button type="submit" class="w-full px-6 py-4 bg-emerald-600 hover:bg-emerald-500 rounded-lg font-semibold text-lg transition-colors" id="payButton">
        Pay Token Amount - ₹<?php echo number_format($token,2); ?>
      </button>
    </form>
  </div>
</section>

<script>
function togglePaymentFields() {
    const method = document.querySelector('input[name="method"]:checked')?.value;
    const cardFields = document.getElementById('cardFields');
    const upiFields = document.getElementById('upiFields');
    
    cardFields.style.display = method === 'card' ? 'block' : 'none';
    upiFields.style.display = method === 'upi' ? 'block' : 'none';
}

function formatCardNumber(input) {
    let value = input.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    input.value = formattedValue;
}

function formatExpiry(input) {
    let value = input.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    input.value = value;
}

document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const button = document.getElementById('payButton');
    button.innerHTML = 'Processing Payment... ⏳';
    button.disabled = true;
});
</script>
<?php require_once __DIR__.'/includes/footer.php'; ?>
