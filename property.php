
<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get property ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit('Property not found.');
}

// Get property details
$stmt = $pdo->prepare("
    SELECT p.*, u.full_name AS landlord_name
    FROM properties p
    JOIN users u ON u.id = p.landlord_id
    WHERE p.id = :id AND p.status = 'available'
    LIMIT 1
");

$stmt->execute([':id' => $id]);
$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    http_response_code(404);
    exit('Property not found or no longer available.');
}

$pageTitle = $property['title'];

require __DIR__ . '/includes/header.php';
?>

<main class="page-main">

    <a class="back-link" href="properties.php">
        ← Back to properties
    </a>

    <div class="detail-layout">

        <div class="detail-image">

            <?php if (!empty($property['image_path'])): ?>

                <img
                    src="<?= e($property['image_path']) ?>"
                    alt="<?= e($property['title']) ?>"
                >

            <?php else: ?>

                <div class="image-placeholder">
                    RENTCONNECT
                </div>

            <?php endif; ?>

        </div>

        <section class="detail-content">

            <p class="eyebrow">
                <?= e(ucfirst($property['property_type'])) ?> · AVAILABLE
            </p>

            <h1><?= e($property['title']) ?></h1>

            <p class="location">
                <?= e($property['location']) ?>
            </p>

            <p class="detail-price">
                <?= number_format((float)$property['monthly_price'], 2) ?>
                ETB <small>/ month</small>
            </p>

            <div class="detail-facts">

                <span>
                    <?= $property['bedrooms'] === null
                        ? 'Bedrooms not specified'
                        : (int)$property['bedrooms'] . ' bedroom(s)' ?>
                </span>

                <span>
                    Listed by <?= e($property['landlord_name']) ?>
                </span>

            </div>

            <h2>About this property</h2>

            <p class="description">
                <?= nl2br(e($property['description'] ?? 'No description provided.')) ?>
            </p>

            <?php if (!logged_in()): ?>

                <a class="button button-primary" href="login.php">
                    Log in to request this property
                </a>

                <p class="small-note">
                    You need a tenant account to send a rental request.
                </p>

            <?php elseif ((current_user()['role'] ?? '') === 'tenant'): ?>

                <h2>Request to Rent</h2>

                <form method="POST" action="request-status.php">

                    <input
                        type="hidden"
                        name="action"
                        value="create_request"
                    >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>"
                    >

                    <input
                        type="hidden"
                        name="property_id"
                        value="<?= (int)$property['id'] ?>"
                    >

                    <label for="message">
                        Message to landlord
                    </label>

                    <textarea
                        name="message"
                        id="message"
                        rows="4"
                        maxlength="2000"
                        placeholder="Hello, I am interested in renting this property. Please contact me."
                        required
                    ></textarea>

                    <button
                        type="submit"
                        class="button button-primary"
                    >
                        Send Rental Request
                    </button>

                </form>

            <?php else: ?>

                <p class="small-note">
                    Only tenant accounts can request a property.
                </p>

            <?php endif; ?>

        </section>

    </div>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
