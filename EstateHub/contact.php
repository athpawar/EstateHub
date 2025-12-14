<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[] = 'Invalid request'; }
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($subject === '') $errors[] = 'Subject is required';
    if ($message === '') $errors[] = 'Message is required';
    
    if (!$errors) {
        // Save message to database
        $stmt = db()->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
        
        if ($stmt->execute()) {
            $success = true;
            // Clear form data after successful submission
            $_POST = [];
        } else {
            $errors[] = 'Failed to send message. Please try again.';
        }
    }
}
?>

<section class="relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-indigo-900 to-purple-900"></div>
  <div class="relative max-w-7xl mx-auto px-4 py-24">
    <div class="text-center space-y-6">
      <h1 class="text-5xl font-extrabold leading-tight">Contact Us</h1>
      <p class="text-xl text-slate-300 max-w-3xl mx-auto">Get in touch with our team. We're here to help you with all your real estate needs.</p>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16">
  <div class="grid lg:grid-cols-2 gap-12">
    <!-- Contact Form -->
    <div class="space-y-6">
      <h2 class="text-3xl font-bold">Send us a Message</h2>
      
      <?php if ($success) { ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-600/20 border border-emerald-600/30 text-emerald-400">
          <div class="flex items-center gap-2">
            <span>✅</span>
            <span>Thank you for your message! We'll get back to you within 24 hours.</span>
          </div>
        </div>
      <?php } ?>
      
      <?php if ($errors) { ?>
        <div class="mb-6 px-4 py-3 rounded-lg bg-red-600/20 border border-red-600/30 text-red-400">
          <?php echo e(implode(', ', $errors)); ?>
        </div>
      <?php } ?>
      
      <form method="post" class="space-y-4 bg-slate-800/60 p-6 rounded-xl">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
        
        <div class="grid sm:grid-cols-2 gap-4">
          <input name="name" value="<?php echo e($_POST['name'] ?? ''); ?>" placeholder="Your Name" class="px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none" required />
          <input name="email" type="email" value="<?php echo e($_POST['email'] ?? ''); ?>" placeholder="Your Email" class="px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none" required />
        </div>
        
        <div class="grid sm:grid-cols-2 gap-4">
          <input name="phone" value="<?php echo e($_POST['phone'] ?? ''); ?>" placeholder="Phone Number (Optional)" class="px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none" />
          <select name="subject" class="px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none" required>
            <option value="">Select Subject</option>
            <option value="general" <?php echo ($_POST['subject'] ?? '') === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
            <option value="property" <?php echo ($_POST['subject'] ?? '') === 'property' ? 'selected' : ''; ?>>Property Information</option>
            <option value="support" <?php echo ($_POST['subject'] ?? '') === 'support' ? 'selected' : ''; ?>>Technical Support</option>
            <option value="partnership" <?php echo ($_POST['subject'] ?? '') === 'partnership' ? 'selected' : ''; ?>>Partnership</option>
            <option value="other" <?php echo ($_POST['subject'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
          </select>
        </div>
        
        <textarea name="message" rows="6" placeholder="Your Message" class="w-full px-4 py-3 rounded-lg bg-slate-700 border border-slate-600 focus:border-indigo-500 focus:outline-none resize-none" required><?php echo e($_POST['message'] ?? ''); ?></textarea>
        
        <button type="submit" class="w-full px-6 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 hover:scale-105 transition font-semibold">Send Message</button>
      </form>
    </div>
    
    <!-- Contact Information -->
    <div class="space-y-8">
      <h2 class="text-3xl font-bold">Get in Touch</h2>
      
      <div class="space-y-6">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-lg bg-indigo-600/20 flex items-center justify-center flex-shrink-0">
            <span class="text-xl">📍</span>
          </div>
          <div>
            <h3 class="font-semibold mb-1">Office Address</h3>
            <p class="text-slate-300">Opp. Of DMART<br>Nanded, Maharashtra 431605<br>India</p>
          </div>
        </div>
        
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-lg bg-emerald-600/20 flex items-center justify-center flex-shrink-0">
            <span class="text-xl">📞</span>
          </div>
          <div>
            <h3 class="font-semibold mb-1">Phone Numbers</h3>
            <p class="text-slate-300">Sales: +91 98343 33400<br>Support: +91 98765 43211<br>Office: +91 22 1234 5678</p>
          </div>
        </div>
        
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-lg bg-fuchsia-600/20 flex items-center justify-center flex-shrink-0">
            <span class="text-xl">✉️</span>
          </div>
          <div>
            <h3 class="font-semibold mb-1">Email Addresses</h3>
            <p class="text-slate-300">General: info@estatehub.com<br>Sales: sales@estatehub.com<br>Support: support@estatehub.com</p>
          </div>
        </div>
        
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-lg bg-purple-600/20 flex items-center justify-center flex-shrink-0">
            <span class="text-xl">🕒</span>
          </div>
          <div>
            <h3 class="font-semibold mb-1">Business Hours</h3>
            <p class="text-slate-300">Monday - Friday: 9:00 AM - 7:00 PM<br>Saturday: 10:00 AM - 5:00 PM<br>Sunday: Closed</p>
          </div>
        </div>
      </div>
      
      <div class="bg-slate-800/60 rounded-xl p-6">
        <h3 class="font-semibold mb-4">Quick Links</h3>
        <div class="space-y-2">
          <a href="/EstateHub/properties.php" class="block text-slate-300 hover:text-indigo-400 transition">Browse Properties</a>
          <a href="/EstateHub/about.php" class="block text-slate-300 hover:text-indigo-400 transition">About Us</a>
          <?php if (!is_logged_in()) { ?>
            <a href="/EstateHub/register.php" class="block text-slate-300 hover:text-indigo-400 transition">Create Account</a>
            <a href="/EstateHub/login.php" class="block text-slate-300 hover:text-indigo-400 transition">Login</a>
          <?php } else { ?>
            <?php if (($_SESSION['role'] ?? '') === 'admin') { ?>
              <a href="/EstateHub/admin/index.php" class="block text-slate-300 hover:text-indigo-400 transition">Admin Dashboard</a>
            <?php } else { ?>
              <a href="/EstateHub/user/dashboard.php" class="block text-slate-300 hover:text-indigo-400 transition">My Dashboard</a>
            <?php } ?>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
  
  <!-- FAQ Section -->
  <div class="mt-16 pt-16 border-t border-slate-800">
    <h2 class="text-3xl font-bold mb-8 text-center">Frequently Asked Questions</h2>
    <div class="grid md:grid-cols-2 gap-8">
      <div class="space-y-6">
        <div>
          <h4 class="font-semibold mb-2">How does the token system work?</h4>
          <p class="text-slate-300 text-sm">Our token system allows you to reserve properties by paying a small token amount. This secures your interest in the property while you complete the full purchase process.</p>
        </div>
        <div>
          <h4 class="font-semibold mb-2">Are the property prices accurate?</h4>
          <p class="text-slate-300 text-sm">Yes, all property prices are regularly updated and verified. However, final prices may be subject to negotiation with the property owner.</p>
        </div>
        <div>
          <h4 class="font-semibold mb-2">Can I schedule property visits?</h4>
          <p class="text-slate-300 text-sm">Absolutely! Contact us through this form or call our sales team to schedule property visits at your convenience.</p>
        </div>
      </div>
      <div class="space-y-6">
        <div>
          <h4 class="font-semibold mb-2">Do you provide home loans assistance?</h4>
          <p class="text-slate-300 text-sm">Yes, we work with leading banks and financial institutions to help you secure the best home loan deals for your property purchase.</p>
        </div>
        <div>
          <h4 class="font-semibold mb-2">What documents do I need?</h4>
          <p class="text-slate-300 text-sm">Required documents vary by property type and transaction. Our team will provide you with a complete checklist once you express interest in a property.</p>
        </div>
        <div>
          <h4 class="font-semibold mb-2">Is my personal information secure?</h4>
          <p class="text-slate-300 text-sm">Yes, we use industry-standard security measures to protect your personal and financial information. Your privacy is our top priority.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__.'/includes/footer.php'; ?>