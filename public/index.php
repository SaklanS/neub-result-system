<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../storage/php_error.log');
// /public/index.php
session_start();

// 🔢 Simple Math Captcha
$num1 = random_int(1, 9);
$num2 = random_int(1, 9);
$_SESSION['captcha_answer'] = $num1 + $num2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semester Result - NEUB</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-3xl bg-white shadow-xl rounded-2xl p-8">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Semester Result Portal
    </h2>

    <form id="resultForm" class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Department -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Department</label>
            <select name="department" required
                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Select Department</option>
                <option value="CSE">CSE</option>
                <option value="LAW">LAW</option>
                <option value="BBA">Business</option>
                <option value="ENG">English</option>
            </select>
        </div>

        <!-- Student ID -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Student ID</label>
            <input type="text" name="student_id" required
                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Year -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Year</label>
            <input type="number" name="year" min="2000" max="2100" required
                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Term -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Term</label>
            <select name="term" required
                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Select Term</option>
                <option value="Spring">Spring</option>
                <option value="Summer">Summer</option>
                <option value="Fall">Fall</option>
            </select>
        </div>

        <!-- Math Captcha -->
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">
                What is <?php echo $num1 . " + " . $num2; ?> ?
            </label>
            <input type="number" name="captcha" required
                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="md:col-span-2">
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                View Result
            </button>
        </div>

    </form>

    <div id="resultArea" class="mt-8"></div>

</div>

<script src="assets/js/app.js"></script>

</body>
</html>