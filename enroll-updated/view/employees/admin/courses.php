<?php
include "../../../db/config.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');

function json_response(array $payload, int $status=200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload);
    exit;
}

function validate_course_input(mysqli $conn, array $data, bool $isUpdate=false): array {
    $errors = [];


    $courseCode  = strtoupper(trim((string)($data['course_code'] ?? '')));
    $courseName  = trim((string)($data['course_name'] ?? ''));
    $id          = (int)($data['id'] ?? 0);


    if ($courseCode === '')  $errors[] = 'Course code is required.';
    if ($courseName === '')  $errors[] = 'Course name is required.';

    if (!preg_match('/^[A-Z0-9]{2,10}$/', $courseCode)) $errors[] = 'Course code must be 2–10 uppercase alphanumeric characters.';
    if (mb_strlen($courseName) < 2 || mb_strlen($courseName) > 100) $errors[] = 'Course name must be 2–100 characters.';


    $checkQuery = "SELECT id FROM courses WHERE course_code = ?".($isUpdate ? " AND id <> ?" : "");
    $stmt = $conn->prepare($checkQuery);
    $isUpdate ? $stmt->bind_param("si", $courseCode, $id) : $stmt->bind_param("s", $courseCode);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = 'Course code already exists.';
    $stmt->close();

    return $errors;
}

