<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

require_login();
$user = current_user();
$properties = [];
$requests = [];

if ($user['role'] === 'landlord') {
    $stmt = $pdo->prepare(
        'SELECT id, title, location, monthly_price, status
         FROM properties WHERE landlord_id = ? ORDER BY id DESC'
    );
    $stmt->execute([$user['id']]);
    $properties = $stmt->fetchAll();
} elseif ($user['role'] === 'tenant') {
    $stmt = $pdo->prepare(
        'SELECT rr.id, rr.status, p.title AS property_title
         FROM rental_requests rr
         JOIN properties p ON p.id = rr.property_id
         WHERE rr.tenant_id = ? ORDER BY rr.id DESC'
    );
    $stmt->execute([$user['id']]);
    $requests = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="dashboard">
    <h1>Welcome, <?= e($user['full_name'] ?? 'User') ?>!</h1>
    <p>Account type: <?= e(ucfirst($user['role'] ?? '')) ?></p>

    <?php if (($user['role'] ?? '') === 'landlord'): ?>
        <h2>Your Properties</h2>
        <p><a href="add-property.php">Add a new property</a></p>
        <?php if (!$properties): ?>
            <p>You have not added any properties yet.</p>
        <?php else: ?>
            <?php foreach ($properties as $property): ?>
                <article class="dashboard-card">
                    <h3><?= e($property['title']) ?></h3>
                    <p><?= e($property['location']) ?></p>
                    <p>Monthly price: <?= e($property['monthly_price']) ?></p>
                    <p>Status: <?= e(ucfirst($property['status'])) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

    <?php elseif (($user['role'] ?? '') === 'tenant'): ?>
        <h2>Your Rental Requests</h2>
        <?php if (!$requests): ?>
            <p>You have not made any rental requests yet.</p>
        <?php else: ?>
            <?php foreach ($requests as $request): ?>
                <article class="dashboard-card">
                    <h3><?= e($request['property_title']) ?></h3>
                    <p>Status: <?= e(ucfirst($request['status'])) ?></p>
                    <a href="request-status.php">View request status</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php else: ?>
        <p>Administrator account.</p>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
