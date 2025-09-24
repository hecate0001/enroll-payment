<?php
class StudentModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    private function isDuplicate($email, $mobile) {
        $query = "SELECT id FROM students WHERE email = ? OR mobile = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        if (!$stmt) return true;

        $stmt->bind_param("ss", $email, $mobile);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

   public function saveStudent($data) {
   
    $generated_id = $this->generate_Id();
    $generated_password = $this->generatePassword();
    $hashedPassword = password_hash($generated_password, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO students (
        student_num, password, course, firstName, middleName, lastName, gender, suffix, address, zip,
        birthDate, age, religion, civilStatus, region, province, city, barangay, mobile, email,
        primarySchool, primaryGradYear, secondarySchool, secondaryGradYear,
        fatherName, fatherMobile, fatherOccupation, fatherAddress,
        motherName, motherMobile, motherOccupation, motherAddress,
        guardianName, guardianMobile, guardianOccupation, guardianAddress,
        emergencyName, emergencyMobile, emergencyRelationship
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?
    )";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
    "sssssssssssisissssssissssssssssssssssss",
    // exactly 39 chars
    $generated_id,
    $hashedPassword,
    $data['course'],
    $data['firstName'],
    $data['middleName'],
    $data['lastName'],
    $data['gender'],
    $data['suffix'],
    $data['address'],
    $data['zip'],
    $data['birthDate'],
    $data['age'],                 // i
    $data['religion'],
    $data['civilStatus'],
    $data['region'],
    $data['province'],
    $data['city'],
    $data['barangay'],
    $data['mobile'],
    $data['email'],
    $data['primarySchool'],
    $data['primaryGradYear'],     // i
    $data['secondarySchool'],
    $data['secondaryGradYear'],   // i
    $data['fatherName'],
    $data['fatherMobile'],
    $data['fatherOccupation'],
    $data['fatherAddress'],
    $data['motherName'],
    $data['motherMobile'],
    $data['motherOccupation'],
    $data['motherAddress'],
    $data['guardianName'],
    $data['guardianMobile'],
    $data['guardianOccupation'],
    $data['guardianAddress'],
    $data['emergencyName'],
    $data['emergencyMobile'],
    $data['emergencyRelationship']
);


    $result = $stmt->execute();

    if (!$result) {
        error_log("MySQLi Error: " . $stmt->error);
    }

    $stmt->close();

    
    $checkTempo = $this->conn->prepare("SELECT id_num FROM tempo_accounts WHERE id_num = ?");
    $checkTempo->bind_param("s", $generated_id);
    $checkTempo->execute();
    $checkTempoResult = $checkTempo->get_result();

    if ($checkTempoResult->num_rows === 0) {
        $insertTempo = $this->conn->prepare(
    "INSERT INTO tempo_accounts (firstName, lastName, id_num, password) VALUES (?, ?, ?, ?)"
    );
    $insertTempo->bind_param(
        "ssss",
        $data['firstName'],
        $data['lastName'],
        $generated_id,
        $hashedPassword
    );
    $insertTempo->execute();
    }

    return $result;
    }


    public function handleAccountGeneration() {
        if (!isset($_SESSION["generate_id"])) {
            $_SESSION["generate_id"] = $this->generate_Id();
        }

        if (!isset($_SESSION["generate_password"])) {
            $_SESSION["generate_password"] = $this->generatePassword();
        }

        $generate_id = $_SESSION["generate_id"];
        $generate_password = $_SESSION["generate_password"];
        $hashedPassword = password_hash($generate_password, PASSWORD_DEFAULT);

        if (!isset($_SESSION["account_inserted"])) {
            $checkTempo = $this->conn->prepare("SELECT id_num FROM tempo_accounts WHERE id_num = ?");
            $checkTempo->bind_param("s", $generate_id);
            $checkTempo->execute();
            $checkTempoResult = $checkTempo->get_result();

            if ($checkTempoResult->num_rows === 0) {
                $insertTempo = $this->conn->prepare("INSERT INTO tempo_accounts (id_num, password) VALUES (?, ?)");
                $insertTempo->bind_param("ss", $generate_id, $hashedPassword);
                $insertTempo->execute();
            }

            $checkStudent = $this->conn->prepare("SELECT student_num FROM students WHERE student_num = ?");
            $checkStudent->bind_param("s", $generate_id);
            $checkStudent->execute();
            $checkStudentResult = $checkStudent->get_result();

            if ($checkStudentResult->num_rows === 0) {
                $insertStudent = $this->conn->prepare("INSERT INTO students (student_num, password) VALUES (?, ?)");
                $insertStudent->bind_param("ss", $generate_id, $hashedPassword);
                $insertStudent->execute();
            }

            $_SESSION["account_inserted"] = true;
        }
    }

    private function generate_Id() {
        $year = date("Y");
        do {
            $digits = [];
            for ($i = 0; $i < 5; $i++) {
                $digits[] = rand(1, 9);
            }
            $randomDigits = implode('', $digits);
            $generated_id = $year . '-' . $randomDigits;

            $check = $this->conn->prepare("SELECT student_num FROM students WHERE student_num = ?");
            $check->bind_param("s", $generated_id);
            $check->execute();
            $result = $check->get_result();
        } while ($result && $result->num_rows > 0);

        return $generated_id;
    }

    private function generateSecurePassword($length = 8) {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password = '';
        $maxIndex = strlen($characters) - 1;
        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, $maxIndex)];
        }
        return $password;
    }

    private function generatePassword() {
        return $this->generateSecurePassword(8);
    }
}
?>
