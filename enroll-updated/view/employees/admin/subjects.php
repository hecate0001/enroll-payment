<?php
include "../../../db/config.php";

$editRow = [];
$swalType = '';
$swalMsg = '';

if (isset($_POST['archive_id'])) {
    $id = $_POST['archive_id'];

    $getStatus = $conn->prepare("SELECT status FROM subjects WHERE id = ?");
    $getStatus->bind_param("i", $id);
    $getStatus->execute();
    $result = $getStatus->get_result();
    $row = $result->fetch_assoc();
    $currentStatus = $row['status'];

    if ($currentStatus === 'available') {
        $newStatus = 'unavailable';
        $newAction = 'show';
    } else {
        $newStatus = 'available';
        $newAction = 'Archive';
    }

    $sql = $conn->prepare("UPDATE subjects SET status = ?, actions = ? WHERE id = ?");
    $sql->bind_param("ssi", $newStatus, $newAction, $id);

    if ($sql->execute()) {
        $swalType = 'success';
        $swalMsg = "Status changed to {$newStatus}!";
        echo "<script>
            setTimeout(() => { window.location.href = window.location.href; }, 2000);
        </script>";
    } else {
        $swalType = 'error';
        $swalMsg = "Error: ".$sql->error;
    }
    $getStatus->close();
}

elseif (isset($_POST['update_id']) && !empty($_POST['update_id'])) {
    $id = $_POST['update_id'];
    $sub_id = $_POST['edit_subject_id'];
    $sub_name = $_POST['edit_subject_name'];

    $errors = [];

    // Validation for Subject ID (letters, numbers, spaces, dash)
    if (empty($sub_id)) {
        $errors[] = "Subject Id is Empty!";
    } elseif (!preg_match('/^[A-Za-z0-9\s\-]+$/', $sub_id)) {
        $errors[] = "Subject Id contains invalid characters!";
    } else {
        // Check for duplicate, excluding current record
        $check = $conn->prepare("SELECT id FROM subjects WHERE sub_id = ? AND id != ?");
        $check->bind_param("si", $sub_id, $id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = "Subject Id already exists!";
        }
        $check->close();
    }

    // Validation for Subject Name (letters, numbers, spaces, dash, comma)
    if (empty($sub_name)) {
        $errors[] = "Subject Name is Empty!";
    } elseif (!preg_match('/^[A-Za-z0-9\s,\-]+$/', $sub_name)) {
        $errors[] = "Subject Name contains invalid characters!";
    }

    if (empty($errors)) {
        $sql = $conn->prepare("UPDATE subjects SET sub_id=?, sub_name=? WHERE id=?");
        $sql->bind_param("ssi", $sub_id, $sub_name, $id);

        if ($sql->execute()) {
            $swalType = 'success';
            $swalMsg = "Subject updated successfully!";
        } else {
            $swalType = 'error';
            $swalMsg = "Error: " . $sql->error;
        }
        $sql->close();
    } else {
        $swalType = 'error';
        $swalMsg = implode("<br>", $errors);
    }
}

elseif (isset($_POST["subject_id"], $_POST["subject_name"])) {
    $sub_id = $_POST["subject_id"];
    $sub_name = $_POST["subject_name"];

    $errors = [];

    // Validation for Subject ID (letters, numbers, spaces, dash)
    if (empty($sub_id)) {
        $errors[] = "Subject Id is Empty!";
    } elseif (!preg_match('/^[A-Za-z0-9\s\-]+$/', $sub_id)) {
        $errors[] = "Subject Id contains invalid characters!";
    } else {
        // Check for duplicate
        $check = $conn->prepare("SELECT id FROM subjects WHERE sub_id = ?");
        $check->bind_param("s", $sub_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = "Subject Id already exists!";
        }
        $check->close();
    }

    // Validation for Subject Name (letters, numbers, spaces, dash, comma)
    if (empty($sub_name)) {
        $errors[] = "Subject Name is Empty!";
    } elseif (!preg_match('/^[A-Za-z0-9\s,\-]+$/', $sub_name)) {
        $errors[] = "Subject Name contains invalid characters!";
    }

    if (empty($errors)) {
        $sql = $conn->prepare("INSERT INTO subjects(sub_id, sub_name) VALUES (?, ?)");
        $sql->bind_param("ss", $sub_id, $sub_name);

        if ($sql->execute()) {
            $swalType = 'success';
            $swalMsg = "Subject Added Successfully!";
        } else {
            $swalType = 'error';
            $swalMsg = "Error: " . $sql->error;
        }
        $sql->close();
    } else {
        $swalType = 'error';
        $swalMsg = implode("<br>", $errors);
    }
}

