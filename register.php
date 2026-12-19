<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'tenant';

    if ($full_name === '' || $email === '' || $phone === '' ||
        $password === '' || $confirm_password === '') {
        $error = 'Please complete all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'The passwords do not match.';
    } elseif (!in_array($role, ['tenant', 'landlord'], true)) {
        $error = 'Please select a valid account type.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO users
                     (full_name, email, phone, password_hash, role)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $full_name,
                    $email,
                    $phone,
                    $password_hash,
                    $role
                ]);

                $success = 'Your account has been created. You can now log in.';
                $_POST = [];
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Registration could not be completed. Please try again.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/auth.css">

<main class="auth-section">
    <section class="auth-card">
        <h1>Create an Account</h1>
        <p class="auth-intro">Join RentConnect to find or list a rental home.</p>

        <?php if ($error !== ''): ?>
            <div class="auth-message auth-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="auth-message auth-success" role="status">
                <?= e($success) ?>
                <a href="login.php">Go to login</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <label for="full_name">Full Name</label>
            <input
                id="full_name"
                type="text"
                name="full_name"
                autocomplete="name"
                placeholder="Enter your full name"
                value="<?= e($_POST['full_name'] ?? '') ?>"
                required
            >

            <label for="email">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                autocomplete="email"
                placeholder="Enter your email"
                value="<?= e($_POST['email'] ?? '') ?>"
                required
            >

            <label for="phone">Phone Number</label>
            <input
                id="phone"
                type="tel"
                name="phone"
                autocomplete="tel"
                placeholder="Enter your phone number"
                value="<?= e($_POST['phone'] ?? '') ?>"
                required
            >

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="new-password"
                minlength="8"
                placeholder="At least 8 characters"
                required
            >

            <label for="confirm_password">Confirm Password</label>
            <input
                id="confirm_password"
                type="password"
                name="confirm_password"
                autocomplete="new-password"
                minlength="8"
                placeholder="Enter your password again"
                required
            >

            <label for="role">Account Type</label>
            <select id="role" name="role" required>
                <option value="tenant" <?= (($_POST['role'] ?? '') === 'tenant') ? 'selected' : '' ?>>
                    Tenant
                </option>
                <option value="landlord" <?= (($_POST['role'] ?? '') === 'landlord') ? 'selected' : '' ?>>
                    Landlord
                </option>
            </select>

            <button type="submit" class="auth-button">Create Account</button>
        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
