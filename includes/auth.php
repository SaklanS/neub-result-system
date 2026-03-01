<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';

/**
 * Redirect helper
 */
function redirect(string $path): void
{
    header("Location: {$path}");
    exit;
}

/**
 * Check if admin logged in
 */
function require_admin(): void
{
    if (empty($_SESSION['admin_logged_in'])) {
        redirect('login.php');
    }
}

/**
 * Attempt admin login using DB
 */
function admin_login(string $username, string $password): bool
{
    global $conn;

    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            return true;
        }
    }

    return false;
}

/**
 * Logout admin
 */
function admin_logout(): void
{
    $_SESSION = [];
    session_destroy();
    redirect('login.php');
}