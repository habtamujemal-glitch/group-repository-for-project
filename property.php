<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Property not found.'); }
$stmt = $pdo->prepare("SELECT p.*, u.full_name AS landlord_name
                       FROM properties p JOIN users u ON u.id = p.landlord_id
                       WHERE p.id = :id AND p.status = 'available' LIMIT 1");
$stmt->execute([':id' => $id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$property) { http_response_code(404); exit('Property not found or no longer available.'); }
$pageTitle = $property['title'];
require __DIR__ . '/includes/header.php';
?>
<main class="page-main">
  <a class="back-link" href="properties.php">← Back to properties</a>
  <div class="detail-layout">
    <div class="detail-image"><?php if (!empty($property['image_path'])): ?><img src="<?= e($property['image_path']) ?>" alt="<?= e($property['title']) ?>"><?php else: ?><div class="image-placeholder">RENTCONNECT</div><?php endif; ?></div>
    <section class="detail-content">
      <p class="eyebrow"><?= e(ucfirst($property['property_type'])) ?> · AVAILABLE</p>
      <h1><?= e($property['title']) ?></h1>
      <p class="location"><?= e($property['location']) ?></p>
      <p class="detail-price"><?= number_format((float)$property['monthly_price'], 2) ?> ETB <small>/ month</small></p>
      <div class="detail-facts"><span><?= $property['bedrooms'] === null ? 'Bedrooms not specified' : (int)$property['bedrooms'] . ' bedroom(s)' ?></span><span>Listed by <?= e($property['landlord_name']) ?></span></div>
      <h2>About this property</h2>
      <p class="description"><?= nl2br(e($property['description'] ?? 'No description provided.')) ?></p>
      <?php if (function_exists('logged_in') && logged_in()): ?>
        <a class="button button-primary" href="dashboard.php">Continue to your dashboard to request this property</a>
      <?php else: ?>
        <a class="button button-primary" href="login.php">Log in to request this property</a>
        <p class="small-note">You need a tenant account to send a rental request.</p>
      <?php endif; ?>
    </section>
  </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
