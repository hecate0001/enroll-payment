<?php
include "../../db/config.php";

$search = '';
$searchResults = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty(trim($_POST["search"]))) {
        $search = trim($_POST["search"]);
        $stmt = $conn->prepare("SELECT id, student_num, lastName, firstName, course, status, actions FROM students 
                                WHERE student_num LIKE ? OR lastName LIKE ? OR firstName LIKE ? AND status = 'Approved'");
        $like = "%" . $search . "%";
        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $searchResults = $stmt->get_result();
    }
} else {
    $sql = "SELECT id, student_num, lastName, firstName, course, status, actions FROM students 
            WHERE status = 'Approved'";
    $searchResults = $conn->query($sql);
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>Pre-enrollment Evaluation</title>
</head>
<body>
    <div class="relative min-h-screen w-full flex bg-gray-900">
        <!-- Sidebar -->
        <aside class="w-90 min-h-screen bg-gray-800 border-r border-gray-700 flex flex-col z-20">
            <div class="p-6 flex-1 flex flex-col">
                <h2 class="text-2xl font-bold text-yellow-500 mb-8">Enrollment Panel</h2>
                <nav class="flex flex-col gap-4">
                    <a href="applications.php" class="text-yellow-300 hover:text-white transition">Applications</a>
                    <a href="pre-enrollment.php" class="text-yellow-300 hover:text-white transition">Pre-enrollment Evaluation</a>
                    <a href="sectioning.php" class="text-yellow-300 hover:text-white transition">Sections</a>  
                                    
                </nav>
                <div class="mt-auto pt-8">
                    <button onclick="window.location.href='logout.php';" class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition">
                        Logout
                    </button>
                </div>
            </div>
        </aside>
        <!-- Main Content -->
        <div class="flex-1 flex justify-center relative pt-20">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 w-full max-w-5xl p-6">
                <div class="relative z-10 w-full max-w-5xl p-6">
                    <div class="flex align-center justify-between">
                    <h1 class="text-2xl font-bold text-white mb-6">Pre-enrollment Evaluation</h1>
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
                <div class="overflow-x-auto max-h-[600px] rounded-lg shadow" style="max-height:600px;">
                    <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">ID</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Student Number</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">First Name</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Last Name</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Course</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if ($searchResults && $searchResults->num_rows > 0) {
                                    $id = 1;
                                    while ($row = $searchResults->fetch_assoc()) {
                                        echo '
                                        <tr>
                                            <td class="px-4 py-3 border-b border-gray-700">' . $id . '</td>
                                            <td class="px-4 py-3 border-b border-gray-700">' . htmlspecialchars($row["student_num"]) . '</td>
                                            <td class="px-4 py-3 border-b border-gray-700">' . htmlspecialchars($row["lastName"]) . '</td>
                                            <td class="px-4 py-3 border-b border-gray-700">' . htmlspecialchars($row["firstName"]) . '</td>
                                            <td class="px-4 py-3 border-b border-gray-700">' . htmlspecialchars($row["course"]) . '</td>
                                            <td class="px-4 py-3 border-b border-gray-700">' . htmlspecialchars($row["status"]) . '</td>
                                            <td class="px-4 py-3 border-b border-gray-700 space-x-2">
                                                    <a class="bg-blue-600 px-3 py-2 rounded " href="section.php?student_id= '.$row["id"].'">Enrollment</a> 
                                            </td>
                                        </tr>';
                                        $id++;
                                    }
                                } else {
                                    echo '
                                    <tr>
                                        <td colspan="7" class="px-4 py-3 border-b border-gray-700 text-center text-gray-400">No records found.</td>
                                    </tr>';
                                }
                                ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Main Content End Bitch -->
    </div>

    <div id="evalModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-5xl relative">
        <h2 class="text-xl font-bold text-yellow-500 mb-4">Subjects</h2>
            <div class="overflow-x-auto max-h-[600px] rounded-lg shadow" style="max-height:600px;">
                <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Accountabilities</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">1x1 picture</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">Balance</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">Form 137</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">PSA</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na-->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-700 transition">
                            <td class="px-4 py-3 border-b border-gray-700">Certificate of Good Moral</td>
                            <td class="px-4 py-3 border-b border-gray-700">
                                <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pending</span>
                                <!-- if nag submit na -->
                                <!-- <span class="inline-block px-2 py-1 rounded bg-red-500 text-xs font-semibold text-gray-900">Pass</span> -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex justify-end gap-2 pt-4">
                    <!-- if kaya, yung accept btn,mag show lang pag walang pending -->
                    <button type="button" onclick="document.getElementById('evalModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Accept</button>
                </div>
            </div>
        <button type="button" onclick="document.getElementById('evalModal').classList.add('hidden');" class="absolute top-2 right-2 text-white text-xl">&times;</button>
    </div>
</div>
</body>
</html>