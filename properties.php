<?php
require 'includes/db.php'; require 'includes/functions.php';
$q=trim($_GET['q'] ?? ''); $type=$_GET['type'] ?? ''; $max=$_GET['max_price'] ?? '';
$sql="SELECT p.*,u.full_name AS landlord_name FROM properties p JOIN users u ON p.landlord_id=u.id WHERE p.status='available'";
$params=[];
if($q!==''){ $sql.=' AND (p.location LIKE ? OR p.title LIKE ?)'; $params[]="%$q%"; $params[]="%$q%"; }
if(in_array($type,['house','apartment','room'],true)){ $sql.=' AND p.property_type=?'; $params[]=$type; }
if($max!=='' && is_numeric($max)){ $sql.=' AND p.monthly_price<=?'; $params[]=(float)$max; }
$sql.=' ORDER BY p.created_at DESC';
$stmt=$pdo->prepare($sql); $stmt->execute($params); $properties=$stmt->fetchAll();
$pageTitle='Available properties'; require 'includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">Explore rentals</p><h1>Find your next place</h1><p class="muted">Browse available homes listed by landlords.</p></section>
<form class="search-bar" method="get"><input name="q" placeholder="Search location or title" value="<?= e($q) ?>">
<select name="type"><option value="">All property types</option><?php foreach(['house','apartment','room'] as $t): ?><option value="<?= $t ?>" <?= $type===$t?'selected':'' ?>><?= ucfirst($t) ?></option><?php endforeach; ?></select>
<input name="max_price" type="number" min="0" placeholder="Maximum monthly price" value="<?= e($max) ?>"><button class="button">Search</button></form>
<div class="property-grid">
<?php foreach($properties as $p): ?><article class="property-card">
<?php if($p['image_path'] && is_file(__DIR__.'/'.$p['image_path'])): ?><img src="<?= e($p['image_path']) ?>" alt="Property photo"><?php else: ?><div class="property-placeholder">⌂</div><?php endif; ?>
<div class="property-body"><span class="tag"><?= e(ucfirst($p['property_type'])) ?></span><h3><?= e($p['title']) ?></h3><p class="muted">⌖ <?= e($p['location']) ?> · <?= (int)$p['bedrooms'] ?> bedroom(s)</p><strong><?= number_format((float)$p['monthly_price'],2) ?> / month</strong><p><a href="property.php?id=<?= (int)$p['id'] ?>">View details →</a></p></div>
</article><?php endforeach; ?>
</div>
<?php if(!$properties): ?><p class="empty">No properties match your search yet.</p><?php endif; ?>
<?php require 'includes/footer.php'; ?>
