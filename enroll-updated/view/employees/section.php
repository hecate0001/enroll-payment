<?php
include "../../db/config.php";

session_start();

$student_id = $_SESSION['student_id'] ?? null;
$modalSection = '';
$modalCourse = '';
$sectioning_id = null;
$showModal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_POST['student_id'])) {
        $student_id = intval($_POST['student_id']);
        $_SESSION['student_id'] = $student_id;
    } elseif (isset($_GET['student_id'])) {
        $student_id = intval($_GET['student_id']);
        $_SESSION['student_id'] = $student_id;
    }

    if (isset($_POST['section_id'])) {
        $sectioning_id = intval($_POST['section_id']);
    }

    if ($sectioning_id !== null) {
        $sectionSql = "SELECT * FROM sections WHERE id = ?";
        $stmt = $conn->prepare($sectionSql);

        if ($stmt) {
            $stmt->bind_param("i", $sectioning_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $modalSection = trim($row['section_code']);
                $modalCourse = trim($row['course_code']);
                $showModal = true;
            }

            $stmt->close();
        }
    }
}


?>



<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>Pre-enrollment Evaluation</title>
</head>
<body>
    <div class="relative min-h-screen w-full flex bg-gray-900">
        <!-- Sidebar -->
        

        <!-- Main Content -->
        <div class="flex-1 flex justify-center relative">
            <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
            <div class="relative z-10 w-full max-w-5xl p-6">
                <h1 class="text-2xl font-bold text-white mb-6 text-center">Sections</h1>
                

                <div class="mt-8 overflow-x-auto max-h-[600px] rounded-lg shadow" style="max-height:600px;">
                    <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Course</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Section</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $sql = "SELECT id, course_code, section_code FROM sections";
                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "
                                        <tr class='hover:bg-gray-700 transition'>
                                            <td class='px-4 py-3 border-b border-gray-700'>".htmlspecialchars($row["course_code"])."</td>
                                            <td class='px-4 py-3 border-b border-gray-700'>".htmlspecialchars($row["section_code"])."</td>
                                            <td class='px-4 py-3 border-b border-gray-700 space-x-2'>
                                                <form method='POST' style='display:inline;'>
                                                    <input type='hidden' name='section_id' value='".htmlspecialchars($row['id'])."'>
                                                    <button type='submit' class='bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-semibold'>View</button>
                                                </form>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center py-4'>No available sections found.</td></tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php if ($showModal && !empty($modalSection) && !empty($modalCourse)): ?>
        <div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-gray-800 rounded-lg shadow-lg p-4 w-full max-w-7xl relative">
                <h1 class="text-2xl font-bold text-white mb-2 text-center">Schedules for <?= htmlspecialchars($modalSection) ?> :</h1>
                <div class="overflow-x-auto max-h-[600px] rounded-lg shadow">
                    <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Subject ID</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Subject Name</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Days</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Time</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Room</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Instructor</th>
                                <th class="px-4 py-3 border-b border-gray-700 text-left">Units</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $subjectsSql = "
                                    SELECT 
                                        s.id AS section_id,
                                        s.*, 
                                        d.day AS day_name,
                                        i.name AS instructor,
                                        sub.sub_name AS name, 
                                        sub.sub_id AS subject_id
                                    FROM sections s
                                    LEFT JOIN days d ON s.day_id = d.day_id
                                    LEFT JOIN instructors i ON s.instructor_id = i.id
                                    LEFT JOIN subjects sub ON s.sub_id = sub.id
                                    WHERE s.section_code = ? AND s.course_code = ?
                                ";

                                $stmt1 = $conn->prepare($subjectsSql);
                                if (!$stmt1) {
                                    echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
                                    exit;
                                } else {
                                    $stmt1->bind_param("ss", $modalSection, $modalCourse);
                                    $stmt1->execute();
                                    $subjectsResult = $stmt1->get_result();
                                    $sectionIds = [];
                                if ($subjectsResult && $subjectsResult->num_rows > 0) {
                                    while ($subject = $subjectsResult->fetch_assoc()) {
                                        echo '
                                        <tr>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["subject_id"]).'</td>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["name"]).'</td>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["day_name"]).'</td>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["start_time"]).' - '.htmlspecialchars($subject["end_time"]).'</td>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["room"]).'</td>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["instructor"]).'</td>
                                            <td class="px-4 py-3 border-b border-gray-700">'.htmlspecialchars($subject["units"]).'</td>
                                        </tr>';
                                        $sectionIds[] = $subject['section_id'];
                                    }
                                } else {
                                    echo '
                                    <tr>
                                        <td colspan="7" class="text-center">No Subject!</td>
                                    </tr>';
                                }
                                $modalSectionId = count($sectionIds) > 0 ? $sectionIds[0] : null;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="">
                    <?php if ($modalSectionId && $student_id): ?>
                        <form method="POST" action='blue-form.php' style="text-align: center; margin-top: 15px;">
                            <input type="hidden" name="section_id" value="<?= htmlspecialchars($modalSectionId) ?>">
                            <input type="hidden" name="student_id" value="<?= htmlspecialchars($student_id) ?>">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">Enrollment</button>
                        </form>
                    <?php else: ?>
                        <p class="text-center text-red-500">Missing section or student ID.</p>
                    <?php endif; ?>

                    <form method="GET" style="text-align: center; margin-top: 15px;">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Close</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>

<?php
$conn->close();
?>
