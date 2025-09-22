<?php
    include "../db/config.php";

    if (isset($_GET['id'])) {
        $student_id = $_GET['id'];

        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            
        } else {
            echo "Student not found.";
            exit;
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "No student ID provided.";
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
<div class="max-w-5xl mx-auto bg-gradient-to-br from-white to-gray-50 p-10 rounded-3xl shadow-2xl mt-10 animate-fade-in">
    <!-- Header -->
     <div class="mb-6">
        <button type="button" onclick="window.history.back();" class="mt-2 mb-4 py-2 px-4 bg-gray-600 font-bold text-white rounded-lg shadow-md hover:bg-gray-500 transition-all duration-200">
            Back
        </button>
    </div> 

    <div class="text-center border-b pb-6 mb-10">
        <h1 class="text-5xl font-extrabold text-gray-800 tracking-tight">
            <?php
                $first = isset($row['firstName']) ? $row['firstName'] : '';
                $middle = isset($row['middleName']) ? $row['middleName'] : '';
                $last = isset($row['lastName']) ? $row['lastName'] : '';
                $fullName = trim($first . ' ' . $middle . ' ' . $last);
                echo !empty($fullName) ? htmlspecialchars($fullName) : 'N/A';
            ?>
        </h1>
        <p class="text-lg text-indigo-500 font-medium mt-2">
            Status: 
            <?php
                $status = isset($row['status']) ? $row['status'] : '';
                echo !empty($status) ? htmlspecialchars($status) : 'N/A';
            ?>
        </p>
    </div>

    <!-- Body -->
    <div class="space-y-10">
        <?php
            function section($title, $items) {
                echo '<div>';
                echo '<h2 class="text-2xl font-semibold text-indigo-600 border-l-4 border-indigo-400 pl-3 mb-4">' . htmlspecialchars($title) . '</h2>';
                echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">';
                foreach ($items as $label => $value) {
                    $safeLabel = htmlspecialchars($label);
                    $safeValue = (!empty($value) || $value === "0") ? htmlspecialchars($value) : 'N/A';
                    echo '<div class="bg-white p-4 rounded-xl shadow hover:shadow-md transition duration-300">';
                    echo '<strong>' . $safeLabel . ':</strong> ' . $safeValue;
                    echo '</div>';
                }
                echo '</div></div>';
            }

            section("Personal Information", [
                "Course" => isset($row['course']) ? $row['course'] : '',
                "Suffix" => isset($row['suffix']) ? $row['suffix'] : '',
                "Region" => isset($row['region']) ? $row['region'] : '',
                "Province" => isset($row['province']) ? $row['province'] : '',
                "City" => isset($row['city']) ? $row['city'] : '',
                "Barangay" => isset($row['barangay']) ? $row['barangay'] : '',
                "Address" => isset($row['address']) ? $row['address'] : '',
                "Zip Code" => isset($row['zip']) ? $row['zip'] : '',
                "Birthday" => isset($row['birthDate']) ? $row['birthDate'] : '',
                "Sex" => isset($row['gender']) ? $row['gender'] : '',
                "Civil Status" => isset($row['civilStatus']) ? $row['civilStatus'] : '',
                "Religion" => isset($row['religion']) ? $row['religion'] : ''
            ]);

            section("Family Information", [
                "Father's Name" => isset($row['fatherName']) ? $row['fatherName'] : '',
                "Father's Occupation" => isset($row['fatherOccupation']) ? $row['fatherOccupation'] : '',
                "Mother's Name" => isset($row['motherName']) ? $row['motherName'] : '',
                "Mother's Occupation" => isset($row['motherOccupation']) ? $row['motherOccupation'] : '',
                "Guardian's Name" => isset($row['guardianName']) ? $row['guardianName'] : ''
            ]);

            section("Contact Information", [
                "Phone Number" => isset($row['mobile']) ? $row['mobile'] : '',
                "Email Address" => isset($row['email']) ? $row['email'] : '',
                "Emergency Contact Name" => isset($row['emergencyName']) ? $row['emergencyName'] : '',
                "Emergency Contact Number" => isset($row['emergencyMobile']) ? $row['emergencyMobile'] : ''
            ]);

            section("Educational Background", [
                "Primary School" => isset($row['primarySchool']) ? $row['primarySchool'] : '',
                "Primary Grad Year" => isset($row['primaryGradYear']) ? $row['primaryGradYear'] : '',
                "Secondary School" => isset($row['secondarySchool']) ? $row['secondarySchool'] : '',
                "Secondary Grad Year" => isset($row['secondaryGradYear']) ? $row['secondaryGradYear'] : ''
            ]);
        ?>
    </div>
    
</div>



</body>
</html>
