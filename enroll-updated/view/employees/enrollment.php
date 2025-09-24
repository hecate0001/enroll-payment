<?php
include "../../db/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $studentId = isset($_POST['student_id']) ? (int) $_POST['student_id'] : 0;
    $actionRaw = isset($_POST['action']) ? trim((string)$_POST['action']) : '';

    // Normalize to lowercase for DB values
    $action = strtolower($actionRaw);
    $allowed = ['approved', 'ready_for_printing', 'printing', 'denied'];

    if ($studentId > 0 && in_array($action, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $studentId);
        if ($stmt->execute()) {
            echo json_encode(['ok' => true, 'new_status' => $action]);
            exit;
        }
        echo json_encode(['ok' => false, 'error' => 'Update failed']);
        exit;
    }

    echo json_encode(['ok' => false, 'error' => 'Invalid input']);
    exit;
}

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style.css">
    <title>Application Evaluation</title>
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
            <div class="flex align-center justify-between">
                <h1 class="text-2xl font-bold text-white mb-6">Applications</h1>
            </div>

            <div class="overflow-x-auto max-h-[600px] rounded-lg shadow">
                <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">#</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Last Name</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">First Name</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Middle Name</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Application Date</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT id, lastName, firstName, middleName, created_at, status FROM students ORDER BY created_at DESC";
                    $results = $conn->query($sql);

                    if ($results && $results->num_rows > 0) {
                        $i = 1;
                        while ($row = $results->fetch_assoc()) {
                            $sid = (int)$row['id'];
                            $status = strtolower((string)$row['status']);
                            $badgeClass = 'bg-yellow-500';
                            if ($status === 'printing')            $badgeClass = 'bg-blue-500';
                            if ($status === 'denied')              $badgeClass = 'bg-red-500';
                            if ($status === 'approved')            $badgeClass = 'bg-green-500';
                            if ($status === 'ready_for_printing')  $badgeClass = 'bg-purple-500';

                            // Context-aware actions
                            $buttons = '';
                            if ($status !== 'approved') {
                                $buttons .= "<button type='button' onclick=\"confirmAction('approved', {$sid})\" class='bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-semibold'>Approve</button> ";
                            }
                            if ($status === 'approved') {
                                $buttons .= "<button type='button' onclick=\"confirmAction('ready_for_printing', {$sid})\" class='bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded text-sm font-semibold'>Ready for Printing</button> ";
                            }
                            if ($status === 'ready_for_printing') {
                                $buttons .= "<button type='button' onclick=\"confirmAction('printing', {$sid})\" class='bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold'>Mark as Printing</button> ";
                            }
                            if ($status !== 'denied') {
                                $buttons .= "<button type='button' onclick=\"confirmAction('denied', {$sid})\" class='bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold'>Deny</button> ";
                            }
                            $buttons .= "<a href='../view_form.php?id={$sid}' class='bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm font-semibold'>View</a>";

                            echo '
                            <tr class="hover:bg-gray-700 transition">
                                <td class="px-4 py-3 border-b border-gray-700">'. $i .'</td>
                                <td class="px-4 py-3 border-b border-gray-700">'. e($row["lastName"]) .'</td>
                                <td class="px-4 py-3 border-b border-gray-700">'. e($row["firstName"]) .'</td>
                                <td class="px-4 py-3 border-b border-gray-700">'. e((string)$row["middleName"]) .'</td>
                                <td class="px-4 py-3 border-b border-gray-700">'. e($row["created_at"]) .'</td>
                                <td class="px-4 py-3 border-b border-gray-700">
                                    <span class="inline-block px-2 py-1 rounded '. $badgeClass .' text-xs font-semibold text-gray-900">'. e($status) .'</span>
                                </td>
                                <td class="px-4 py-3 border-b border-gray-700 space-x-2">
                                    <form method="POST" id="form-'. $sid .'" class="inline">
                                        <input type="hidden" name="student_id" value="'. $sid .'">
                                        <input type="hidden" name="action" value="">
                                        '. $buttons .'
                                    </form>
                                </td>
                            </tr>';
                            $i++;
                        }
                    } else {
                        echo '<tr><td colspan="7" class="px-4 py-6 text-center text-yellow-500 font-bold">No Result Found!</td></tr>';
                    }
                    $conn->close();
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function confirmAction(action, id) {
    const labels = {
        approved: 'Approve',
        ready_for_printing: 'Mark as Ready for Printing',
        printing: 'Mark as Printing',
        denied: 'Deny'
    };
    Swal.fire({
        title: `${labels[action]} this application?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: `Yes, ${labels[action]}`,
        reverseButtons: true
    }).then((result) => {
        if (!result.isConfirmed) return;

        const form = document.getElementById(`form-${id}`);
        form.querySelector('input[name="action"]').value = action;

        const fd = new FormData(form);
        fetch(location.href, { method: 'POST', body: fd })
            .then(res => res.json())
            .then(data => {
                if (data.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: `Status changed to ${action.replaceAll('_',' ')}`,
                        confirmButtonColor: '#28a745'
                    }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Update failed',
                        text: data.error || 'Please try again.',
                        confirmButtonColor: '#d33'
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Server error',
                    text: 'Please try again.',
                    confirmButtonColor: '#d33'
                });
            });
    });
}
</script>
</body>
</html>
