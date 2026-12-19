
<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!logged_in()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

// Verify CSRF token
if (
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')
) {
    http_response_code(400);
    exit('Invalid form token. Please refresh and try again.');
}

$user = current_user();
$action = $_POST['action'] ?? '';


// =====================================
// TENANT: CREATE RENTAL REQUEST
// =====================================

if ($action === 'create_request') {

    if (($user['role'] ?? '') !== 'tenant') {
        http_response_code(403);
        exit('Only tenants can request properties.');
    }

    $propertyId = filter_input(
        INPUT_POST,
        'property_id',
        FILTER_VALIDATE_INT
    );

    $message = trim($_POST['message'] ?? '');

    if (!$propertyId || strlen($message) > 2000) {
        exit('Invalid property or message.');
    }

    try {
        $check = $pdo->prepare(
            "SELECT id, landlord_id
             FROM properties
             WHERE id = ? AND status = 'available'"
        );

        $check->execute([$propertyId]);
        $property = $check->fetch();

        if (!$property) {
            exit('Property not found or no longer available.');
        }

        if ((int)$property['landlord_id'] === (int)$user['id']) {
            exit('You cannot request your own property.');
        }

        $stmt = $pdo->prepare(
            "INSERT INTO rental_requests
             (property_id, tenant_id, message)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $propertyId,
            $user['id'],
            $message
        ]);

        header("Location: property.php?id=$propertyId&request=sent");
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            exit('You have already requested this property.');
        }

        error_log($e->getMessage());
        http_response_code(500);
        exit('Could not submit your request.');
    }
}


// =====================================
// LANDLORD: ACCEPT OR REJECT REQUEST
// =====================================

if ($action === 'update_request') {

    if (($user['role'] ?? '') !== 'landlord') {
        http_response_code(403);
        exit('Only landlords can update requests.');
    }

    $requestId = filter_input(
        INPUT_POST,
        'request_id',
        FILTER_VALIDATE_INT
    );

    $newStatus = $_POST['status'] ?? '';

    if (
        !$requestId ||
        !in_array($newStatus, ['accepted', 'rejected'], true)
    ) {
        http_response_code(400);
        exit('Invalid request.');
    }

    try {

        $pdo->beginTransaction();

        // Find and lock the request and its property
        $check = $pdo->prepare(
            "SELECT
                rr.id AS request_id,
                rr.property_id,
                p.id AS property_id,
                p.status AS property_status
             FROM rental_requests rr
             INNER JOIN properties p
                ON p.id = rr.property_id
             WHERE rr.id = ?
             AND p.landlord_id = ?
             AND rr.status = 'pending'
             FOR UPDATE"
        );

        $check->execute([
            $requestId,
            $user['id']
        ]);

        $request = $check->fetch();

        if (!$request) {
            $pdo->rollBack();
            exit('Request not found or already processed.');
        }

        // Do not accept a request for a rented property
        if (
            $newStatus === 'accepted' &&
            $request['property_status'] !== 'available'
        ) {
            $pdo->rollBack();
            exit('This property is no longer available.');
        }

        // Update selected rental request
        $update = $pdo->prepare(
            "UPDATE rental_requests
             SET status = ?
             WHERE id = ?"
        );

        $update->execute([
            $newStatus,
            $requestId
        ]);

        // If accepted, mark property as rented
        if ($newStatus === 'accepted') {

            $propertyUpdate = $pdo->prepare(
                "UPDATE properties
                 SET status = 'rented'
                 WHERE id = ?
                 AND landlord_id = ?
                 AND status = 'available'"
            );

            $propertyUpdate->execute([
                $request['property_id'],
                $user['id']
            ]);

            if ($propertyUpdate->rowCount() !== 1) {
                throw new Exception('Could not update property status.');
            }

            // Reject other pending requests for this property
            $rejectOthers = $pdo->prepare(
                "UPDATE rental_requests
                 SET status = 'rejected'
                 WHERE property_id = ?
                 AND id != ?
                 AND status = 'pending'"
            );

            $rejectOthers->execute([
                $request['property_id'],
                $requestId
            ]);
        }

        $pdo->commit();

        header('Location: dashboard.php?updated=1');
        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());
        http_response_code(500);
        exit('Could not update the rental request.');
    }
}

http_response_code(400);
exit('Invalid action.');
