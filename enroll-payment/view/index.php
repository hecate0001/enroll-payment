<?php
declare(strict_types=1);
include "../db/config.php";
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');

/* Collect SWAL messages here */
$swals = [];
function alert($icon, $title, $text) {
    global $swals;
    $swals[] = ['icon'=>$icon, 'title'=>$title, 'text'=>$text];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $employee_num = trim((string)($_POST["employee-number"] ?? ''));
    $password     = (string)($_POST["password"] ?? '');

    $errors = [];
    if ($employee_num === '') $errors[] = "Employee Number is required.";
    if ($password === '')     $errors[] = "Password is required.";

    if ($errors) {
        foreach ($errors as $err) alert('warning', 'Missing Input', $err);
    } else {
        $stmt = $conn->prepare("SELECT id, name, username, password, role, status 
                                 FROM add_accounts WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $employee_num);
        $stmt->execute();
        $res = $stmt->get_result();

        $authenticated = false;

        if ($row = $res->fetch_assoc()) {
            if ($row['status'] !== 'active') {
                alert('error', 'Account Disabled', 'This account is inactive. Please contact an administrator.');
            } elseif (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'       => (int)$row['id'],
                    'username' => $row['username'],
                    'name'     => $row['name'],
                    'role'     => $row['role'],
                ];
                $authenticated = true;

                switch ($row['role']) {
                    case 'superadmin':
                        header("Location: ../view/employees/superadmin/admins.php");
                        exit;
                    case 'admin':
                        header("Location: ../view/employees/admin/dashboard.php");
                        exit;
                    case 'treasury':
                        header("Location: ../view/employees/treasury/transaction.php");
                        exit;
                    case 'employee':
                        header("Location: ../view/employees/applications.php");
                        exit;
                    case 'student':
                        header("Location: ../view/students/student.php");
                        exit;
                    default:
                        alert('error', 'Access Error', 'Your role is not recognized.');
                }
            } else {
                alert('error', 'Incorrect Password', 'The password you entered is incorrect.');
            }
        }

        if (!$authenticated && $res->num_rows === 0) {
            alert('error', 'User Not Found', 'No account found with that ID.');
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
<title>NCST Login</title>
</head>
<body>
<div class="relative min-h-screen w-full flex items-center justify-center bg-gray-900">
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="max-w-lg mx-auto p-6 border border-gray-700 rounded-lg shadow-sm bg-gray-800 z-10 w-full">
        <form method="POST" id="loginForm" class="flex flex-col gap-2 w-full text-base" novalidate>
            <h1 class="text-2xl font-bold mb-4 text-yellow-500 text-center">NCST Login</h1>

            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="employee-number" placeholder="ID Number"
                       class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" />
                <p class="text-xs text-gray-400 mt-1">Use your ID (e.g., 2025-12345)</p>
            </div>
            <div class="relative z-0 w-full mb-5 group">
                <input type="password" name="password" placeholder="Password"
                       class="block py-2.5 px-0 w-full border-0 border-b-2 border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:outline-none" />
            </div>
            <button type="submit" class="mt-4 py-2 px-4 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-500 transition-all duration-200 font-bold">
                Login
            </button>
            <a href="new-student.php"
               class="mt-4 py-2 px-4 bg-yellow-500 text-white rounded-lg shadow-md hover:bg-yellow-600 transition-all duration-200 font-bold text-center block">
               New Student
            </a>
        </form>
    </div>
</div>

<!-- SweetAlert queue for PHP messages -->
<script>
window._swalQueue = <?= json_encode($swals, JSON_UNESCAPED_UNICODE) ?>;
document.addEventListener('DOMContentLoaded', () => {
  const next = () => {
    const item = window._swalQueue.shift();
    if (!item) return;
    Swal.fire(item).then(next);
  };
  next();
});

// Client-side validation + submit lock
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    const empField = this.querySelector('input[name="employee-number"]');
    const pwField  = this.querySelector('input[name="password"]');
    const emp = empField.value.trim();
    const pw  = pwField.value;
    const submitBtn = this.querySelector('button[type="submit"]');

    if (emp === '') {
        e.preventDefault();
        return Swal.fire({icon:'warning', title:'Validation', text:'Employee Number is required.'})
                 .then(() => empField.focus());
    }
    if (pw === '') {
        e.preventDefault();
        return Swal.fire({icon:'warning', title:'Validation', text:'Password is required.'})
                 .then(() => pwField.focus());
    }
    if (pw.length < 8) {
        e.preventDefault();
        return Swal.fire({icon:'warning', title:'Validation', text:'Password must be at least 8 characters long.'})
                 .then(() => pwField.focus());
    }

    // Disable button to prevent double click
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
});
</script>
</body>
</html>
