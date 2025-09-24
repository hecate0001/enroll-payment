<?php
session_start();
require_once '../db/config.php';
require_once '../model/student-model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Final submission from show-form.php
    if (isset($_POST['final_submit'])) {
        if (!isset($_SESSION['form_data'])) {
            header('Location: ../view/new-student.php');
            exit;
        }

        $formData = $_SESSION['form_data'];
        $model = new StudentModel($conn);

        if ($model->saveStudent($formData)) {
            unset($_SESSION['form_data']);
            header("Location: ../view/success.php");
        } else {
            header("Location: ../view/show-form.php?status=failed");
        }
        exit;
    }

    // Initial form submission from new-student.php
    $data = [
        'course' => $_POST['course'] ?? '',
        'firstName' => $_POST['firstName'] ?? '',
        'middleName' => $_POST['middleName'] ?? '',
        'lastName' => $_POST['lastName'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'suffix' => $_POST['suffix'] ?? '',
        'address' => $_POST['address'] ?? '',
        'zip' => $_POST['zip'] ?? '',
        'birthDate' => $_POST['birthDate'] ?? '',
        'age' => $_POST['age'] ?? '',
        'religion' => $_POST['religion'] ?? '',
        'civilStatus' => $_POST['civilStatus'] ?? '',
        'region' => $_POST['region'] ?? '',
        'province' => $_POST['province'] ?? '',
        'city' => $_POST['city'] ?? '',
        'barangay' => $_POST['barangay'] ?? '',
        'mobile' => $_POST['mobile'] ?? '',
        'email' => $_POST['email'] ?? '',
        'primarySchool' => $_POST['primarySchool'] ?? '',
        'primaryGradYear' => isset($_POST['primaryGradYear']) ? (int)$_POST['primaryGradYear'] : 0,
        'secondarySchool' => $_POST['secondarySchool'] ?? '',
        'secondaryGradYear' => isset($_POST['secondaryGradYear']) ? (int)$_POST['secondaryGradYear'] : 0,
        'fatherName' => $_POST['fatherName'] ?? '',
        'fatherMobile' => $_POST['fatherMobile'] ?? '',
        'fatherOccupation' => $_POST['fatherOccupation'] ?? '',
        'fatherAddress' => $_POST['fatherAddress'] ?? '',
        'motherName' => $_POST['motherName'] ?? '',
        'motherMobile' => $_POST['motherMobile'] ?? '',
        'motherOccupation' => $_POST['motherOccupation'] ?? '',
        'motherAddress' => $_POST['motherAddress'] ?? '',
        'guardianName' => $_POST['guardianName'] ?? '',
        'guardianMobile' => $_POST['guardianMobile'] ?? '',
        'guardianOccupation' => $_POST['guardianOccupation'] ?? '',
        'guardianAddress' => $_POST['guardianAddress'] ?? '',
        'emergencyName' => $_POST['emergencyName'] ?? '',
        'emergencyMobile' => $_POST['emergencyMobile'] ?? '',
        'emergencyRelationship' => $_POST['emergencyRelationship'] ?? ''
    ];

    $errors = [];

    // Required fields validation
    $requiredFields = [
        'course','firstName','lastName','gender','address','zip','birthDate','age',
        'religion','civilStatus','region','province','city','barangay','mobile','email',
        'primarySchool','primaryGradYear','secondarySchool','secondaryGradYear',
        'fatherName','fatherMobile','motherName','motherMobile',
        'emergencyName','emergencyMobile','emergencyRelationship'
    ];
    foreach ($requiredFields as $field) {
        if (empty($data[$field])) {
            $errors[] = ucfirst($field) . " is required.";
        }
    }

    // ZIP code validation
    if (!ctype_digit($data['zip']) || (int)$data['zip'] < 1000 || (int)$data['zip'] > 9999) {
        $errors[] = "ZIP code must be a 4-digit positive number.";
    }

    // Mobile numbers validation
    $mobileFields = ['mobile', 'fatherMobile', 'motherMobile', 'guardianMobile', 'emergencyMobile'];
    foreach ($mobileFields as $field) {
        if (!empty($data[$field]) && (!ctype_digit($data[$field]) || strlen($data[$field]) < 10)) {
            $errors[] = ucfirst($field) . " must be at least 10 digits and contain numbers only.";
        }
    }

    // Age validation
    if (!ctype_digit((string)$data['age']) || (int)$data['age'] < 1 || (int)$data['age'] > 120) {
        $errors[] = "Age must be a valid number between 1 and 120.";
    }

    // Gender validation
    $allowedGenders = ['Male','Female','Other'];
    if (!in_array($data['gender'], $allowedGenders)) {
        $errors[] = "Gender must be one of: " . implode(", ", $allowedGenders) . ".";
    }

    // Civil status validation
    $allowedStatus = ['Single','Married','Widowed','Divorced'];
    if (!in_array($data['civilStatus'], $allowedStatus)) {
        $errors[] = "Civil status must be one of: " . implode(", ", $allowedStatus) . ".";
    }

    // Graduation year validation
    $currentYear = (int)date("Y");
    if (!ctype_digit((string)$data['primaryGradYear']) || $data['primaryGradYear'] < 1900 || $data['primaryGradYear'] > $currentYear) {
        $errors[] = "Primary graduation year must be a valid year.";
    }
    if (!ctype_digit((string)$data['secondaryGradYear']) || $data['secondaryGradYear'] < 1900 || $data['secondaryGradYear'] > $currentYear) {
        $errors[] = "Secondary graduation year must be a valid year.";
    }

    // Letters-only fields
    $alphaFields = ['firstName', 'middleName', 'lastName', 'suffix', 'province', 'city', 'fatherName', 'motherName', 'guardianName', 'emergencyName', 'emergencyRelationship'];
    foreach ($alphaFields as $field) {
        if (!empty($data[$field]) && !preg_match('/^[a-zA-Z\s\-]+$/', $data[$field])) {
            $errors[] = ucfirst($field) . " must contain letters only.";
        }
    }

    // Email format
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Stop if errors
    if (!empty($errors)) {
        $_SESSION['form_data'] = $data; // Keep form data
        $errorMessage = urlencode(implode("\n", $errors));
        header("Location: ../view/new-student.php?status=invalid&msg=$errorMessage");
        exit();
    }

    // Email duplication check
    $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE email = ?");
    $stmt->bind_param("s", $data['email']);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        $_SESSION['form_data'] = $data; // Keep form data
        $errorMessage = urlencode("The email address is already registered.");
        header("Location: ../view/new-student.php?status=invalid&msg=$errorMessage");
        exit();
    }


    // Store valid data and redirect to preview
    $_SESSION['form_data'] = $data;

    // Generate Student Number (Year + 5 digits)
    $_SESSION['generate_id'] = date("Y") . '-' . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);

    // Password is the last name
    $_SESSION['generate_password'] = $data['lastName'];
    header("Location: ../view/show-form.php");
    exit();
}
