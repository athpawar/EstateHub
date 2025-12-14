<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[]='Invalid request'; }
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($name === '' || mb_strlen($name) < 3) $errors[]='Invalid name';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[]='Invalid email';
    if ($password === '' || !preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[^\w]).{8,}$/', $password)) $errors[]='Weak password';
    if ($password !== $confirm) $errors[]='Passwords mismatch';
    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();
        if ($exists) { $errors[]='Email exists'; }
    }
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'customer';
        $stmt = db()->prepare('INSERT INTO users(name,email,password_hash,phone,role) VALUES (?,?,?,?,?)');
        $stmt->bind_param('sssss',$name,$email,$hash,$phone,$role);
        $stmt->execute();
        header('Location: /EstateHub/login.php');
        exit;
    }
}
?>
<section class="max-w-md mx-auto px-4 py-12">
  <h1 class="text-3xl font-bold mb-6">Register</h1>
  <?php if ($errors) { ?>
    <div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$errors)); ?></div>
  <?php } ?>
  <form method="post" class="space-y-3 bg-slate-800/60 p-4 rounded-xl">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
    <input name="name" placeholder="Name" class="w-full px-3 py-2 rounded bg-slate-700" required />
    <input name="email" placeholder="Email" class="w-full px-3 py-2 rounded bg-slate-700" required />
    <input name="phone" placeholder="Phone" class="w-full px-3 py-2 rounded bg-slate-700" />
    <input type="password" name="password" placeholder="Password" class="w-full px-3 py-2 rounded bg-slate-700" required />
    <input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full px-3 py-2 rounded bg-slate-700" required />
    <button class="w-full px-4 py-2 rounded bg-indigo-600">Create account</button>
  </form>
</section>
<?php require_once __DIR__.'/includes/footer.php'; ?>
