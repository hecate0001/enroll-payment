<?php
include "../../../db/config.php";

/* ------------------------------ Helpers ------------------------------ */
function json_response(array $payload, int $status=200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload);
    exit;
}

function generate_section_code($year, $sem, $schedule, $section) {
    $y  = strtoupper(substr((string)$year, 0, 1));
    $se = strtoupper(substr((string)$sem, 0, 1));
    $sc = strtoupper(substr((string)$schedule, 0, 1));
    $sn = strtoupper(substr((string)$section, 0, 1));
    return $y.$se.$sc.$sn;
}

function normalize_section_input(array $src, string $prefix = ''): array {
    $g = fn($k, $d='') => trim((string)($src[$prefix.$k] ?? $d));

    return [
        'id'            => (int)$g('id', 0),
        'course_code'   => $g('course') !== '' ? $g('course') : $g('course_code'),
        'year'          => $g('yearLevel'),
        'sem'           => $g('semester'),
        'schedule'      => $g('schedule'),
        'section'       => $g('section'),
        'start_time'    => $g('start_time'),
        'end_time'      => $g('end_time'),
        'day_id'        => $g('day_id'),
        'instructor_id' => $g('instructor'),
        'sub_id'        => $g('sub_id'),
        'room'          => $g('room'),
        'capacity'      => $g('capacity'),
        'units'         => $g('units'),
    ];
}

function validate_time_order(string $start, string $end): bool {
    if ($start === '' || $end === '') return false;
    return strtotime($end) > strtotime($start);
}

function validate_in_array(string $val, array $allowed): bool {
    return in_array($val, $allowed, true);
}

function is_pos_int($val, int $min = 1, ?int $max = null): bool {
    if ($val === '' || !ctype_digit((string)$val)) return false;
    $i = (int)$val;
    if ($i < $min) return false;
    if ($max !== null && $i > $max) return false;
    return true;
}

function validate_fk(mysqli $conn, string $sql, string $type, $value): bool {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($type, $value);
    $stmt->execute();
    $stmt->store_result();
    $ok = $stmt->num_rows > 0;
    $stmt->close();
    return $ok;
}

