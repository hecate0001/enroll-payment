<?php
    include "../../../db/config.php";
?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>Enrolled Students</title>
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
                <!-- Logout button at the bottom -->
                <div class="mt-auto pt-8">
                    <button
                        onclick="window.location.href='logout.php';"
                        class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </aside>
        <!-- Main Content -->
        <div class="flex-1 flex justify-center relative pt-10">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 w-full max-w-5xl p-6">
                <div class="flex align-center justify-between">
                    <h1 class="text-2xl font-bold text-white mb-6">Enrolled Students</h1>
                    <form method="POST" class="mb-4 flex justify-end">
                        <input 
                            type="text" 
                            name="search" 
                            vavalue="<?= htmlspecialchars($search) ?>" 
                            placeholder="Search by name or ID..." 
                            class="py-2 px-4 rounded-l-lg border-0 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        />
                        <button 
                            type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-r-lg shadow transition"
                        >
                            Search
                        </button>
                    </form>
                </div>
                <div class="overflow-x-auto max-h-[600px] rounded-lg shadow-lg" style="max-height:600px;">
    <table class="min-w-full bg-gray-900 text-white border border-gray-700 rounded-lg overflow-hidden">
        <thead class="bg-gray-800">
            <tr>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">ID</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Student Number</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Last Name</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">First Name</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Middle Name</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Course</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Date</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Status</th>
                <th class="px-5 py-3 border-b border-gray-700 text-left font-semibold text-sm">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = "SELECT * FROM enrolled";
                $result = mysqli_query($conn, $sql);
                if(mysqli_num_rows($result) > 0){
                    $id = 1;
                    while($row = mysqli_fetch_assoc($result)){
                        echo '
                            <tr class="hover:bg-gray-700 transition-colors duration-200">
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$id.'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$row["student_num"].'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$row["lastName"].'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$row["firstName"].'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$row["middleName"].'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$row["course"].'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">'.$row["created_at"].'</td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm">
                                    <span class="inline-block px-3 py-1 rounded-full bg-green-600 text-xs font-semibold text-gray-100">'.$row["status"].'</span>
                                </td>
                                <td class="px-5 py-3 border-b border-gray-700 text-sm space-x-2">
                                    <button class="bg-red-600 hover:bg-red-700 transition rounded-md px-3 py-1 font-semibold text-white">Remove</button>
                            </tr>
                        ';
                        $id++;
                    }
                } else {
                    echo '
                        <tr>
                            <td colspan="9" class="text-center py-6 text-gray-400 italic">No records found.</td>
                        </tr>
                    ';
                }
            ?>
        </tbody>
    </table>
</div>

            </div>
        </div>
        <!-- Main Content End Bitch -->
    </div>
</body>
</html>