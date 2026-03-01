<?php
// /includes/rate_limit.php

declare(strict_types=1);

/**
 * Simple IP based rate limiter
 * Limit: 30 requests per 1 minute (adjust if needed)
 */

function check_rate_limit(PDO $pdo, int $limit = 30, int $seconds = 60): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    // Count recent requests
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM result_access_logs
        WHERE ip_address = ?
        AND accessed_at >= (NOW() - INTERVAL ? SECOND)
    ");
    $stmt->execute([$ip, $seconds]);
    $count = (int) $stmt->fetchColumn();

    if ($count >= $limit) {
        http_response_code(429);
        echo json_encode([
            'status' => false,
            'message' => 'Too many requests. Please try again later.'
        ]);
        exit;
    }
}

/**
 * Log successful access
 */
function log_result_access(PDO $pdo, string $student_id, int $exam_id): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

    $stmt = $pdo->prepare("
        INSERT INTO result_access_logs (student_id, exam_id, ip_address, user_agent)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$student_id, $exam_id, $ip, $user_agent]);
}