function validate_section(mysqli $conn, array $data, bool $isUpdate = false): array {
    $errors = [];

    if ($data['course_code'] === '')    $errors[] = 'Course is required.';
    if ($data['year'] === '')           $errors[] = 'Year Level is required.';
    if ($data['sem'] === '')            $errors[] = 'Semester is required.';
    if ($data['schedule'] === '')       $errors[] = 'Schedule is required.';
    if ($data['section'] === '')        $errors[] = 'Section is required.';
    if ($data['room'] === '')           $errors[] = 'Room is required.';
    if ($data['capacity'] === '')       $errors[] = 'Capacity is required.';
    if ($data['units'] === '')          $errors[] = 'Units are required.';
    if ($data['day_id'] === '')         $errors[] = 'Day is required.';
    if ($data['instructor_id'] === '')  $errors[] = 'Instructor is required.';
    if ($data['sub_id'] === '')         $errors[] = 'Subject is required.';
    if ($data['start_time'] === '' || $data['end_time'] === '') $errors[] = 'Start and end time are required.';
    if (!empty($errors)) return $errors;

    if (!is_pos_int($data['year'], 1, 6))       $errors[] = 'Year Level must be a positive integer (1–6).';
    if (!is_pos_int($data['section'], 1, 99))   $errors[] = 'Section must be a positive integer (1–99).';
    if (!is_pos_int($data['capacity'], 1, 500)) $errors[] = 'Capacity must be a positive integer (1–500).';
    if (!is_pos_int($data['units'], 1, 30))     $errors[] = 'Units must be a positive integer (1–30).';

    if (!validate_in_array($data['sem'], ['1st','2nd'])) $errors[] = 'Semester must be 1st or 2nd.';
    if (!validate_in_array($data['schedule'], ['Morning','Afternoon','Evening'])) $errors[] = 'Schedule must be Morning, Afternoon, or Evening.';

    if (!validate_time_order($data['start_time'], $data['end_time'])) $errors[] = 'End time must be after start time.';

    if (!preg_match('/^[A-Za-z0-9\- ]{1,20}$/', $data['room'])) $errors[] = 'Room format is invalid.';

    if (!validate_fk($conn, "SELECT course_code FROM courses WHERE course_code = ? AND status='active'", 's', $data['course_code']))
        $errors[] = 'Selected course is not active or does not exist.';

    if (!validate_fk($conn, "SELECT day_id FROM days WHERE day_id = ?", 'i', (int)$data['day_id']))
        $errors[] = 'Selected day is invalid.';

    if (!validate_fk($conn, "SELECT id FROM instructors WHERE id = ? AND status='active'", 'i', (int)$data['instructor_id']))
        $errors[] = 'Selected instructor is not active.';

    if (!validate_fk($conn, "SELECT id FROM subjects WHERE id = ? AND status='available'", 'i', (int)$data['sub_id']))
        $errors[] = 'Selected subject is not available.';

    // Prevent duplicate combo (same course/year/sem/schedule/section)
    $dupSql = "
        SELECT id FROM sections
        WHERE course_code = ? AND year = ? AND sem = ? AND schedule = ? AND section = ?
          AND status <> 'deleted' ". ($isUpdate ? "AND id <> ?" : "") ." LIMIT 1";
    $stmt = $conn->prepare($dupSql);
    $courseCode = $data['course_code'];
    $year       = (int)$data['year'];
    $sem        = $data['sem'];
    $schedule   = $data['schedule'];
    $section    = (int)$data['section'];

    if ($isUpdate) {
        $id = (int)$data['id'];
        $stmt->bind_param("sisssi", $courseCode, $year, $sem, $schedule, $section, $id);
    } else {
        $stmt->bind_param("sisss", $courseCode, $year, $sem, $schedule, $section);
    }

    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = 'A section with the same course/year/semester/schedule/section already exists.';
    $stmt->close();

    return $errors;
}

function find_schedule_conflicts(mysqli $conn, array $data, ?int $excludeId = null): array {
    $conflicts = [];

    // Room overlap
    $sqlRoom = "
        SELECT id FROM sections
        WHERE day_id = ? AND room = ? AND status = 'available'
          AND NOT (? <= start_time OR ? >= end_time)
          ". ($excludeId ? "AND id <> ?" : "") ." LIMIT 1";
    $stmt = $conn->prepare($sqlRoom);
    if ($excludeId) {
        $stmt->bind_param("isssi", $data['day_id'], $data['room'], $data['end_time'], $data['start_time'], $excludeId);
    } else {
        $stmt->bind_param("isss", $data['day_id'], $data['room'], $data['end_time'], $data['start_time']);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) $conflicts[] = 'Room is already booked for the selected time.';
    $stmt->close();

    // Instructor overlap
    $sqlInst = "
        SELECT id FROM sections
        WHERE day_id = ? AND instructor_id = ? AND status = 'available'
          AND NOT (? <= start_time OR ? >= end_time)
          ". ($excludeId ? "AND id <> ?" : "") ." LIMIT 1";
    $stmt = $conn->prepare($sqlInst);
    if ($excludeId) {
        $stmt->bind_param("iissi", $data['day_id'], $data['instructor_id'], $data['end_time'], $data['start_time'], $excludeId);
    } else {
        $stmt->bind_param("iiss", $data['day_id'], $data['instructor_id'], $data['end_time'], $data['start_time']);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) $conflicts[] = 'Instructor is already assigned during the selected time.';
    $stmt->close();

    return $conflicts;
}

