<?php
// /includes/auth.php

declare(strict_types=1);

session_start();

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
    if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        redirect('login.php');
    }
}

/**
 * Attempt admin login
 */
function admin_login(string $username, string $password): bool
{
    // ⚠ Change these credentials in production
    $ADMIN_USER = 'admin';
    $ADMIN_PASS = 'Help2025@';

    if ($username === $ADMIN_USER && $password === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        return true;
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