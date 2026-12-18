<?php
require 'includes/db.php'; require 'includes/functions.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare('SELECT id,full_name,email,password_hash,role FROM users WHERE email=?');
  $stmt->execute([trim($_POST['email'] ?? '')]); $user=$stmt->fetch();
  if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
    session_regenerate_id(true);
    unset($user['password_hash']); $_SESSION['user']=$user;
    header('Location: dashboard.php'); exit;
  } else $error='Email or password is incorrect.';
}
$pageTitle='Log in'; require 'includes/header.php';
?>
<section class="form-wrap"><form class="panel" method="post"><h1>Welcome back</h1><p class="muted">Log in to continue to RentConnect.</p>
<?php if(isset($_GET['registered'])): ?><p class="success">Account created. You can now log in.</p><?php endif; ?>
<?php if($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label>
<button class="button full">Log in</button><p class="muted">New here? <a href="register.php">Create an account</a></p></form></section>
<?php require 'includes/footer.php'; ?>