function enrich_labels(mysqli $conn, array $data): array {
    // Attach day/instructor/subject labels for UI updates
    $labels = [ 'day_label'=>'', 'instructor_name'=>'', 'sub_name'=>'' ];
    if (!empty($data['day_id'])) {
        $stmt = $conn->prepare("SELECT day FROM days WHERE day_id = ?");
        $stmt->bind_param("i", $data['day_id']); $stmt->execute(); $stmt->bind_result($d);
        if ($stmt->fetch()) $labels['day_label'] = $d;
        $stmt->close();
    }
    if (!empty($data['instructor_id'])) {
        $stmt = $conn->prepare("SELECT name FROM instructors WHERE id = ?");
        $stmt->bind_param("i", $data['instructor_id']); $stmt->execute(); $stmt->bind_result($n);
        if ($stmt->fetch()) $labels['instructor_name'] = $n;
        $stmt->close();
    }
    if (!empty($data['sub_id'])) {
        $stmt = $conn->prepare("SELECT sub_name FROM subjects WHERE id = ?");
        $stmt->bind_param("i", $data['sub_id']); $stmt->execute(); $stmt->bind_result($s);
        if ($stmt->fetch()) $labels['sub_name'] = $s;
        $stmt->close();
    }
    return $labels;
}

$ajax = isset($_POST['ajax']);

