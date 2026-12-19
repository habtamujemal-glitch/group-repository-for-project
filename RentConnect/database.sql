<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
if (!logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
if (($user['role'] ?? '') !== 'landlord' && ($user['role'] ?? '') !== 'admin') {
    http_response_code(403); exit('Only landlords can update rental requests.');
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); header('Allow: POST'); exit('Method not allowed.');
}
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    http_response_code(400); exit('Invalid form token. Return to the dashboard and try again.');
}
$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
$newStatus = $_POST['status'] ?? '';
if (!$requestId || !in_array($newStatus, ['accepted','rejected'], true)) {
    http_response_code(400); exit('Invalid request.');
}

try {
    // A landlord may update only requests for properties they own.
    $sql = "UPDATE rental_requests rr
            INNER JOIN properties p ON p.id = rr.property_id
            SET rr.status = :status
            WHERE rr.id = :request_id AND p.landlord_id = :landlord_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':status' => $newStatus,
        ':request_id' => $requestId,
        ':landlord_id' => (int)$user['id']
    ]);
    if ($stmt->rowCount() === 0) {
        // Could be unchanged or not owned; verify ownership without revealing other users' records.
        $check = $pdo->prepare("SELECT rr.status FROM rental_requests rr
            INNER JOIN properties p ON p.id = rr.property_id
            WHERE rr.id = :id AND p.landlord_id = :landlord_id");
        $check->execute([':id' => $requestId, ':landlord_id' => (int)$user['id']]);
        if (!$check->fetchColumn()) {
            http_response_code(404); exit('Request not found.');
        }
    }
    header('Location: dashboard.php?updated=1');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500); exit('Could not update the request. Please try again.');
}
