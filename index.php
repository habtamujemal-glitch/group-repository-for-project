<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$stmt = $pdo->query("SELECT p.id, p.title, p.location, p.monthly_price, p.property_type, p.bedrooms, p.image_path, u.full_name AS landlord_name
                     FROM properties p JOIN users u ON u.id = p.landlord_id
                     WHERE p.status = 'available' ORDER BY p.id DESC LIMIT 6");
$featuredProperties = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Find a place to call home';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div class="hero-content">
      <p class="eyebrow">RENTCONNECT</p>
      <h1>Find a place<br><span>to call home.</span></h1>
      <p class="hero-copy">Discover rental homes, apartments and rooms. Connect with landlords and make your next move with confidence.</p>
      <div class="hero-actions">
        <a class="button button-primary" href="properties.php">Explore properties</a>
        <a class="button button-light" href="register.php">Create an account</a>
      </div>
    </div>
    <div class="hero-panel">
      <div class="hero-panel-top"><span class="dot"></span> Your next home starts here</div>
      <div class="hero-stat"><strong>Discover</strong><span>Homes that fit your needs</span></div>
      <div class="hero-stat"><strong>Connect</strong><span>Contact property owners</span></div>
      <div class="hero-stat"><strong>Move forward</strong><span>Send a rental request</span></div>
    </div>
  </section>

  <section class="section">
    <div class="section-heading">
      <div><p class="eyebrow">A PLACE FOR EVERYONE</p><h2>Recently added properties</h2></div>
      <a class="text-link" href="properties.php">View all properties →</a>
    </div>
    <?php if (!$featuredProperties): ?>
      <div class="empty-state"><h3>No properties yet</h3><p>New rental listings will appear here when landlords add them.</p></div>
    <?php else: ?>
      <div class="property-grid">
        <?php foreach ($featuredProperties as $property): ?>
          <article class="property-card">
            <a class="property-image" href="property.php?id=<?= (int)$property['id'] ?>">
              <?php if (!empty($property['image_path'])): ?>
                <img src="<?= e($property['image_path']) ?>" alt="<?= e($property['title']) ?>">
              <?php else: ?><div class="image-placeholder">RENTCONNECT</div><?php endif; ?>
            </a>
            <div class="property-card-body">
              <p class="property-type"><?= e(ucfirst($property['property_type'])) ?><?= $property['bedrooms'] !== null ? ' · ' . (int)$property['bedrooms'] . ' bedrooms' : '' ?></p>
              <h3><a href="property.php?id=<?= (int)$property['id'] ?>"><?= e($property['title']) ?></a></h3>
              <p class="location"><?= e($property['location']) ?></p>
              <div class="card-bottom"><strong><?= number_format((float)$property['monthly_price'], 2) ?> ETB <small>/ month</small></strong><a href="property.php?id=<?= (int)$property['id'] ?>">Details →</a></div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
  <section class="cta-strip"><div><p class="eyebrow">ARE YOU A LANDLORD?</p><h2>Have a property to rent?</h2><p>Reach people searching for their next home.</p></div><a class="button button-primary" href="register.php">Join RentConnect</a></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
