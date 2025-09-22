<?php
session_start();
include "../../../db/config.php";

// Handle "Start Transaction" GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['transaction']) && $_GET['transaction'] !== '') {
    $student_num = trim($_GET['transaction']);

    // First look up the student in enrollment and link fee_settings if exists
    $stmt = $conn->prepare("
        SELECT 
            e.id AS enrollment_id,
            e.student_num,
            e.firstName,
            e.lastName,
            e.course,
            f.id AS fee_id
        FROM enrollment e
        LEFT JOIN fee_settings f ON f.enrollment_id = e.id
        WHERE e.student_num = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $student_num);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();

    if ($student) {
        $_SESSION['transaction_student'] = [
            'enrollment_id' => (int)$student['enrollment_id'],
            'student_num'   => $student['student_num'],
            'name'          => $student['firstName'] . ' ' . $student['lastName'],
            'course'        => $student['course'],
            'fee_id'        => $student['fee_id'] ? (int)$student['fee_id'] : null
        ];

        // Redirect to payment page (you can handle fee setup there if fee_id is null)
        header("Location: payment.php");
        exit;
    } else {
        $error = "Student not found.";
    }
}

// Handle search and list logic
$search = trim($_GET['search'] ?? '');
$pid    = isset($_GET['pid']) ? intval($_GET['pid']) : 0;

if ($pid > 0) {
    // Detail view for a single payment
    $sql = "
        SELECT p.id, p.amount, p.paid_at,
               e.student_num, e.firstName, e.middleName, e.lastName, e.course, e.status,
               b.balance
        FROM payments p
        LEFT JOIN enrollment e ON p.student_id = e.id
        LEFT JOIN balance b ON e.id = b.enrollment_id
        WHERE p.id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $pid);
} else {
    // Full list or filtered list
    $sql = "
        SELECT p.id, p.amount, p.paid_at,
               e.student_num, e.firstName, e.middleName, e.lastName, e.course, e.status,
               b.balance
        FROM payments p
        LEFT JOIN enrollment e ON p.student_id = e.id
        LEFT JOIN balance b ON e.id = b.enrollment_id
        WHERE 1
    ";
    $types  = '';
    $params = [];

    if ($search !== '') {
        $sql .= " AND e.student_num LIKE ?";
        $params[] = '%' . $search . '%';
        $types   .= 's';
    }

    $sql .= " ORDER BY p.paid_at DESC";
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <title>Transactions</title>
</head>
<body class="bg-gray-900 text-white font-sans leading-relaxed tracking-wide">

    <!-- Top Bar -->
    <div class="w-full p-4 bg-gray-800 shadow-md flex justify-between items-center">
        <h1 class="text-xl font-bold text-yellow-400">Enrollment Transaction Portal</h1>
        <button onclick="window.location.href='logout.html';" class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded shadow">
            Logout
        </button>
    </div>

    <!-- Page Content -->
    <main class="px-6 py-8 max-w-7xl mx-auto">
        
        <!-- Transaction Box -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-lg mb-8">
            <h2 class="text-2xl font-bold text-white mb-4 text-center">Start New Transaction</h2>
            <form method="GET" class="flex flex-col sm:flex-row items-center gap-4">
                <input
                    type="text"
                    name="transaction"
                    value="<?= htmlspecialchars($_GET['transaction'] ?? '') ?>"
                    placeholder="Enter Student Number"
                    required
                    class="w-full sm:w-auto flex-grow px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                />
                <button 
                    type="submit"
                    class="px-6 py-2 bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold rounded-lg transition-all shadow"
                >
                    Start Transaction
                </button>
            </form>
            <?php if (!empty($error)): ?>
                <div class="mt-4 w-full sm:w-auto px-4 py-2 rounded-lg bg-red-600 text-white">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Search & Table Header -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-4 gap-4">
            <h3 class="text-2xl font-bold text-white">Transaction History</h3>
            <form method="GET" class="flex">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                    placeholder="Search Student Number..." 
                    class="py-2 px-4 rounded-l-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500"
                />
                <button 
                    type="submit" 
                    class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-r-lg shadow"
                >
                    Search
                </button>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="overflow-auto rounded-xl shadow-md border border-gray-700">
            <table class="min-w-full bg-gray-800 text-sm">
                <thead class="bg-gray-700 text-yellow-400">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Student Number</th>
                        <th class="px-4 py-3 text-left">Last Name</th>
                        <th class="px-4 py-3 text-left">First Name</th>
                        <th class="px-4 py-3 text-left">Middle Name</th>
                        <th class="px-4 py-3 text-left">Course</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-white">
<?php if ($result->num_rows > 0): ?>
    <?php while ($payment = $result->fetch_assoc()): ?>
        <tr class="hover:bg-gray-700 transition">
            <td class="px-4 py-3 border-b border-gray-700"><?= htmlspecialchars($payment["id"]) ?></td>
            <td class="px-4 py-3 border-b border-gray-700"><?= htmlspecialchars($payment["student_num"]) ?></td>
            <td class="px-4 py-3 border-b border-gray-700"><?= htmlspecialchars($payment["lastName"]) ?></td>
            <td class="px-4 py-3 border-b border-gray-700"><?= htmlspecialchars($payment["firstName"]) ?></td>
            <td class="px-4 py-3 border-b border-gray-700"><?= htmlspecialchars($payment["middleName"]) ?></td>
            <td class="px-4 py-3 border-b border-gray-700"><?= htmlspecialchars($payment["course"] ?? '') ?></td>
            <td class="px-4 py-3 border-b border-gray-700">
                <span class="inline-block px-3 py-1 bg-green-500 text-gray-900 font-semibold text-xs rounded-full">
                    <?= htmlspecialchars($payment["status"] ?? '') ?>
                </span>
            </td>
            <td class="px-4 py-3 border-b border-gray-700">
                <a href="?pid=<?= $payment["id"] ?>" 
                                      class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded text-sm shadow">
                   Payment
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="8" class="text-center p-4">No payments found.</td></tr>
<?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Optional Modal (Hidden by default) -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl max-w-md w-full">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Start New Transaction</h2>
            <button onclick="document.getElementById('addModal').classList.add('hidden');" class="mt-4 bg-red-500 hover:bg-red-600 text-white font-bold px-4 py-2 rounded">
                Close
            </button>
        </div>
    </div>

</body>
</html>
