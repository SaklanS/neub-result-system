<?php
// /admin/import.php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $exam_id = (int)($_POST['exam_id'] ?? 0);

    if ($exam_id <= 0) {
        $error = "Please select a valid exam.";
    } elseif (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please upload a valid CSV file.";
    } else {

        $fileTmpPath = $_FILES['csv_file']['tmp_name'];

        try {
            $pdo->beginTransaction();

            $handle = fopen($fileTmpPath, 'r');

            // Skip header row
            fgetcsv($handle);

            $totalRows = 0;

            while (($data = fgetcsv($handle)) !== false) {

                // CSV expected format:
                // student_id, course_code, ecr, letter_grade, grade_point, semester_gpa, status

                [$student_id, $course_code, $ecr, $letter_grade, $grade_point, $semester_gpa, $status] = $data;

                // Get course_id
                $courseStmt = $pdo->prepare("
                    SELECT id FROM courses WHERE course_code = ? LIMIT 1
                ");
                $courseStmt->execute([$course_code]);
                $course = $courseStmt->fetch();

                if (!$course) {
                    continue; // skip if course not found
                }

                $course_id = $course['id'];

                // Insert into results (attempt_no default 1)
                $insertResult = $pdo->prepare("
                    INSERT INTO results 
                    (student_id, exam_id, course_id, attempt_no, ecr, letter_grade, grade_point)
                    VALUES (?, ?, ?, 1, ?, ?, ?)
                ");
                $insertResult->execute([
                    $student_id,
                    $exam_id,
                    $course_id,
                    $ecr,
                    $letter_grade,
                    $grade_point
                ]);

                // Upsert semester summary
                $insertSummary = $pdo->prepare("
                    INSERT INTO student_semesters 
                    (student_id, exam_id, semester_gpa, status)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        semester_gpa = VALUES(semester_gpa),
                        status = VALUES(status)
                ");
                $insertSummary->execute([
                    $student_id,
                    $exam_id,
                    $semester_gpa,
                    $status
                ]);

                $totalRows++;
            }

            fclose($handle);

            // Log import
            $logStmt = $pdo->prepare("
                INSERT INTO result_import_logs (exam_id, total_rows)
                VALUES (?, ?)
            ");
            $logStmt->execute([$exam_id, $totalRows]);

            $pdo->commit();

            $message = "Import successful. Total rows: {$totalRows}";

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Import failed.";
        }
    }
}

// Fetch exams (draft only recommended)
$exams = $pdo->query("
    SELECT e.id, e.year, e.term, p.name AS program
    FROM exams e
    JOIN programs p ON p.id = e.program_id
    ORDER BY e.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Import Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Import Results (CSV)</h1>
        <a href="dashboard.php" class="text-blue-600 hover:underline">← Back</a>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-xl shadow">
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Select Exam</label>
                <select name="exam_id" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Exam</option>
                    <?php foreach ($exams as $exam): ?>
                        <option value="<?= $exam['id'] ?>">
                            <?= htmlspecialchars($exam['program']) ?>
                            - <?= $exam['term'] ?> <?= $exam['year'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Upload CSV File</label>
                <input type="file" name="csv_file" accept=".csv" required
                       class="w-full border rounded-lg p-2">
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Import
            </button>

        </form>
    </div>

</div>

</body>
</html>