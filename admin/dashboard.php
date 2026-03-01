<?php
// /admin/dashboard.php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

// Basic stats
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalExams    = $pdo->query("SELECT COUNT(*) FROM exams")->fetchColumn();
$totalResults  = $pdo->query("SELECT COUNT(*) FROM results")->fetchColumn();

$recentExams = $pdo->query("
    SELECT e.id, e.year, e.term, p.name AS program, e.published
    FROM exams e
    JOIN programs p ON p.id = e.program_id
    ORDER BY e.created_at DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Admin Dashboard</h1>
        <a href="logout.php" class="text-red-600 hover:underline">Logout</a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-gray-600">Total Students</h3>
            <p class="text-2xl font-bold"><?= $totalStudents ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-gray-600">Total Exams</h3>
            <p class="text-2xl font-bold"><?= $totalExams ?></p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-gray-600">Total Results</h3>
            <p class="text-2xl font-bold"><?= $totalResults ?></p>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex gap-4 mb-8">
        <a href="import.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Import Results
        </a>
        <a href="publish.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            Publish Exam
        </a>
    </div>

    <!-- Recent Exams -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-4">Recent Exams</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full border">
                <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Program</th>
                    <th class="border px-4 py-2">Year</th>
                    <th class="border px-4 py-2">Term</th>
                    <th class="border px-4 py-2">Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentExams as $exam): ?>
                    <tr class="text-center">
                        <td class="border px-4 py-2"><?= htmlspecialchars($exam['program']) ?></td>
                        <td class="border px-4 py-2"><?= $exam['year'] ?></td>
                        <td class="border px-4 py-2"><?= $exam['term'] ?></td>
                        <td class="border px-4 py-2">
                            <?= $exam['published'] ? 
                                '<span class="text-green-600 font-semibold">Published</span>' : 
                                '<span class="text-yellow-600 font-semibold">Draft</span>' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>