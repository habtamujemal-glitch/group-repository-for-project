<?php
require 'includes/db.php'; require 'includes/functions.php';
$id=(int)($_GET['id'] ?? 0);
$stmt=$pdo->prepare("SELECT p.*,u.full_name AS landlord_name,u.phone AS landlord_phone FROM properties p JOIN users u ON p.landlord_id=u.id WHERE p.id=? AND p.status='available'");
$stmt->execute([$id]); $p=$stmt->fetch();
if(!$p){ http_response_code(404); exit('Property not found.'); }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  require_login();
  if(current_user()['role']!=='tenant') $error='Only tenant accounts can send rental requests.';
  elseif((int)current_user()['id']===(int)$p['landlord_id']) $error='You cannot request your own property.';
  else {
    try { $ins=$pdo->prepare('INSERT INTO rental_requests(property_id,tenant_id,message) VALUES(?,?,?)');
      $ins->execute([$id,current_user()['id'],trim($_POST['message'] ?? '')]);
      $success='Your rental request has been sent.';
    } catch(PDOException $ex){ $error='You have already sent a request for this property.'; }
  }
}
$pageTitle=$p['title']; require 'includes/header.php';
?>
<div class="detail-layout"><section class="panel">
<?php if($p['image_path'] && is_file(__DIR__.'/'.$p['image_path'])): ?><img class="detail-image" src="<?= e($p['image_path']) ?>" alt="Property photo"><?php else: ?><div class="detail-placeholder">⌂</div><?php endif; ?>
<span class="tag"><?= e(ucfirst($p['property_type'])) ?></span><h1><?= e($p['title']) ?></h1><p class="muted">⌖ <?= e($p['location']) ?> · <?= (int)$p['bedrooms'] ?> bedroom(s)</p><h2><?= number_format((float)$p['monthly_price'],2) ?> <small>/ month</small></h2><p><?= nl2br(e($p['description'])) ?></p>
</section><aside class="panel"><h2>Landlord</h2><p><?= e($p['landlord_name']) ?></p><p class="muted">Contact: <?= e($p['landlord_phone'] ?: 'Not provided') ?></p>
<?php if(isset($success)): ?><p class="success"><?= e($success) ?></p><?php elseif($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<?php if(logged_in() && current_user()['role']==='tenant'): ?><form method="post"><label>Message to landlord<textarea name="message" rows="4" placeholder="I am interested in this property..."></textarea></label><button class="button full">Send rental request</button></form><?php elseif(!logged_in()): ?><a class="button full" href="login.php">Log in to request</a><?php endif; ?>
</aside></div>
<?php require 'includes/footer.php'; ?>
