<?php
require 'includes/db.php'; require 'includes/functions.php'; require_login();
$user=current_user(); $pageTitle='Dashboard';
if($user['role']==='landlord'){
  $s=$pdo->prepare('SELECT * FROM properties WHERE landlord_id=? ORDER BY created_at DESC'); $s->execute([$user['id']]); $items=$s->fetchAll();
  $r=$pdo->prepare('SELECT rr.*,p.title,u.full_name AS tenant_name FROM rental_requests rr JOIN properties p ON rr.property_id=p.id JOIN users u ON rr.tenant_id=u.id WHERE p.landlord_id=? ORDER BY rr.created_at DESC'); $r->execute([$user['id']]); $requests=$r->fetchAll();
} elseif($user['role']==='tenant'){
  $r=$pdo->prepare('SELECT rr.*,p.title,p.location FROM rental_requests rr JOIN properties p ON rr.property_id=p.id WHERE rr.tenant_id=? ORDER BY rr.created_at DESC'); $r->execute([$user['id']]); $requests=$r->fetchAll();
}
require 'includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">Your account</p><h1>Hello, <?= e($user['full_name']) ?></h1><p class="muted">Account type: <?= e(ucfirst($user['role'])) ?></p></section>
<?php if($user['role']==='landlord'): ?>
<div class="section-heading"><h2>Your properties</h2><a class="button" href="add-property.php">+ Add property</a></div>
<div class="panel"><ul class="simple-list"><?php foreach($items as $it): ?><li><strong><?= e($it['title']) ?></strong> · <?= e($it['location']) ?> · <?= e($it['status']) ?></li><?php endforeach; ?><?php if(!$items): ?><li>No properties listed yet.</li><?php endif; ?></ul></div>
<h2>Rental requests</h2><div class="panel"><ul class="simple-list"><?php foreach($requests as $req): ?><li><strong><?= e($req['title']) ?></strong> — <?= e($req['tenant_name']) ?> — <?= e($req['status']) ?><?php if($req['status']==='pending'): ?> <a href="request-status.php?id=<?= (int)$req['id'] ?>&status=accepted">Accept</a> · <a href="request-status.php?id=<?= (int)$req['id'] ?>&status=rejected">Reject</a><?php endif; ?></li><?php endforeach; ?><?php if(!$requests): ?><li>No rental requests yet.</li><?php endif; ?></ul></div>
<?php elseif($user['role']==='tenant'): ?><h2>Your rental requests</h2><div class="panel"><ul class="simple-list"><?php foreach($requests as $req): ?><li><?= e($req['title']) ?> — <?= e($req['location']) ?> — <strong><?= e($req['status']) ?></strong></li><?php endforeach; ?><?php if(!$requests): ?><li>You have not sent any requests yet. <a href="properties.php">Browse properties</a>.</li><?php endif; ?></ul></div>
<?php else: ?><div class="panel"><h2>Administrator</h2><p>Basic administrator tools can be added as a next development task.</p></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
