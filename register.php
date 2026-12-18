<?php
require 'includes/db.php'; require 'includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['full_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $role = $_POST['role'] ?? 'tenant';
  $password = $_POST['password'] ?? '';
  if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || !in_array($role, ['tenant','landlord'], true)) {
    $error = 'Enter a name, valid email, password of at least 8 characters, and valid account type.';
  } else {
    try {
      $stmt = $pdo->prepare('INSERT INTO users(full_name,email,phone,password_hash,role) VALUES(?,?,?,?,?)');
      $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$role]);
      header('Location: login.php?registered=1'); exit;
    } catch (PDOException $ex) { $error = 'That email may already be registered.'; }
  }
}
$pageTitle='Create account'; require 'includes/header.php';
?>
<section class="form-wrap"><form class="panel" method="post">
<h1>Create your account</h1><p class="muted">Join RentConnect as a tenant or landlord.</p>
<?php if($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<label>Full name<input name="full_name" required></label>
<label>Email<input type="email" name="email" required></label>
<label>Phone number<input name="phone"></label>
<label>Account type<select name="role"><option value="tenant">Tenant</option><option value="landlord">Landlord</option></select></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<button class="button full">Create account</button><p class="muted">Already registered? <a href="login.php">Log in</a></p>
</form></section>
<?php require 'includes/footer.php'; ?>
