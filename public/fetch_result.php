<?php
// /public/fetch_result.php

declare(strict_types=1);
session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

// 1️⃣ Input Validation
$department = trim($_POST['department'] ?? '');
$student_id = trim($_POST['student_id'] ?? '');
$year       = (int)($_POST['year'] ?? 0);
$term       = trim($_POST['term'] ?? '');
$captcha    = (int)($_POST['captcha'] ?? 0);

if ($department === '' || $student_id === '' || $year === 0 || $term === '') {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Invalid input.']);
    exit;
}

// 2️⃣ Math Captcha Check
if (!isset($_SESSION['captcha_answer']) || $captcha !== $_SESSION['captcha_answer']) {
    http_response_code(403);
    echo json_encode(['status' => false, 'message' => 'Wrong captcha answer.']);
    exit;
}
unset($_SESSION['captcha_answer']); // one-time use

try {

    // 3️⃣ Find Exam (Published + Department Filter)
    $examStmt = $pdo->prepare("
        SELECT e.id
        FROM exams e
        JOIN programs p ON p.id = e.program_id
        JOIN departments d ON d.id = p.department_id
        WHERE d.name = ?
        AND e.year = ?
        AND e.term = ?
        AND e.published = 1
        LIMIT 1
    ");
    $examStmt->execute([$department, $year, $term]);
    $exam = $examStmt->fetch();

    if (!$exam) {
        echo json_encode(['status' => false, 'message' => 'Result not published yet.']);
        exit;
    }

    $exam_id = $exam['id'];

    // 4️⃣ Semester Summary
    $summaryStmt = $pdo->prepare("
        SELECT ss.semester_gpa, ss.status, s.name
        FROM student_semesters ss
        JOIN students s ON s.student_id = ss.student_id
        WHERE ss.student_id = ?
        AND ss.exam_id = ?
        LIMIT 1
    ");
    $summaryStmt->execute([$student_id, $exam_id]);
    $summary = $summaryStmt->fetch();

    if (!$summary) {
        echo json_encode(['status' => false, 'message' => 'No result found.']);
        exit;
    }

    // 5️⃣ Subject-wise (Latest Attempt Only)
    $resultStmt = $pdo->prepare("
        SELECT c.course_code, c.title, c.credit,
               r.letter_grade, r.grade_point
        FROM results r
        JOIN courses c ON c.id = r.course_id
        WHERE r.student_id = ?
        AND r.exam_id = ?
        AND r.attempt_no = (
            SELECT MAX(r2.attempt_no)
            FROM results r2
            WHERE r2.student_id = r.student_id
            AND r2.exam_id = r.exam_id
            AND r2.course_id = r.course_id
        )
        ORDER BY c.course_code ASC
    ");
    $resultStmt->execute([$student_id, $exam_id]);
    $subjects = $resultStmt->fetchAll();

    echo json_encode([
        'status' => true,
        'student_name' => $summary['name'],
        'semester_gpa' => $summary['semester_gpa'],
        'semester_status' => $summary['status'],
        'subjects' => $subjects
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Server error.']);
}