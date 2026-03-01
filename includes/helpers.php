<?php
// /includes/helpers.php

declare(strict_types=1);

/**
 * Escape output (XSS protection)
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * JSON response helper
 */
function json_response(bool $status, string $message = '', array $data = [], int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');

    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data
    ]);

    exit;
}

/**
 * Validate term input
 */
function valid_term(string $term): bool
{
    return in_array($term, ['Spring', 'Summer', 'Fall'], true);
}

/**
 * Clean string input
 */
function clean_input(?string $value): string
{
    return trim($value ?? '');
}