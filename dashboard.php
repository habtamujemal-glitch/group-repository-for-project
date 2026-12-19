
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

require_login();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user = current_user();

$properties = [];
$requests = [];

// LANDLORD DATA
if ($user['role'] === 'landlord') {

    // Get landlord properties
    $stmt = $pdo->prepare(
        "SELECT id, title, location, monthly_price, status
         FROM properties
         WHERE landlord_id = ?
         ORDER BY id DESC"
    );

    $stmt->execute([$user['id']]);
    $properties = $stmt->fetchAll();

    // Get incoming rental requests
    $stmt = $pdo->prepare(
        "SELECT
            rr.id AS request_id,
            rr.message,
            rr.status AS request_status,
            rr.created_at,
            u.full_name AS tenant_name,
            u.email AS tenant_email,
            u.phone AS tenant_phone,
            p.title AS property_title,
            p.location
         FROM rental_requests rr
         INNER JOIN properties p ON p.id = rr.property_id
         INNER JOIN users u ON u.id = rr.tenant_id
         WHERE p.landlord_id = ?
         ORDER BY rr.id DESC"
    );

    $stmt->execute([$user['id']]);
    $requests = $stmt->fetchAll();

// TENANT DATA
} elseif ($user['role'] === 'tenant') {

    $stmt = $pdo->prepare(
        "SELECT
            rr.id,
            rr.status,
            p.title AS property_title
         FROM rental_requests rr
         INNER JOIN properties p ON p.id = rr.property_id
         WHERE rr.tenant_id = ?
         ORDER BY rr.id DESC"
    );

    $stmt->execute([$user['id']]);
    $requests = $stmt->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="dashboard">

    <h1>
        Welcome, <?= e($user['full_name'] ?? 'User') ?>!
    </h1>

    <p>
        Account type:
        <?= e(ucfirst($user['role'] ?? '')) ?>
    </p>

    <?php if ($user['role'] === 'landlord'): ?>

        <h2>Your Properties</h2>

        <p>
            <a href="add-property.php">Add a new property</a>
        </p>

        <?php if (empty($properties)): ?>

            <p>You have not added any properties yet.</p>

        <?php else: ?>

            <?php foreach ($properties as $property): ?>

                <article class="dashboard-card">

                    <h3><?= e($property['title']) ?></h3>

                    <p><?= e($property['location']) ?></p>

                    <p>
                        Monthly price:
                        <?= e($property['monthly_price']) ?> ETB
                    </p>

                    <p>
                        Status:
                        <?= e(ucfirst($property['status'])) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <hr>

        <h2>Incoming Rental Requests</h2>

        <?php if (empty($requests)): ?>

            <p>No tenants have requested your properties yet.</p>

        <?php else: ?>

            <?php foreach ($requests as $request): ?>

                <article class="dashboard-card">

                    <h3>
                        <?= e($request['property_title']) ?>
                    </h3>

                    <p>
                        <strong>Tenant:</strong>
                        <?= e($request['tenant_name']) ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?= e($request['tenant_email']) ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?= e($request['tenant_phone'] ?: 'Not provided') ?>
                    </p>

                    <p>
                        <strong>Message:</strong>
                        <?= nl2br(e($request['message'] ?: 'No message')) ?>
                    </p>

                    <p>
                        <strong>Request status:</strong>
                        <?= e(ucfirst($request['request_status'])) ?>
                    </p>

                    <?php if ($request['request_status'] === 'pending'): ?>

                        <form method="POST" action="request-status.php">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e($_SESSION['csrf_token']) ?>"
                            >

                            <input
                                type="hidden"
                                name="action"
                                value="update_request"
                            >

                            <input
                                type="hidden"
                                name="request_id"
                                value="<?= (int)$request['request_id'] ?>"
                            >

                            <input
                                type="hidden"
                                name="status"
                                value=""
                            >

                            <button
                                type="submit"
                                onclick="this.form.status.value='accepted';"
                            >
                                Accept Request
                            </button>

                            <button
                                type="submit"
                                onclick="this.form.status.value='rejected';"
                            >
                                Reject Request
                            </button>

                        </form>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    <?php elseif ($user['role'] === 'tenant'): ?>

        <h2>Your Rental Requests</h2>

        <?php if (empty($requests)): ?>

            <p>You have not made any rental requests yet.</p>

        <?php else: ?>

            <?php foreach ($requests as $request): ?>

                <article class="dashboard-card">

                    <h3><?= e($request['property_title']) ?></h3>

                    <p>
                        Status:
                        <?= e(ucfirst($request['status'])) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    <?php else: ?>

        <p>Administrator account.</p>

    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
