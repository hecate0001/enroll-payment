<?php
session_start();
include "../db/config.php";

// Retrieve form data from session
$data = $_SESSION['form_data'] ?? null;
$generate_id = $_SESSION['generate_id'] ?? null;
$generate_password = $_SESSION['generate_password'] ?? 'Hidden for security';


// If no data exists, redirect back to the form
if (!$data) {
    header("Location: new-student.php");
    exit;
}
?>



<!doctype html>
<html>
<head>
    <title>Preview</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen py-10">
    
    <div class="max-w-4xl mx-auto bg-white p-10 rounded-lg shadow-lg">

        <div class="text-center border-b pb-6 mb-6">
            <h1 class="text-4xl font-bold tracking-tight"><?= htmlspecialchars($data['firstName'] . ' ' . $data['middleName'] . ' ' . $data['lastName']) ?></h1>
            <p class="text-lg text-gray-500"><?= htmlspecialchars($data['email']) ?> · <?= htmlspecialchars($data['mobile']) ?></p>
            <p class="text-lg text-green-600 mt-2 font-semibold">Generated ID: <?= htmlspecialchars($generate_id) ?></p>
        </div>

        <div class="space-y-6">
            <!-- Personal Information -->
            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>Student Number:</strong> <?= htmlspecialchars($generate_id) ?></div>
                    <div><strong>Account Password:</strong> <?= htmlspecialchars($generate_password) ?></div>
                    <div><strong>Course:</strong> <?= htmlspecialchars($data['course']) ?></div>
                    <div><strong>Suffix:</strong> <?= htmlspecialchars($data['suffix']) ?></div>
                    <div><strong>Region:</strong> <?= htmlspecialchars($data['region']) ?></div>
                    <div><strong>Province:</strong> <?= htmlspecialchars($data['province']) ?></div>
                    <div><strong>City:</strong> <?= htmlspecialchars($data['city']) ?></div>
                    <div><strong>Barangay:</strong> <?= htmlspecialchars($data['barangay']) ?></div>
                    <div><strong>Address:</strong> <?= htmlspecialchars($data['address']) ?></div>
                    <div><strong>Zip Code:</strong> <?= htmlspecialchars($data['zip']) ?></div>
                </div>
            </div>

            <!-- Educational Background -->
            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Educational Background</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>Primary School:</strong> <?= htmlspecialchars($data['primarySchool']) ?></div>
                    <div><strong>Primary Grad Year:</strong> <?= htmlspecialchars($data['primaryGradYear']) ?></div>
                    <div><strong>Secondary School:</strong> <?= htmlspecialchars($data['secondarySchool']) ?></div>
                    <div><strong>Secondary Grad Year:</strong> <?= htmlspecialchars($data['secondaryGradYear']) ?></div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Father's Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>Father's Name:</strong> <?= htmlspecialchars($data['fatherName']) ?></div>
                    <div><strong>Father's Mobile Number:</strong> <?= htmlspecialchars($data['fatherMobile']) ?></div>
                    <div><strong>Father's Occupation:</strong> <?= htmlspecialchars($data['fatherOccupation']) ?></div>
                    <div><strong>Father's Address:</strong> <?= htmlspecialchars($data['fatherAddress']) ?></div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Mother's Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>Mother's  Name:</strong> <?= htmlspecialchars($data['motherName']) ?></div>
                    <div><strong>Mother's  Mobile Number:</strong> <?= htmlspecialchars($data['motherMobile']) ?></div>
                    <div><strong>Mother's  Occupation:</strong> <?= htmlspecialchars($data['motherOccupation']) ?></div>
                    <div><strong>Mother's  Address:</strong> <?= htmlspecialchars($data['motherAddress']) ?></div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Guardian's Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>Guardian's  Name:</strong> <?= htmlspecialchars($data['guardianName']) ?></div>
                    <div><strong>Guardian's  Mobile Number:</strong> <?= htmlspecialchars($data['guardianMobile']) ?></div>
                    <div><strong>Guardian's  Occupation:</strong> <?= htmlspecialchars($data['guardianOccupation']) ?></div>
                    <div><strong>Guardian's  Address:</strong> <?= htmlspecialchars($data['guardianAddress']) ?></div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Emergency Contact</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>Emergency Contact Name:</strong> <?= htmlspecialchars($data['emergencyName']) ?></div>
                    <div><strong>Emergency Contact  Mobile Number:</strong> <?= htmlspecialchars($data['emergencyMobile']) ?></div>
                    <div><strong>Emergency Contact  Relationship:</strong> <?= htmlspecialchars($data['emergencyRelationship']) ?></div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-4 mt-10">
                <a href="new-student.php" class="px-6 py-2 bg-yellow-500 hover:bg-yellow-400 text-white rounded shadow">Edit</a>
                <form method="POST" action="../controller/student-controller.php">
                    <input type="hidden" name="final_submit" value="1">
                    <input type="hidden" name="generated_id" value="<?= htmlspecialchars($generate_id) ?>">
                    <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-500 text-white rounded shadow">
                        Finish & Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
