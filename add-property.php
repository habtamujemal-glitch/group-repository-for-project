<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
if (!logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
if (($user['role'] ?? '') !== 'landlord' && ($user['role'] ?? '') !== 'admin') {
    http_response_code(403); exit('Only landlords can add properties.');
}
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form token. Refresh the page and try again.';
    }
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $price = filter_var($_POST['monthly_price'] ?? '', FILTER_VALIDATE_FLOAT);
    $type = $_POST['property_type'] ?? '';
    $bedroomsRaw = trim($_POST['bedrooms'] ?? '');
    $bedrooms = $bedroomsRaw === '' ? null : filter_var($bedroomsRaw, FILTER_VALIDATE_INT);
    if ($title === '' || mb_strlen($title) > 180) $errors[] = 'Enter a title (maximum 180 characters).';
    if ($location === '' || mb_strlen($location) > 180) $errors[] = 'Enter a location (maximum 180 characters).';
    if ($price === false || $price <= 0) $errors[] = 'Enter a valid monthly price greater than zero.';
    if (!in_array($type, ['house','apartment','room'], true)) $errors[] = 'Choose a valid property type.';
    if ($bedroomsRaw !== '' && ($bedrooms === false || $bedrooms < 0 || $bedrooms > 30)) $errors[] = 'Bedrooms must be between 0 and 30.';
    if (mb_strlen($description) > 10000) $errors[] = 'Description is too long.';

    $imagePath = null;
    if (isset($_FILES['property_image']) && $_FILES['property_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['property_image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';
        } elseif ($file['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Image must be 3 MB or smaller.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($allowed[$mime])) {
                $errors[] = 'Upload a JPG, PNG or WEBP image.';
            } else {
                $uploadDir = __DIR__ . '/uploads';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                    $errors[] = 'Upload folder could not be created.';
                } else {
                    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                    if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
                        $imagePath = 'uploads/' . $filename;
                    } else {
                        $errors[] = 'Could not save the uploaded image.';
                    }
                }
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO properties
                (landlord_id, title, description, location, monthly_price, property_type, bedrooms, image_path, status)
                VALUES (:landlord_id, :title, :description, :location, :price, :type, :bedrooms, :image_path, 'available')");
            $stmt->execute([
                ':landlord_id' => (int)$user['id'],
                ':title' => $title,
                ':description' => $description,
                ':location' => $location,
                ':price' => $price,
                ':type' => $type,
                ':bedrooms' => $bedrooms,
                ':image_path' => $imagePath
            ]);
            $success = 'Property added successfully.';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'The property could not be saved. Check the database setup.';
        }
    }
}
$pageTitle = 'Add a property';
require __DIR__ . '/includes/header.php';
?>
<main class="page-main">
  <section class="page-heading"><p class="eyebrow">LANDLORD AREA</p><h1>Add a property</h1><p>Provide accurate details so tenants can understand your listing.</p></section>
  <?php if ($success): ?><p class="notice success"><?= e($success) ?></p><?php endif; ?>
  <?php foreach ($errors as $error): ?><p class="notice error"><?= e($error) ?></p><?php endforeach; ?>
  <form class="form-card" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
    <label>Property title<input name="title" maxlength="180" required value="<?= e($_POST['title'] ?? '') ?>"></label>
    <label>Location<input name="location" maxlength="180" required value="<?= e($_POST['location'] ?? '') ?>"></label>
    <label>Monthly price (ETB)<input type="number" name="monthly_price" min="1" step="0.01" required value="<?= e($_POST['monthly_price'] ?? '') ?>"></label>
    <label>Property type<select name="property_type" required><option value="">Choose type</option><?php foreach (['house','apartment','room'] as $t): ?><option value="<?= e($t) ?>" <?= ($_POST['property_type'] ?? '') === $t ? 'selected' : '' ?>><?= e(ucfirst($t)) ?></option><?php endforeach; ?></select></label>
    <label>Bedrooms (optional)<input type="number" name="bedrooms" min="0" max="30" value="<?= e($_POST['bedrooms'] ?? '') ?>"></label>
    <label>Description<textarea name="description" rows="5" maxlength="10000"><?= e($_POST['description'] ?? '') ?></textarea></label>
    <label>Property image (JPG, PNG or WEBP; max 3 MB)<input type="file" name="property_image" accept="image/jpeg,image/png,image/webp"></label>
    <button class="button button-primary" type="submit">Save property</button>
  </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
