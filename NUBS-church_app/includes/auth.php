<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['is_logged_in']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function currentUsername(): string
{
    return $_SESSION['username'] ?? '';
}

/**
 * Check a username/password against the app_user table (bcrypt hashes).
 * Returns true on success. Works with any PDO connection (MySQL in production, SQLite in tests).
 */
function verifyCredentials(PDO $pdo, string $username, string $password): bool
{
    $stmt = $pdo->prepare('SELECT password_hash FROM app_user WHERE username = ?');
    $stmt->execute([$username]);
    $hash = $stmt->fetchColumn();

    // Always run a hash check so response time does not reveal whether the user exists.
    $dummy = '$2y$10$abcdefghijklmnopqrstuuF3Q5Xb0m7b1Q4oM8s1S2m9m9m9m9m9m';
    $ok = password_verify($password, $hash ?: $dummy);

    return $hash !== false && $ok;
}

/* ---- CSRF protection for POST forms ---- */

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrfToken()) . '">';
}

function csrfValid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}
