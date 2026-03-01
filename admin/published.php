<?php
// /admin/publish.php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

$message = '';

// Handle publish action
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = (int)($_POST['exam_id'] ?? 0);

    if ($exam_id > 0) {
        $stmt = $pdo->prepare("UPDATE exams SET published = 1 WHERE id = ?");
        $stmt->execute([$exam_id]);
        $message = "Exam published successfully.";
    }
}

// Fetch exams (latest first)
$exams = $pdo->query("
    SELECT e.id, e.year, e.term, p.name AS program, e.published
    FROM exams e
    JOIN programs p ON p.id = e.program_id
    ORDER BY e.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Publish Exam</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Publish Exam</h1>
        <a href="dashboard.php" class="text-blue-600 hover:underline">← Back</a>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
        <table class="min-w-full border">
            <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">Program</th>
                <th class="border px-4 py-2">Year</th>
                <th class="border px-4 py-2">Term</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($exams as $exam): ?>
                <tr class="text-center">
                    <td class="border px-4 py-2"><?= htmlspecialchars($exam['program']) ?></td>
                    <td class="border px-4 py-2"><?= $exam['year'] ?></td>
                    <td class="border px-4 py-2"><?= $exam['term'] ?></td>
                    <td class="border px-4 py-2">
                        <?= $exam['published']
                            ? '<span class="text-green-600 font-semibold">Published</span>'
                            : '<span class="text-yellow-600 font-semibold">Draft</span>' ?>
                    </td>
                    <td class="border px-4 py-2">
                        <?php if (!$exam['published']): ?>
                            <form method="POST">
                                <input type="hidden" name="exam_id" value="<?= $exam['id'] ?>">
                                <button type="submit"
                                        class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                    Publish
                                </button>
                            </form>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>