// Archive Handler
if (isset($_POST['archive_id'])) {
    $ajax = isset($_POST['ajax']);
    $id = (int)$_POST['archive_id'];

    $stmt = $conn->prepare("SELECT status FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute(); $stmt->bind_result($currentStatus);
    if (!$stmt->fetch()) {
        $stmt->close();
        $ajax ? json_response(['ok'=>false, 'errors'=>['Course not found']], 404) :
        exit("<p class='text-red-500 font-bold'>Course not found</p>");
    }
    $stmt->close();

    $newStatus = ($currentStatus === 'active') ? 'inactive' : 'active';
    $newAction = ($currentStatus === 'active') ? 'Show' : 'Archive';

    $sql = $conn->prepare("UPDATE courses SET status = ?, actions = ? WHERE id = ?");
    $sql->bind_param("ssi", $newStatus, $newAction, $id);
    $sql->execute();
    $ajax ? json_response(['ok'=>true, 'id'=>$id, 'status'=>$newStatus, 'action'=>$newAction]) :
    exit("<p class='text-green-500 font-bold'>Status changed to {$newStatus}!</p>");
}

// Edit Handler
elseif (isset($_POST['save_edit'])) {
    $ajax = isset($_POST['ajax']);
    $data = [
        'id' => (int)$_POST["edit_id"],

        'course_code' => $_POST["edit_course_code"],
        'course_name' => $_POST["edit_course"]
    ];
    $errors = validate_course_input($conn, $data, true);

    if (!empty($errors)) {
        $ajax ? json_response(['ok'=>false, 'errors'=>$errors], 422) :
        exit(implode("<br>", array_map('htmlspecialchars', $errors)));
    }

    $sql = $conn->prepare("UPDATE courses SET course_code = ?, course_name = ? WHERE id = ?");
    $sql->bind_param("ssi", $data['course_code'],  $data['course_name'], $data['id']);
    $sql->execute();
    $ajax ? json_response(['ok'=>true, 'id'=>$data['id']]) :
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Add Handler
elseif (isset($_POST["add_course"])) {
    $ajax = isset($_POST['ajax']);
    $data = [
        'course_code' => $_POST["course_code"],
        'course_name' => $_POST["course_name"]
    ];
    $errors = validate_course_input($conn, $data, false);

    if (!empty($errors)) {
        $ajax ? json_response(['ok'=>false, 'errors'=>$errors], 422) :
        exit(implode("<br>", array_map('htmlspecialchars', $errors)));
    }

    $sql = $conn->prepare("INSERT INTO courses(course_code, course_name, status, actions) VALUES (?, ?,  'active', 'Archive')");
    $sql->bind_param("ss", $data['course_code'],  $data['course_name']);
    $sql->execute();
    $ajax ? json_response(['ok'=>true, 'id'=>$conn->insert_id]) :
    exit("<p class='text-green-500 font-bold'>Course Added Successfully!</p>");
}
?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-900">

<div class="relative min-h-screen w-full flex">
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
                <button onclick="window.location.href='logout.php';" class="w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition">
                    Logout
                </button>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex justify-center relative">
        <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center opacity-25 pointer-events-none"></div>
        <div class="relative z-10 w-full max-w-5xl p-6">
            <h1 class="text-2xl font-bold text-white mb-6">Courses</h1>
            <div class="flex items-center justify-between pb-6">
                <form method="GET" class="mb-4 flex justify-end">
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                        placeholder="Search course..." 
                        class="py-2 px-4 rounded-l-lg border-0 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                    <button 
                        type="submit" 
                        class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-r-lg shadow transition"
                    >
                        Search
                    </button>
                </form>
                <button onclick="document.getElementById('addModal').classList.remove('hidden');" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-lg shadow transition">
                    Add Course
                </button>
            </div>

            <div class="overflow-x-auto max-h-[600px] rounded-lg shadow">
                <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Course Code</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Course Name</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Prepared search (optional improvement)
                        $search = trim($_GET['search'] ?? '');
                        if ($search !== '') {
                            $like = "%$search%";
                            $stmt = $conn->prepare("SELECT id, course_code, course_name, status, actions 
                                                    FROM courses 
                                                    WHERE course_code LIKE ? OR course_name LIKE ? 
                                                    ORDER BY course_code");
                            $stmt->bind_param("ss", $like, $like);
                            $stmt->execute();
                            $result = $stmt->get_result();
                        } else {
                            $result = $conn->query("SELECT id, course_code, course_name, status, actions FROM courses ORDER BY course_code");
                        }

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status = htmlspecialchars($row['status']);
                                $badgeClass = $status === 'active' ? 'bg-green-500 text-gray-900' : 'bg-gray-500 text-white';
                                echo '
                                    <tr class="hover:bg-gray-700 transition">
                                        <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($row["course_code"]).'</td>
                                        <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($row["course_name"]).'</td>
                                        <td class="px-4 py-3 border-b border-gray-700">
                                            <span class="inline-block px-2 py-1 rounded '.$badgeClass.' text-xs font-semibold">'. $status .'</span>
                                        </td>
                                        <td class="px-4 py-3 border-b border-gray-700 space-x-2">
                                            <form method="POST" class="inline archive-course-form" style="display:inline;">
                                                <input type="hidden" name="archive_id" value="'.(int)$row["id"].'">
                                                <button type="submit" class="bg-yellow-600 font-bold hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold">'.htmlspecialchars($row["actions"]).'</button>
                                            </form>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="edit_id" value="'.(int)$row["id"].'">
                                                <input type="hidden" name="edit_course_code" value="'.htmlspecialchars($row["course_code"]).'">
                                                <input type="hidden" name="edit_course" value="'.htmlspecialchars($row["course_name"]).'">
                                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold">Edit</button>
                                            </form>
                                        </td>
                                    </tr>
                                ';
                            }
                            if (isset($stmt)) { $stmt->close(); }
                        } else {
                            echo "<tr><td colspan='5' class='text-center text-yellow-600 py-4'>No Result Found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-md relative">
        <h2 class="text-xl font-bold text-yellow-500 mb-4">Add Course</h2>
        <form method="POST" id="addCourseForm" novalidate>
            <input type="hidden" name="add_course" value="1">
            <div class="mb-4">
                <label class="block text-white mb-2">Course Code (ex. BSIT, BSCE)</label>
                <input type="text" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600" name="course_code" value="<?= htmlspecialchars($_POST['course_code'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Course Name</label>
                <input type="text" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600" name="course_name" value="<?= htmlspecialchars($_POST['course_name'] ?? '') ?>">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Add</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Course Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 <?php echo isset($_POST['edit_id']) ? '' : 'hidden'; ?>">
    <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-md relative">
        <h2 class="text-xl font-bold text-yellow-500 mb-4">Edit Course</h2>
        <form method="POST" id="editCourseForm" novalidate>
            <input type="hidden" name="edit_id" value="<?php echo isset($_POST['edit_id']) ? (int)$_POST['edit_id'] : ''; ?>">
            <input type="hidden" name="save_edit" value="1">
            <div class="mb-4">
                <label class="block text-white mb-2">Course Code (ex. BSIT, BSCE)</label>
                <input type="text" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600" 
                       name="edit_course_code" 
                       value="<?php echo htmlspecialchars($_POST['edit_course_code'] ?? ''); ?>">
            </div>
            <div class="mb-4">
                <label class="block text-white mb-2">Course Name</label>
                <input type="text" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600" 
                       name="edit_course" 
                       value="<?php echo htmlspecialchars($_POST['edit_course'] ?? ''); ?>">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden');" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Cancel
                </button>
                <button type="submit" name="save_edit" 
                        class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const addForm = document.getElementById('addCourseForm');
  const editForm = document.getElementById('editCourseForm');
  const archiveForms = document.querySelectorAll('form.archive-course-form');

  const escapeHtml = (s) => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  const validateClient = (payload) => {
    const errs = [];
    const code = (payload.course_code || '').trim().toUpperCase();
    const name = (payload.course_name || '').trim();

    if (!code) errs.push('Course code is required.');
    if (!name) errs.push('Course name is required.');
    if (code && !/^[A-Z0-9]{2,10}$/.test(code)) errs.push('Course code must be 2–10 uppercase alphanumeric characters.');
    if (name && (name.length < 2 || name.length > 100)) errs.push('Course name must be 2–100 characters.');

    return errs;
  };

  const postForm = async (form) => {
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Saving...';
    }

    const fd = new FormData(form);
    fd.append('ajax', '1');

    try {
      const res = await fetch(location.href, { method: 'POST', body: fd });
      const ct = (res.headers.get('content-type') || '').toLowerCase();
      if (!ct.includes('application/json')) {
        const text = await res.text();
        throw new Error(text.slice(0, 800));
      }

      const data = await res.json();
      if (!data.ok) {
        const errs = (data.errors || ['Something went wrong']).map(e => `<li>${escapeHtml(e)}</li>`).join('');
        await Swal.fire({
          icon: 'error',
          title: 'Validation failed',
          html: `<ul class="text-left">${errs}</ul>`,
          confirmButtonColor: '#eab308'
        });
        return;
      }

      await Swal.fire({
        icon: 'success',
        title: 'Done',
        text: 'Changes saved successfully.',
        timer: 1200,
        showConfirmButton: false
      });
    // Close modals before reload
    document.getElementById('addModal')?.classList.add('hidden');
    document.getElementById('editModal')?.classList.add('hidden');
    setTimeout(() => window.location.href = window.location.pathname, 1200);
    } catch (err) {
      await Swal.fire({
        icon: 'error',
        title: 'Server error',
        html: `<pre style="text-align:left;white-space:pre-wrap">${escapeHtml(err.message || String(err))}</pre>`,
        confirmButtonColor: '#eab308',
        width: 600
      });
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
    }
  };

  // Add Course
  if (addForm) {
    addForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(addForm));
      const errs = validateClient(payload);
      if (errs.length) {
        await Swal.fire({
          icon:'error', title:'Please fix these',
          html:'<ul class="text-left">'+errs.map(x=>`<li>${escapeHtml(x)}</li>`).join('')+'</ul>',
          confirmButtonColor:'#eab308'
        });
        return;
      }
      await postForm(addForm);
    });
  }

  // Edit Course
  if (editForm) {
    editForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const raw = Object.fromEntries(new FormData(editForm));
      const canonical = {
        course_code: raw.edit_course_code,
        course_name: raw.edit_course
      };
      const errs = validateClient(canonical);
      if (errs.length) {
        await Swal.fire({
          icon:'error', title:'Please fix these',
          html:'<ul class="text-left">'+errs.map(x=>`<li>${escapeHtml(x)}</li>`).join('')+'</ul>',
          confirmButtonColor:'#eab308'
        });
        return;
      }
      await postForm(editForm);
    });
  }

  // Archive confirmation
  archiveForms.forEach((f) => {
    f.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = f.querySelector('button[type="submit"]');
      const action = (btn?.textContent || '').trim();
      const isArchiving = action.toLowerCase() === 'archive';

      const result = await Swal.fire({
        icon: 'question',
        title: isArchiving ? 'Archive this course?' : 'Show this course?',
        text: isArchiving ? 'This course will be set to inactive.' : 'This course will be set to active.',
        showCancelButton: true,
        confirmButtonText: isArchiving ? 'Archive' : 'Show',
        cancelButtonText: 'Cancel',
        confirmButtonColor: isArchiving ? '#dc2626' : '#16a34a',
        cancelButtonColor: '#6b7280'
      });

      if (!result.isConfirmed) return;

      const fd = new FormData(f);
      fd.append('ajax', '1');

      try {
        const res = await fetch(location.href, { method: 'POST', body: fd });
        const data = await res.json();
        if (!data.ok) {
          const errs = (data.errors || ['Operation failed']).join('\n');
          await Swal.fire({ icon:'error', title:'Error', text: errs, confirmButtonColor:'#eab308' });
          return;
        }
        await Swal.fire({ icon:'success', title:'Updated', text:`Status: ${data.status}`, timer:1000, showConfirmButton:false });
        location.reload();
      } catch {
        await Swal.fire({ icon:'error', title:'Server error', text:'Please try again.', confirmButtonColor:'#eab308' });
      }
    });
  });
});
</script>

</body>
</html>
