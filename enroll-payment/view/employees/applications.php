<?php
    include "../../db/config.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['student_id']) && isset($_POST['action'])) {
        $id = $_POST['student_id'];
        $action = $_POST['action'];

        
        if ($action === 'Approved' || $action === 'Denied') {
            $stmt = $conn->prepare("UPDATE students SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $action, $id);
            $stmt->execute();
            }
        }
    }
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
                <div class="overflow-x-auto max-h-[600px] rounded-lg shadow-lg border border-gray-700" style="max-height:600px;">
  <table class="min-w-full bg-gray-900 text-gray-100 rounded-lg">
    <thead>
      <tr>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">ID</th>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">Last Name</th>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">First Name</th>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">Middle Name</th>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">Application Date</th>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">Status</th>
        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wide">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $sql = "SELECT id, lastName, firstName, middleName, created_at, status FROM students";
        $results = mysqli_query($conn, $sql);

        if (mysqli_num_rows($results) > 0) {
          $id = 1;
          while ($row = mysqli_fetch_assoc($results)) {
            // Format date nicely
            $formattedDate = date('M d, Y', strtotime($row["created_at"]));

            // Status colors: you can adjust these or add more statuses
            $status = strtolower($row["status"]);
            $statusColor = match($status) {
              'approved' => 'bg-green-500 text-gray-900',
              'denied' => 'bg-red-600 text-white',
              'pending' => 'bg-yellow-400 text-gray-900',
              default => 'bg-gray-500 text-gray-900',
            };

            echo '
              <tr class="border-b border-gray-700 hover:bg-gray-800 transition duration-200 ease-in-out">
                <td class="px-6 py-4 font-medium whitespace-nowrap">' . $id . '</td>
                <td class="px-6 py-4 whitespace-nowrap">' . htmlspecialchars($row["lastName"]) . '</td>
                <td class="px-6 py-4 whitespace-nowrap">' . htmlspecialchars($row["firstName"]) . '</td>
                <td class="px-6 py-4 whitespace-nowrap">' . htmlspecialchars($row["middleName"]) . '</td>
                <td class="px-6 py-4 whitespace-nowrap">' . $formattedDate . '</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ' . $statusColor . '">' . ucfirst($status) . '</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap space-x-2">
                  <form method="POST" id="form-' . $row["id"] . '">
                    <input type="hidden" name="student_id" value="' . $row["id"] . '">
                    <input type="hidden" name="action" value="">
                    <button type="button" onclick="confirmAction(\'Approved\', ' . $row["id"] . ')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded-lg text-sm font-semibold transition">Approve</button>
                    <button type="button" onclick="confirmAction(\'Denied\', ' . $row["id"] . ')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded-lg text-sm font-semibold transition">Deny</button>
                    <a href="../view_form.php?id=' . $row["id"] . '" class="bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded-lg text-sm font-semibold transition inline-block">View</a>
                  </form>
                </td>
              </tr>
            ';
            $id++;
          }
        } else {
          echo '
            <tr>
              <td colspan="7" class="text-center py-6 text-yellow-400 font-semibold">No Result Found!</td>
            </tr>
          ';
        }
        $conn->close();
      ?>
    </tbody>
  </table>
</div>

            </div>
        </div>
        <!-- Main Content End Bitch -->
    </div>
   <script>
    function confirmAction(action, id) {
        Swal.fire({
            title: `Are you sure you want to ${action.toLowerCase()} this application?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'Approved' ? '#3085d6' : '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: `Yes, ${action}`,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById(`form-${id}`);
                form.querySelector('input[name="action"]').value = action;

                const fd = new FormData(form);
                fetch(location.href, { method: 'POST', body: fd })
                    .then(() => {
                        Swal.fire({
                            icon: action === 'Approved' ? 'success' : 'error',
                            title: action === 'Approved' ? 'Application Approved' : 'Application Denied',
                            text: `Student has been ${action.toLowerCase()}.`,
                            confirmButtonColor: action === 'Approved' ? '#28a745' : '#d33'
                        }).then(() => {
                            window.location.href = window.location.pathname;
                        });
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server error',
                            text: 'Failed to update status. Please try again.',
                            confirmButtonColor: '#d33'
                        });
                    });
            }
        });
    }
</script>


</body>
</html>