/* ------------------------------ Add section ------------------------------ */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'add_section') {

    $data = normalize_section_input($_POST, '');
    $errors = validate_section($conn, $data, false);

    if (empty($errors)) {
        $conflicts = find_schedule_conflicts($conn, [
            'day_id'        => (int)$data['day_id'],
            'room'          => $data['room'],
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'instructor_id' => (int)$data['instructor_id'],
        ]);
        if (!empty($conflicts)) $errors = array_merge($errors, $conflicts);
    }

    if (!empty($errors)) {
        if ($ajax) json_response(['ok'=>false, 'errors'=>$errors], 422);
        foreach ($errors as $e) echo "<p class='text-red-600 font-bold'>".htmlspecialchars($e)."</p>";
    } else {
        $sql = $conn->prepare("
            INSERT INTO sections 
            (course_code, sem, schedule, year, section, start_time, end_time, instructor_id, sub_id, day_id, room, capacity, units, status, actions) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', 'Archive')
        ");
        $sql->bind_param(
            "sssiissiiisii",
            $data['course_code'], $data['sem'], $data['schedule'], $data['year'], $data['section'],
            $data['start_time'], $data['end_time'], $data['instructor_id'], $data['sub_id'], $data['day_id'],
            $data['room'], $data['capacity'], $data['units']
        );

        
        $sql->close();
    }
}

/* ------------------------------ Archive toggle ------------------------------ */
if (isset($_POST['archive_id'])) {
    $id = intval($_POST['archive_id']);

    $getStatus = $conn->prepare("SELECT status FROM sections WHERE id = ?");
    $getStatus->bind_param("i", $id);
    $getStatus->execute();
    $getStatus->bind_result($status);
    $getStatus->fetch();
    $getStatus->close();

    if (!$status) {
        if ($ajax) json_response(['ok'=>false, 'errors'=>['Section not found']], 404);
        echo "<p class='text-red-500 font-bold'>Section not found</p>";
    } else {
        if ($status === 'available') {
            $newStatus = 'unavailable';
            $newAction = 'Show';
        } else {
            $newStatus = 'available';
            $newAction = 'Archive';
        }

        $sql = $conn->prepare("UPDATE sections SET status = ?, actions = ? WHERE id = ?");
        $sql->bind_param("ssi", $newStatus, $newAction, $id);
        if ($sql->execute()) {
            if ($ajax) json_response(['ok'=>true, 'id'=>$id, 'status'=>$newStatus, 'action'=>$newAction]);
            echo "<p class='text-green-500 font-bold'>Status changed to {$newStatus}!</p>";
            echo '<meta http-equiv="refresh" content="3">';
        } else {
            if ($ajax) json_response(['ok'=>false, 'errors'=>['Database error: '.$sql->error]], 500);
            echo "<p class='text-red-500 font-bold'>Error: " . htmlspecialchars($sql->error) . "</p>";
        }
        $sql->close();
    }
}

/* ------------------------------ Edit fetch (prefill by POST) ------------------------------ */
$editRow = null;
if (isset($_POST['cancel_edit'])) {
    $editRow = [];
} elseif (isset($_POST['edit_id'])) {
    $editId = intval($_POST['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM sections WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editRow = $result->fetch_assoc();
    $stmt->close();
}

/* ------------------------------ Update section ------------------------------ */
if (isset($_POST['do_update'])) {
    $data = normalize_section_input($_POST, 'update_');
    $errors = validate_section($conn, $data, true);

    if (empty($errors)) {
        $conflicts = find_schedule_conflicts($conn, [
            'day_id'        => (int)$data['day_id'],
            'room'          => $data['room'],
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'instructor_id' => (int)$data['instructor_id'],
        ], (int)$data['id']);
        if (!empty($conflicts)) $errors = array_merge($errors, $conflicts);
    }

    if (!empty($errors)) {
        if ($ajax) json_response(['ok'=>false, 'errors'=>$errors], 422);
        foreach ($errors as $e) echo "<p style='color:red;font-weight:bold;'>".htmlspecialchars($e)."</p>";
    } else {
        $stmt = $conn->prepare("
            UPDATE sections 
            SET course_code = ?, year = ?, sem = ?, schedule = ?, section = ?, 
                start_time = ?, end_time = ?, instructor_id = ?, sub_id = ?, day_id = ?, room = ?, capacity = ?, units = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "sississiiisiii",
            $data['course_code'], $data['year'], $data['sem'], $data['schedule'], $data['section'],
            $data['start_time'], $data['end_time'], $data['instructor_id'], $data['sub_id'], $data['day_id'], $data['room'], $data['capacity'], $data['units'],
            $data['id']
        );

        if ($stmt->execute()) {
            $sectionCode = generate_section_code($data['year'], $data['sem'], $data['schedule'], $data['section']);
            $up = $conn->prepare("UPDATE sections SET section_code = ? WHERE id = ?");
            $up->bind_param("si", $sectionCode, $data['id']);
            $up->execute(); $up->close();

            $labels = enrich_labels($conn, [
                'day_id'        => (int)$data['day_id'],
                'instructor_id' => (int)$data['instructor_id'],
                'sub_id'        => (int)$data['sub_id']
            ]);

            if ($ajax) {
                json_response([
                    'ok'=>true,
                    'id'=>$data['id'],
                    'data'=>array_merge($data, [
                        'section_code'=>$sectionCode
                    ], $labels)
                ]);
            } else {
                echo "<p style='color:green;font-weight:bold;'>Section updated successfully!</p>";
                echo '<meta http-equiv="refresh" content="2">';
            }
        } else {
            if ($ajax) json_response(['ok'=>false, 'errors'=>['Database error: '.$stmt->error]], 500);
            echo "<p style='color:red;font-weight:bold;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }
        $stmt->close();
    }
}

?>
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ajax) {
    json_response(['ok' => false, 'errors' => ['No matching handler for this request.']], 400);
}?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style.css">
    <title>Sections</title>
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
                    <a href="pre-enrollment.php" class="text-yellow-300 hover:text-white transition">Pre-enrollment Evaluation</a>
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
        <div class="flex-1 flex justify-center relative">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 w-full max-w-5xl p-6">
                <h1 class="text-2xl font-bold text-white mb-6">Sections</h1>
                <div class="flex align-center justify-between pb-6">
                    <form method="GET" class="mb-4 flex justify-end">
                        <input 
                            type="text" 
                            name="search" 
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                            placeholder="Search section..." 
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
                        class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-lg shadow transition">
                        Add Section
                    </button>
                </div>

                <div class="overflow-x-auto max-h-[600px] rounded-lg shadow" style="max-height:600px;">
                    <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Course</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Section</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Day</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Time</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Instructor</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Subject</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Room</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Capacity</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Units</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $statement = "
                                    SELECT s.*, 
                                           d.day AS day, 
                                           i.name AS name, 
                                           sub.sub_name AS sub_name
                                    FROM sections s
                                    LEFT JOIN days d ON s.day_id = d.day_id
                                    LEFT JOIN instructors i ON s.instructor_id = i.id
                                    LEFT JOIN subjects sub ON s.sub_id = sub.id
                                ";
                                $result = mysqli_query($conn,$statement);
                                if(mysqli_num_rows($result) > 0){
                                    while($row = mysqli_fetch_assoc($result)){
                                        $year    = $row["year"];
                                        $sem     = $row["sem"];
                                        $sched   = $row["schedule"];
                                        $section = $row["section"];
                                        $combine = strtoupper(substr($year,0,1)) . strtoupper(substr($sem,0,1)) . strtoupper(substr($sched,0,1)) . strtoupper(substr($section,0,1));
                                        echo '
                                            <tr class="hover:bg-gray-700 transition" data-row-id="'.$row["id"].'">
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["course_code"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$combine.'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["day"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["start_time"].' - '.$row["end_time"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["name"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["sub_name"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["room"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["capacity"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">'.$row["units"].'</td>
                                                <td class="px-4 py-3 border-b border-gray-700">
                                                    <span class="inline-block px-2 py-1 rounded '.($row["status"]==='available'?'bg-green-500':'bg-gray-500').' text-xs font-semibold text-gray-900">'.$row["status"].'</span>
                                                </td>
                                                <td class="px-4 py-3 border-b border-gray-700 space-x-2">
                                                    <form method="POST" class="inline archive-form">
                                                        <input type="hidden" name="archive_id" value="'.$row["id"].'">
                                                        <button type="submit" class="bg-yellow-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold">'.$row["actions"].'</button>
                                                    </form>
                                                    <form method="POST" class="inline">
                                                        <input type="hidden" name="edit_id" value="'.$row["id"].'">
                                                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-black px-3 py-1 rounded text-sm font-semibold">
                                                            Edit
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        ';     
                                    }
                                }else{
                                    echo '<tr><td colspan="11" class="px-4 py-3 border-b border-gray-700 text-center text-yellow-500 font-bold">No Result Found!</td></tr>';
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        </div>
    <?php
        $courses =$conn->query( "SELECT id, course_code, course_name FROM courses WHERE status = 'active' ");
    ?>
    <!-- Add Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
        <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-5xl relative">
            <h2 class="text-xl font-bold text-yellow-500 mb-4 text-center">Add Section</h2>

            <form method="POST" id="addForm">
                <input type="hidden" name="action" value="add_section">
                <div class="grid grid-cols-5 gap-4">
                    <div class="relative z-0 w-full mb-5 group">
                        <select name="course_code" id="course_id" required class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                            <?php while ($row = $courses->fetch_assoc()) { ?>
                                <option class="text-white-600 font-bold" value="<?php echo htmlspecialchars($row['course_code']) ?>">
                                    <?php echo htmlspecialchars($row['course_code'])?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="number" name="yearLevel" placeholder="Year Level" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"/>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="semester">
                            <option value="1st">1st Semester</option>
                            <option value="2nd">2nd Semester</option>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="schedule">
                            <option value="Morning">Morning</option>
                            <option value="Afternoon">Afternoon</option>
                            <option value="Evening">Evening</option>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="number" name="section" placeholder="Section" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"/>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Class Time</label>
                        <div class="flex space-x-2">
                            <input type="time" name="start_time" class="w-1/2 px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                            <input type="time" name="end_time" class="w-1/2 px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Days</label>
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="day_id">
                            <?php
                            $result = $conn->query("SELECT day_id, day FROM days");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['day_id']) . '">' . htmlspecialchars($row['day']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No Days found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Instructor</label>
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="instructor">
                            <?php
                            $result = $conn->query("SELECT id,name FROM instructors WHERE status = 'active' ");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No Instructor Found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Subject</label>
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="sub_id">
                            <?php
                            $result = $conn->query("SELECT id,sub_name FROM subjects WHERE status = 'available' ");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['sub_name']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No Subject Found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <label class="block text-white mb-2">Rooms</label>
                        <input type="text" name="room" placeholder="Room" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"/>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="number" name="capacity" placeholder="Capacity" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"/>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="number" name="units" placeholder="Units" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"/>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Add</button>
                </div>
            </form>
            <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="absolute top-2 right-2 text-white text-xl">&times;</button>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 <?= !empty($editRow) ? '' : 'hidden' ?>">
        <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
        <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-5xl relative">
            <h2 class="text-xl font-bold text-yellow-500 mb-4">Subjects</h2>

            <form method="POST" id="editForm">
                <input type="hidden" name="do_update" value="1">
                <input type="hidden" name="update_id" value="<?= htmlspecialchars($editRow['id'] ?? '') ?>">
                <div class="grid grid-cols-5 gap-4">
                    <div class="relative z-0 w-full mb-5 group">
                        <select name="update_course" id="course_id" required class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                            <?php
                                $result = $conn->query("SELECT course_code FROM courses ORDER BY course_code ASC");
                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $selected = ($editRow['course_code'] ?? '') === $row['course_code'] ? 'selected' : '';
                                        echo '<option value="' . htmlspecialchars($row['course_code']) . '" ' . $selected . '>' . htmlspecialchars($row['course_code']) . '</option>';
                                    }
                                } else {
                                    echo '<option value="">No courses found</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="number" name="update_yearLevel" placeholder="Year Level" value="<?= htmlspecialchars($editRow['year'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" />
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="update_semester">
                            <option value="1st" <?= ($editRow['sem'] ?? '') === '1st' ? 'selected' : '' ?>>1st Semester</option>
                            <option value="2nd" <?= ($editRow['sem'] ?? '') === '2nd' ? 'selected' : '' ?>>2nd Semester</option>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="update_schedule">
                            <option value="Morning" <?= ($editRow['schedule'] ?? '') === 'Morning' ? 'selected' : '' ?>>Morning</option>
                            <option value="Afternoon" <?= ($editRow['schedule'] ?? '') === 'Afternoon' ? 'selected' : '' ?>>Afternoon</option>
                            <option value="Evening" <?= ($editRow['schedule'] ?? '') === 'Evening' ? 'selected' : '' ?>>Evening</option>
                        </select>
                    </div>
                    <div class="relative z-0 w-full mb-5 group">
                        <input type="number" name="update_section" placeholder="Section" value="<?= htmlspecialchars($editRow['section'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" />
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Class Time</label>
                        <div class="flex space-x-2">
                            <input type="time" name="update_start_time" value="<?= htmlspecialchars($editRow['start_time'] ?? '') ?>" class="w-1/2 px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                            <input type="time" name="update_end_time" value="<?= htmlspecialchars($editRow['end_time'] ?? '') ?>" class="w-1/2 px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Days</label>
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="update_day_id">
                            <?php
                            $result = $conn->query("SELECT day_id, day FROM days");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = ($editRow['day_id'] ?? '') == $row['day_id'] ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($row['day_id']) . '" ' . $selected . '>' . htmlspecialchars($row['day']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No Days found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Instructor</label>
                        <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="update_instructor">
                            <?php
                            $result = $conn->query("SELECT id,name FROM instructors WHERE status = 'active'");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = ($editRow['instructor_id'] ?? '') == $row['id'] ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($row['id']) . '" ' . $selected . '>' . htmlspecialchars($row['name']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No Instructor Found</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-white mb-2">Subject</label>
                       <select class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" name="update_sub_id">
                            <?php
                            $result = $conn->query("SELECT id, sub_name FROM subjects WHERE status = 'available'");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = ($editRow['sub_id'] ?? '') == $row['id'] ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($row['id']) . '" ' . $selected . '>' . htmlspecialchars($row['sub_name']) . '</option>';
                                }
                            } else {
                                echo '<option value="">No Subject Found</option>';
                            }
                            ?>
                        </select>
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <label class="block text-white mb-2">Room</label>
                    <input type="text" name="update_room" placeholder="Room" value="<?= htmlspecialchars($editRow['room'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" />
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="number" name="update_capacity" placeholder="Capacity" value="<?= htmlspecialchars($editRow['capacity'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" />
                </div>

                <div class="relative z-0 w-full mb-5 group">
                    <input type="number" name="update_units" placeholder="Units" value="<?= htmlspecialchars($editRow['units'] ?? '') ?>" class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" />
                </div>
            </div>
            
            <div class="flex justify-end gap-2">
                <button type="button" name="cancel-edit" onclick="document.getElementById('editModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Save</button>
            </div>
        </form>
        <button type="button" onclick="document.getElementById('editModal').classList.add('hidden');" class="absolute top-2 right-2 text-white text-xl">&times;</button>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const addForm = document.getElementById('addForm');
  const editForm = document.getElementById('editForm');
  const archiveForms = document.querySelectorAll('form.archive-form');

  const postForm = async (form) => {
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
    location.reload();
  } catch (err) {
    await Swal.fire({
      icon: 'error',
      title: 'Server error',
      html: `<pre style="text-align:left;white-space:pre-wrap">${escapeHtml(err.message || String(err))}</pre>`,
      confirmButtonColor: '#eab308',
      width: 600
    });
  }
};
  const escapeHtml = (s) =>
    String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  // Add Section (AJAX + Swal)
  if (addForm) {
    addForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      // quick client checks (optional, server re-validates)
      const required = ['yearLevel','semester','schedule','section','start_time','end_time','day_id','instructor','sub_id','room','capacity','units'];
      const missing = required.filter(name => {
        const el = addForm.querySelector(`[name="${name}"]`);
        return !el || !String(el.value).trim();
      });

      if (missing.length) {
        await Swal.fire({
          icon: 'error',
          title: 'Missing fields',
          html: `<p>Please complete all required fields.</p>`,
          confirmButtonColor: '#eab308'
        });
        return;
      }

      await postForm(addForm);
    });
  }

  // Edit Section (AJAX + Swal)
  if (editForm) {
    editForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      await postForm(editForm);
    });
  }

  // Archive/Show with confirmation
  archiveForms.forEach((f) => {
    f.addEventListener('submit', async (e) => {
      e.preventDefault();

      const btn = f.querySelector('button[type="submit"]');
      const action = btn ? btn.textContent.trim() : 'Archive';
      const isArchiving = action.toLowerCase() === 'archive';

      const result = await Swal.fire({
        icon: 'question',
        title: isArchiving ? 'Archive this section?' : 'Show this section?',
        text: isArchiving
          ? 'Students will not be able to enroll in this section.'
          : 'This section will become available again.',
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
          await Swal.fire({ icon: 'error', title: 'Error', text: errs, confirmButtonColor: '#eab308' });
          return;
        }

        await Swal.fire({
          icon: 'success',
          title: 'Updated',
          text: `Status: ${data.status}`,
          timer: 1000,
          showConfirmButton: false
        });
        location.reload();
      } catch {
        await Swal.fire({ icon: 'error', title: 'Server error', text: 'Please try again.', confirmButtonColor: '#eab308' });
      }
    });
  });
});
</script>

</body>
</html>
   