if (isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];
    $getSubject = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
    $getSubject->bind_param("i", $id);
    $getSubject->execute();
    $result = $getSubject->get_result();
    $editRow = $result->fetch_assoc();
    $getSubject->close();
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
            <div class="mt-auto pt-8">
                <button onclick="window.location.href='logout.php';"
                        class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition">
                    Logout  
                </button>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex justify-center relative pt-20">
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="relative z-10 w-full max-w-5xl p-6">
        <h1 class="text-2xl font-bold text-white mb-6">Subjects</h1>
        <div class="flex align-center justify-between pb-6">
            <form method="GET" class="mb-4 flex justify-end">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                    placeholder="Search subject..." 
                    class="py-2 px-4 rounded-l-lg border-0 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
                <button 
                    type="submit" 
                    class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-r-lg shadow transition"
                >
                    Search
                </button>
            </form>
            <button onclick="document.getElementById('addModal').classList.remove('hidden');" 
                class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold px-4 rounded-lg shadow transition">
                Add Subject
            </button>
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-[600px] rounded-lg shadow">
            <table class="min-w-[900px] w-full bg-gray-800 text-white border border-gray-700">
                <thead>
                    <tr>
                        <th class="px-4 py-3 border-b border-gray-700 text-left">Subject ID</th>
                        <th class="px-4 py-3 border-b border-gray-700 text-left">Subject Name</th>
                        <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                        <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $search = $_GET['search'] ?? '';

                        $sql = "SELECT * FROM subjects";
                        $params = [];
                        $types = "";

                        // Add search condition if keyword is provided
                        if (!empty($search)) {
                            $sql .= " WHERE sub_id LIKE ? OR sub_name LIKE ?";
                            $like = "%" . $search . "%";
                            $params[] = &$like;
                            $params[] = &$like;
                            $types .= "ss";
                        }

                        $stmt = $conn->prepare($sql);
                        if (!empty($params)) {
                            array_unshift($params, $types);
                            call_user_func_array([$stmt, 'bind_param'], $params);
                        }
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '
                                    <tr class="hover:bg-gray-700 transition">
                                        <td class="px-4 py-3 border-b border-gray-700">'.$row["sub_id"].'</td>
                                        <td class="px-4 py-3 border-b border-gray-700">'.$row["sub_name"].'</td>
                                        <td class="px-4 py-3 border-b border-gray-700">
                                            <span class="inline-block px-2 py-1 rounded bg-green-500 text-xs font-semibold text-gray-900">'.$row["status"].'</span>
                                        </td>
                                        <td class="px-4 py-3 border-b border-gray-700 space-x-2">
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="archive_id" value="'.$row["id"].'">
                                                <button type="submit" class="bg-yellow-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold">'.$row["actions"].'</button>
                                            </form>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="edit_id" value="'.$row["id"].'">
                                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold">Edit</button>
                                            </form>
                                        </td>
                                    </tr>
                                ';
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-yellow-600 py-4'>No Subjects Found</td></tr>";
                        }
                        ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 <?php 
    echo (isset($_POST['course_code']) && $swalType == 'error') ? '' : 'hidden'; 
