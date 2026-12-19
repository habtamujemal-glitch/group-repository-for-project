<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$search = trim($_GET['q'] ?? '');
$type = trim($_GET['type'] ?? '');
$sql = "SELECT id, title, location, monthly_price, property_type, bedrooms, image_path
        FROM properties WHERE status = 'available'";
$params = [];
if ($search !== '') {
    $sql .= " AND (title LIKE :search OR location LIKE :search OR description LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}
$allowedTypes = ['house', 'apartment', 'room'];
if (in_array($type, $allowedTypes, true)) {
    $sql .= " AND property_type = :type";
    $params[':type'] = $type;
}
$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Browse properties';
require __DIR__ . '/includes/header.php';
?>
<main class="page-main">
  <section class="page-heading"><p class="eyebrow">FIND YOUR NEXT HOME</p><h1>Available properties</h1><p>Search rental listings and explore the details.</p></section>
  <form class="filter-bar" method="get" action="properties.php">
    <label class="search-field"><span>Search</span><input type="search" name="q" value="<?= e($search) ?>" placeholder="Area, title or keyword"></label>
    <label><span>Property type</span><select name="type"><option value="">All types</option><?php foreach ($allowedTypes as $option): ?><option value="<?= e($option) ?>" <?= $type === $option ? 'selected' : '' ?>><?= e(ucfirst($option)) ?></option><?php endforeach; ?></select></label>
    <button class="button button-primary" type="submit">Search</button>
  </form>
  <p class="result-count"><?= count($properties) ?> listing(s) found</p>
  <?php if (!$properties): ?><div class="empty-state"><h3>No matching properties</h3><p>Try a different keyword or property type.</p></div>
  <?php else: ?><div class="property-grid">
    <?php foreach ($properties as $property): ?>
      <article class="property-card">
        <a class="property-image" href="property.php?id=<?= (int)$property['id'] ?>">
          <?php if (!empty($property['image_path'])): ?><img src="<?= e($property['image_path']) ?>" alt="<?= e($property['title']) ?>"><?php else: ?><div class="image-placeholder">RENTCONNECT</div><?php endif; ?>
        </a>
        <div class="property-card-body">
          <p class="property-type"><?= e(ucfirst($property['property_type'])) ?><?= $property['bedrooms'] !== null ? ' · ' . (int)$property['bedrooms'] . ' bedrooms' : '' ?></p>
          <h3><a href="property.php?id=<?= (int)$property['id'] ?>"><?= e($property['title']) ?></a></h3>
          <p class="location"><?= e($property['location']) ?></p>
          <div class="card-bottom"><strong><?= number_format((float)$property['monthly_price'], 2) ?> ETB <small>/ month</small></strong><a href="property.php?id=<?= (int)$property['id'] ?>">Details →</a></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div><?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
