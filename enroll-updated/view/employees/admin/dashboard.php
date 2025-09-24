<?php
include "../../../db/config.php";

    $applicantsQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
    $applicants = mysqli_fetch_assoc($applicantsQuery)['total'] ?? 0;

    $coursesQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT TRIM(UPPER(course_code))) AS total FROM courses");
    $courses = mysqli_fetch_assoc($coursesQuery)['total'] ?? 0;

    $subjectsQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT TRIM(UPPER(sub_id))) AS total FROM subjects");
    $subjects = mysqli_fetch_assoc($subjectsQuery)['total'] ?? 0;

    $enrolledQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM enrolled");
    $enrolled = mysqli_fetch_assoc($enrolledQuery)['total'] ?? 0;
?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="relative min-h-screen w-full flex bg-gray-900">
        <!-- Sidebar -->
       <aside class="w-90 min-h-screen bg-gray-800 border-r border-gray-700 flex flex-col z-20">
            <div class="p-6 flex-1 flex flex-col">
                <h2 class="text-2xl font-bold text-yellow-500 mb-8">Admin Panel</h2>
                <nav class="flex flex-col gap-4">
                    <a href="dashboard.php" class="text-yellow-300 hover:text-white transition">Dashboard</a>
                    <a href="applications.php" class="text-yellow-300 hover:text-white transition">Applications</a>
                    <a href="transaction.php" class="text-yellow-300 hover:text-white transition">Transactions</a>
                    <a href="enrolled.php" class="text-yellow-300 hover:text-white transition">Enrolled Students</a>  
                    <hr>
                    <h2 class="text-2xl font-bold text-yellow-500 mb-6">Programs</h2>
                    <a href="courses.php" class="text-yellow-300 hover:text-white transition">Courses</a>
                    <a href="subjects.php" class="text-yellow-300 hover:text-white transition">Subjects</a>
                    <a href="sections.php" class="text-yellow-300 hover:text-white transition">Sections</a>
                </nav>
                <div class="mt-auto pt-8">
                    <button
                        onclick="window.location.href='logout.html';"
                        class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </aside>
        <!-- Main Content -->
        <div class="flex-1 flex items-center justify-center relative">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full max-w-6xl p-10">
                <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                    <span class="text-5xl font-extrabold text-yellow-400 mb-4"><?php echo $applicants; ?></span>
                    <span class="text-xl text-gray-200">Total Applicants</span>
                </div>
                <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                    <span class="text-5xl font-extrabold text-green-400 mb-4"><?php echo $enrolled;?></span>
                    <span class="text-xl text-gray-200">Enrolled Students</span>
                </div>
                <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                    <span class="text-5xl font-extrabold text-red-400 mb-4">0</span>
                    <span class="text-xl text-gray-200">Pending Transactions</span>
                </div>
                <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                    <span class="text-5xl font-extrabold text-blue-400 mb-4"><?php echo $courses; ?></span>
                    <span class="text-xl text-gray-200">Total Courses</span>
                </div>
                <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                    <span class="text-5xl font-extrabold text-purple-400 mb-4"><?php echo $subjects; ?></span>
                    <span class="text-xl text-gray-200">Total Subjects</span>
                </div>
                <div class="bg-gray-800 rounded-2xl shadow-lg p-10 flex flex-col items-center border-2 border-gray-700 min-h-[180px]">
                    <span class="text-5xl font-extrabold text-pink-400 mb-4">0</span>
                    <span class="text-xl text-gray-200">Pre-enrollment Evaluation</span>
                </div>
            </div>
        </div>
        <!-- Main Content End Bitch -->
    </div>
</body>
</html>