?>">
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-md relative">
        <h2 class="text-xl font-bold text-yellow-500 mb-4">Add Subject</h2>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-white mb-2">Subject ID</label>
                <input type="text" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="subject_id">
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Subject Name</label>
                <input type="text" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="subject_name">
            </div> 
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Add</button>
            </div>
        </form>
        <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="absolute top-2 right-2 text-white text-xl">&times;</button>
    </div>
</div>




<div id="editModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center transition-all duration-300 ease-in-out <?= (isset($_POST['edit_id']) || (isset($_POST['update_id']) && $swalType === 'error')) ? '' : 'hidden' ?>">
    <div class="relative bg-gray-800 text-white rounded-xl shadow-2xl w-full max-w-lg p-8 border border-gray-700">

        <!-- Close Button -->
        <button onclick="document.getElementById('editModal').classList.add('hidden')" class="absolute top-3 right-4 text-white text-2xl hover:text-red-500 transition">&times;</button>

        <h2 class="text-2xl font-bold text-yellow-400 mb-6 text-center"> Edit Subject</h2>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="update_id" value="<?= $editRow['id'] ?? '' ?>">

            <div>
                <label class="block text-sm mb-1 text-gray-300">Subject ID</label>
                <input type="text" name="edit_subject_id" value="<?= $editRow['sub_id'] ?? '' ?>"
                    class="w-full px-4 py-2 rounded-lg bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-yellow-400 focus:outline-none" />
            </div>

            <div>
                <label class="block text-sm mb-1 text-gray-300">Subject Name</label>
                <input type="text" name="edit_subject_name" value="<?= $editRow['sub_name'] ?? '' ?>"
                    class="w-full px-4 py-2 rounded-lg bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-yellow-400 focus:outline-none" />
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
                    class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition text-white font-semibold">Cancel</button>

                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold px-4 py-2 rounded-lg transition">Save</button>
            </div>
        </form>
    </div>
</div>


<?php if (!empty($swalType) && !empty($swalMsg)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: '<?php echo $swalType; ?>',
        title: '<?php echo strip_tags($swalMsg); ?>',
        showConfirmButton: false,
        timer: 1800
    });
});
</script>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const subIdPattern = /^[A-Za-z0-9\s\-]+$/;   // space + dash allowed
        const namePattern  = /^[A-Za-z0-9\s,\-]+$/; // space + comma + dash allowed


        function validateField(field, label) {
            return field && field.value.trim() === "" ? `${label} is required.<br>` : "";
        }

        function validateSubjectId(field, label) {
            if (!field) return "";
            const value = field.value.trim();
            if (value === "") return `${label} is required.<br>`;
            if (!subIdPattern.test(value)) return `${label} contains invalid characters.<br>`;
            return "";
        }

        function validateSubjectName(field, label) {
            if (!field) return "";
            const value = field.value.trim();
            if (value === "") return `${label} is required.<br>`;
            if (!namePattern.test(value)) return `${label} contains invalid characters.<br>`;
            return "";
        }

        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', e => {
                const isAddForm = form.querySelector('[name="subject_id"]');
                const isEditForm = form.querySelector('[name="edit_subject_id"]');

                if (isAddForm || isEditForm) {
                    let msg = "";

                    // Add Form Fields
                    const subId = form.querySelector('[name="subject_id"]');
                    const subName = form.querySelector('[name="subject_name"]');

                    // Edit Form Fields
                    const editSubId = form.querySelector('[name="edit_subject_id"]');
                    const editSubName = form.querySelector('[name="edit_subject_name"]');

                    msg += validateSubjectId(subId, "Subject ID");
                    msg += validateSubjectName(subName, "Subject Name");

                    msg += validateSubjectId(editSubId, "Subject ID");
                    msg += validateSubjectName(editSubName, "Subject Name");

                    if (msg !== "") {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            html: msg,
                            showConfirmButton: true
                        });
                    }
                }
            });
        });
    });
</script>

</body>
</html>