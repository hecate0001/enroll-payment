<?php
include "../../db/config.php";

/* Add escape helper to prevent XSS and fix undefined function fatal */
function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
$student_id = isset($_POST['student_id']) ? (int)$_POST['student_id'] : 0;
$section_id = isset($_POST['section_id']) ? (int)$_POST['section_id'] : 0;

if (!$student_id || !$section_id) {
    exit("Missing student_id or section_id.");
}

$conn->begin_transaction();

try {
    // Check if student is already enrolled in this section
    $dupStmt = $conn->prepare("SELECT id FROM enrollment WHERE student_id = ? AND section_id = ? LIMIT 1");
    $dupStmt->bind_param("ii", $student_id, $section_id);
    $dupStmt->execute();
    $dupResult = $dupStmt->get_result();

    if ($dupResult->num_rows > 0) {
        // Already enrolled – get the existing enrollment ID
        $row = $dupResult->fetch_assoc();
        $enrollment_id = $row['id'];
        $alreadyEnrolled = true;
    } else {
        $alreadyEnrolled = false;
    }

    if (!$alreadyEnrolled) {
        // Capacity check
        $capStmt = $conn->prepare("
            SELECT s.capacity, COUNT(sec.student_id) AS enrolled_count
            FROM sections s
            LEFT JOIN sectioning sec ON sec.section_id = s.id AND sec.student_id IS NOT NULL
            WHERE s.id = ?
            GROUP BY s.capacity
        ");
        $capStmt->bind_param("i", $section_id);
        $capStmt->execute();
        $cap = $capStmt->get_result()->fetch_assoc();
        if (!$cap) throw new Exception("Section not found.");
        if ($cap['enrolled_count'] >= $cap['capacity']) {
            throw new Exception("Section is full. Please choose a different section or join the waitlist.");
        }

        // Reserve slot
        $secIns = $conn->prepare("INSERT INTO sectioning (student_id, section_id) VALUES (?, ?)");
        $secIns->bind_param("ii", $student_id, $section_id);
        if (!$secIns->execute()) throw new Exception("Failed to reserve section slot: ".$secIns->error);

        // Get next order
        $orderStmt = $conn->prepare("SELECT COALESCE(MAX(order_by),0) AS max_order FROM enrollment WHERE section_id = ?");
        $orderStmt->bind_param("i", $section_id);
        $orderStmt->execute();
        $nextOrder = (int)$orderStmt->get_result()->fetch_assoc()['max_order'] + 1;

        $reference = random_int(100000, 999999);

        // Fetch student info
        $infoStmt = $conn->prepare("
            SELECT st.student_num, st.firstName, st.lastName, st.middleName, st.address, st.mobile AS contact_num, st.gender,
                   sec.course_code AS course, sec.year, sec.sem
            FROM students st
            JOIN sections sec ON sec.id = ?
            WHERE st.id = ?
        ");
        $infoStmt->bind_param("ii", $section_id, $student_id);
        $infoStmt->execute();
        $info = $infoStmt->get_result()->fetch_assoc();
        if (!$info) throw new Exception("Failed to fetch student/section details.");

        $yearOfEntry = substr($info['student_num'], 0, 4);
        $schoolYear = $yearOfEntry . '-' . ((int)$yearOfEntry + 1);

        // Insert enrollment
        $status = 'pending';
        $enrIns = $conn->prepare("
            INSERT INTO enrollment (
                student_id, section_id, student_num, firstName, lastName, middleName,
                course, yearLevel, Address, contact_num, sem, schoolYear,
                reference, order_by, status
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");
        $enrIns->bind_param(
            "iissssssssssiis",
            $student_id, $section_id,
            $info['student_num'], $info['firstName'], $info['lastName'], $info['middleName'],
            $info['course'], $info['year'], $info['address'], $info['contact_num'],
            $info['sem'], $schoolYear, $reference, $nextOrder, $status
        );
        if (!$enrIns->execute()) throw new Exception("Enrollment insert failed: ".$enrIns->error);
        $enrollment_id = $enrIns->insert_id;

        // Fetch subjects and insert them into enrollment_subjects
        $subStmt = $conn->prepare("
            SELECT sub.id AS sub_id, sub.sub_name, sec.units, d.day, sec.start_time, sec.end_time,
                   sec.section_code, sec.room, i.name AS instructor
            FROM sections sec
            LEFT JOIN days d ON sec.day_id = d.day_id
            LEFT JOIN instructors i ON sec.instructor_id = i.id
            LEFT JOIN subjects sub ON sub.id = sec.sub_id
            WHERE sec.id = ?
        ");
        $subStmt->bind_param("i", $section_id);
        $subStmt->execute();
        $subjects = $subStmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $subIns = $conn->prepare("
            INSERT INTO enrollment_subjects (
                enrollment_id, subject_id, subject_name, units, day, start_time, end_time, section_code, room, instructor
            ) VALUES (?,?,?,?,?,?,?,?,?,?)
        ");
        foreach ($subjects as $s) {
            $subject_id = $s['sub_id'];
            $subIns->bind_param(
                "iissssssss",
                $enrollment_id, $subject_id, $s['sub_name'], $s['units'], $s['day'],
                $s['start_time'], $s['end_time'], $s['section_code'], $s['room'], $s['instructor']
            );
            if (!$subIns->execute()) throw new Exception("Failed to insert subject: ".$subIns->error);
        }

    } else {
        // Already enrolled – fetch subjects
        $subStmt = $conn->prepare("
            SELECT subject_id AS sub_id, subject_name AS sub_name, units, day, start_time, end_time, 
                   section_code, room, instructor
            FROM enrollment_subjects
            WHERE enrollment_id = ?
        ");
        $subStmt->bind_param("i", $enrollment_id);
        $subStmt->execute();
        $subjects = $subStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    $conn->commit();

    // Prepare enrollment data (you can fetch full info again if needed)
    $enrollmentData = [
        'status'      => $status ?? 'pending',
        'reference'   => $reference ?? '', // could fetch again if existing
        'student_num' => $info['student_num'] ?? '',
        'firstName'   => $info['firstName'] ?? '',
        'middleName'  => $info['middleName'] ?? '',
        'lastName'    => $info['lastName'] ?? '',
        'Address'     => $info['address'] ?? '',
        'contact_num' => $info['contact_num'] ?? '',
        'gender'      => $info['gender'] ?? '',
        'course'      => $info['course'] ?? '',
        'sem'         => $info['sem'] ?? '',
        'schoolYear'  => $schoolYear ?? '',
    ];

    $rows = $subjects;

} catch (Exception $e) {
    $conn->rollback();
    exit("Error: " . $e->getMessage());
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Enrollment Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

<header class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center shadow">
  <div class="flex items-center gap-2">
    <span class="text-lg font-bold">NCSTSAS</span>
    <span class="text-sm text-yellow-300">Live: V1.0.0</span>
  </div>
  <div class="text-sm">
    Hello, <span class="font-semibold"><?= e($info['firstName'].' '.$info['lastName']) ?></span>!
  </div>
</header>

<main class="max-w-5xl mx-auto mt-8 p-6 bg-white rounded-lg shadow">
      <!-- Title -->
    <div class="text-center mb-6">
      <h2 class="text-2xl font-bold">Enrollment Details</h2>
      <h3 class="text-lg font-semibold">NATIONAL COLLEGE OF SCIENCE AND TECHNOLOGY</h3>
      <p class="text-gray-600 text-sm leading-5 mt-2">
        Amafel Building, Aguinaldo Highway, Dasmarinas, Cavite 4114<br />
        www.ncst.edu.ph<br />
        <span class="uppercase tracking-wide text-sm font-medium text-gray-700 mt-1 block">Certificate of Registration</span>
      </p>
    </div>

    <!-- Student Info -->
    <!-- Student Info -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 text-sm">
  <div class="space-y-1">
  
    <p><span class="font-semibold">Reference:</span> <?= htmlspecialchars($enrollmentData['reference']) ?></p>
    <p><span class="font-semibold">Student No.:</span> <?= htmlspecialchars($enrollmentData['student_num']) ?></p>
    <p><span class="font-semibold">Name:</span> <?= htmlspecialchars($enrollmentData['firstName'] . ' ' . $enrollmentData['middleName'] . ' ' . $enrollmentData['lastName']) ?></p>
    <p><span class="font-semibold">Address:</span> <?= htmlspecialchars($enrollmentData['Address']) ?></p>
  </div>
  <div class="space-y-1">
    <p><span class="font-semibold">Contact No.:</span> <?= htmlspecialchars($enrollmentData['contact_num']) ?></p>
    <p><span class="font-semibold">Gender:</span> <?= htmlspecialchars($enrollmentData['gender']) ?></p>
    <p><span class="font-semibold">Course Code:</span> <?= htmlspecialchars($enrollmentData['course']) ?></p>
    <p><span class="font-semibold">Semester:</span> <?= htmlspecialchars($enrollmentData['sem']) ?> SY <?= htmlspecialchars($enrollmentData['schoolYear']) ?></p>
  </div>
</div>

<!-- Courses Table -->
<div class="overflow-x-auto mb-8">
  <table class="w-full border border-gray-300 text-sm">
    <thead class="bg-gray-100">
      <tr class="text-left">
        <th class="border px-3 py-2">Code</th>
        <th class="border px-3 py-2">Description</th>
        <th class="border px-3 py-2">Units</th>
        <th class="border px-3 py-2">Days</th>
        <th class="border px-3 py-2">Start</th>
        <th class="border px-3 py-2">End</th>
        <th class="border px-3 py-2">Section</th>
        <th class="border px-3 py-2">Room</th>
        <th class="border px-3 py-2">Instructor</th>
      </tr>
    </thead>
    <tbody>
       <?php if (!empty($rows)): ?>
        <?php foreach ($rows as $row): ?>
          <tr class="hover:bg-gray-50 text-center">
            <td class="border px-3 py-2"><?= htmlspecialchars($row['sub_id']) ?></td>
            <td class="border px-3 py-2 text-left"><?= htmlspecialchars($row['sub_name']) ?></td>
            <td class="border px-3 py-2"><?= htmlspecialchars($row['units']) ?></td>
            <td class="border px-3 py-2"><?= htmlspecialchars($row['day']) ?></td>
            <td class="border px-3 py-2">
                <?= htmlspecialchars(date("g:i A", strtotime($row['start_time']))) ?>
            </td>
            <td class="border px-3 py-2">
                <?= htmlspecialchars(date("g:i A", strtotime($row['end_time']))) ?>
            </td>
            <td class="border px-3 py-2"><?= htmlspecialchars($row['section_code']) ?></td>
            <td class="border px-3 py-2"><?= htmlspecialchars($row['room']) ?></td>
            <td class="border px-3 py-2"><?= htmlspecialchars($row['instructor']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="9" class="text-center">No courses found.</td></tr>
      <?php endif; ?>
      
    </tbody>
  </table>
</div>

<?php
// --- Fetch total units for the enrollment ---
$unitsStmt = $conn->prepare("
    SELECT SUM(units) AS total_units
    FROM enrollment_subjects 
    WHERE enrollment_id = ?
");
$unitsStmt->bind_param("i", $enrollment_id);
$unitsStmt->execute();
$total_units = (float)($unitsStmt->get_result()->fetch_assoc()['total_units'] ?? 0);
$unitsStmt->close();

// --- Fetch all active fees from fee_settings ---
$fees = [];
$feeStmt = $conn->prepare("SELECT type, amount FROM fee_settings WHERE is_active = 1");
$feeStmt->execute();
$res = $feeStmt->get_result();
while ($row = $res->fetch_assoc()) {
    $fees[strtolower($row['type'])] = (float)$row['amount'];
}
$feeStmt->close();

// --- Calculate tuition and other fixed fees ---
$per_unit_rate   = $fees['tuition_per_unit'] ?? 500;
$tuition_fee     = $total_units * $per_unit_rate;
$lab_fee         = $fees['laboratory']       ?? 1000;
$misc_fee        = $fees['miscellaneous']    ?? 1500;
$lms_fee         = $fees['lms']              ?? 100;
$nstp_fee        = $fees['nstp_rotc']        ?? 0;
$omr_fee         = $fees['omr']              ?? 1000;

// --- Totals ---
$cash_total         = $tuition_fee + $lab_fee + $misc_fee + $lms_fee + $nstp_fee + $omr_fee;
$installment_charge = $fees['installment_charge'] ?? 50;
$installment_total  = $cash_total + $installment_charge;

// --- Insert/update calculated fees for this enrollment ---
$feeEntries = [
    ['tuition_per_unit',   $tuition_fee],
    ['laboratory',         $lab_fee],
    ['miscellaneous',      $misc_fee],
    ['lms',                $lms_fee],
    ['nstp_rotc',          $nstp_fee],
    ['omr',                $omr_fee],
    ['installment_charge', $installment_charge],
    ['cash_total',         $cash_total],
    ['installment_total',  $installment_total],
];

$stmt = $conn->prepare("
    INSERT INTO fee_settings (type, enrollment_id, amount, is_active)
    VALUES (?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE 
        amount = VALUES(amount),
        updated_at = CURRENT_TIMESTAMP
");

foreach ($feeEntries as [$type, $amount]) {
    $stmt->bind_param("sid", $type, $enrollment_id, $amount);
    $stmt->execute();
}
$stmt->close();
?>


<!-- Display Fee Summary -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm mt-6">
  <!-- Assessment of Fees -->
  <div class="bg-gray-50 border rounded-lg p-5">
    <h4 class="font-semibold text-base mb-3">Assessment of Fees</h4>
    <p>Tuition Fee: ₱<?= number_format($tuition_fee, 2) ?></p>
    <p>Laboratory Fee: ₱<?= number_format($lab_fee, 2) ?></p>
    <p>Miscellaneous: ₱<?= number_format($misc_fee, 2) ?></p>
    <p>LMS: ₱<?= number_format($lms_fee, 2) ?></p>
    <p>NSTP/ROTC: ₱<?= number_format($nstp_fee, 2) ?></p>
    <p>OMR: ₱<?= number_format($omr_fee, 2) ?></p>
    <p class="font-semibold mt-2">Cash Total: ₱<?= number_format($cash_total, 2) ?></p>
  </div>

  <!-- Installment Details -->
  <div class="bg-gray-50 border rounded-lg p-5">
    <h4 class="font-semibold text-base mb-3">Installment</h4>
    <ul class="space-y-1">
      <li>Installment Charge: ₱<?= number_format($installment_charge, 2) ?></li>
    </ul>
    <p class="font-semibold mt-3 text-base">Installment Total: ₱<?= number_format($installment_total, 2) ?></p>
    <p class="text-xs text-gray-600 mt-2">
      Note: Installment charge does not apply to full-payment transactions.
    </p>
  </div>
</div>


</main>
        <!-- Print Button -->
    <div class="text-center mt-10 mb-6">
      <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
        Print Enrollment Form
      </button>
    </div>

</body>
</html>
