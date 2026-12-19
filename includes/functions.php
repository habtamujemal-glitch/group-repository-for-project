<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function logged_in(): bool {
    return isset($_SESSION['user']['id']);
}

function require_login(): void {
    if (!logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_role(string $role): void {
    require_login();
    if ((current_user()['role'] ?? null) !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }
}
