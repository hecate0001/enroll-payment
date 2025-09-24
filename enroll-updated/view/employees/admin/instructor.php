<?php
include "../../../db/config.php";
session_start();

$search = "";
$resultToUse = null;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'toggle_status' && isset($_POST['toggle_id'])) {
            $toggleId = $_POST['toggle_id'];

            $stmt = $conn->prepare("SELECT status FROM instructors WHERE id = ?");
            $stmt->bind_param("i", $toggleId);
            $stmt->execute();
            $result = $stmt->get_result();
            $status = $result->fetch_assoc()['status'];

            $newStatus = ($status === 'active') ? 'inactive' : 'active';
            $update = $conn->prepare("UPDATE instructors SET status = ? WHERE id = ?");
            $update->bind_param("si", $newStatus, $toggleId);
            $update->execute();

            
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();

        } elseif ($_POST['action'] === 'add_instructor' && isset($_POST['name'], $_POST['password'], $_POST['cpass'], $_POST['role'], $_POST['id_num'])) {
            $username = $_POST["id_num"];
            $name = $_POST["name"];
            $password = $_POST["password"];
            $cpass = $_POST["cpass"];
            $role = $_POST["role"];

            $errors = [];

            if (empty($name)) {
                $errors[] = "<p class='text-red-500'>Name is Required!</p>";
            }
            if (empty($password)) {
                $errors[] = "<p class='text-red-500'>Password is Required!</p>";
            }
            if (empty($cpass)) {
                $errors[] = "<p class='text-red-500'>Confirm Password is Required!</p>";
            }
            if ($password != $cpass) {
                $errors[] = "<p class='text-red-500'>Passwords do not match!</p>";
            }

            if (empty($errors)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = $conn->prepare("INSERT INTO instructors (id_num, name, password, department) VALUES (?, ?, ?, ?)");
                $sql->bind_param("ssss", $username, $name, $hashed_password, $role);

                if ($sql->execute()) {
                    
                    $_SESSION["generate_id"] = generate_Id($conn);
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit();
                } else {
                    echo "<p class='text-red-500'>Error: " . htmlspecialchars($sql->error) . "</p>";
                }
            }else {
                foreach ($errors as $error) {
                    echo $error;
                }
            }
        } elseif (isset($_POST["search"]) && !empty(trim($_POST["search"]))) {
            $search = trim($_POST["search"]);

            $sql = $conn->prepare("SELECT id, id_num, name, course, status, date FROM instructors 
                                   WHERE username LIKE CONCAT('%', ?, '%') 
                                   OR role LIKE CONCAT('%', ?, '%') 
                                   OR status LIKE CONCAT('%', ?, '%')");
            $sql->bind_param("sss", $search, $search, $search);
            $sql->execute();
            $resultToUse = $sql->get_result();
        }
    }
}


if (!$resultToUse) {
    $sql = $conn->prepare("SELECT id, id_num, name, department, status, date FROM instructors");
    $sql->execute();
    $resultToUse = $sql->get_result();
}


function generate_Id($conn){
    $year = date("Y");
    do {
        $digits = [];
        for ($i = 0; $i < 5; $i++) {
            $digits[] = rand(1, 9);
        }
        $randomDigits = implode('', $digits);
        $generated_id = $year . '-' . $randomDigits;

        $check = $conn->prepare("SELECT id_num FROM instructors WHERE id_num = ?");
        $check->bind_param("s", $generated_id);
        $check->execute();
        $result = $check->get_result();
    } while ($result && $result->num_rows > 0);

    return $generated_id;
}

if (!isset($_SESSION["generate_id"])) {
    $_SESSION["generate_id"] = generate_Id($conn);
}
$generate_id = $_SESSION["generate_id"];
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>Admins</title>
</head>
<body class="bg-gray-900 text-white">
    <div class="relative min-h-screen flex items-start justify-center pt-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl w-full">
            <div class="bg-gray-800 rounded-xl shadow-lg p-8">
                <div class="mb-4">
                    <a href="admin/../dashboard.php" class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition">
                        ← Dashboard
                    </a>
                </div>

                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-semibold text-yellow-400">Admins</h1>
                    <button onclick="document.getElementById('addModal').classList.remove('hidden');" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-semibold py-2 px-5 rounded-lg">
                        Add Admin
                    </button>
                </div>

                <form method="POST" class="mb-6 flex justify-end gap-3">
                    <input type="hidden" name="action" value="search_instructors">
                    <input type="text" placeholder="Search admins..." name="search" id="employeeSearch" value="<?php echo htmlspecialchars($search); ?>" 
                        class="px-4 py-2 rounded-md bg-gray-700 text-white border border-gray-600 focus:ring-2 focus:ring-yellow-500 focus:outline-none w-72">
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-semibold py-2 px-5 rounded-lg">
                        Search
                    </button>
                </form>

                <div class="overflow-x-auto max-h-[600px] border border-gray-700 rounded-lg">
                    <table class="min-w-full bg-gray-800 text-sm text-white">
                        <thead class="text-left bg-gray-700">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">ID Number</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Course</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($resultToUse && $resultToUse->num_rows > 0) {
                                $id = 1;
                                while ($row = $resultToUse->fetch_assoc()) {
                                    $course = isset($row['department']) ? $row['department'] : '';
                                    echo "<tr class='border-t border-gray-700'>
                                        <td class='px-4 py-3'>{$id}</td>
                                        <td class='px-4 py-3'>" . htmlspecialchars($row['id_num']) . "</td>
                                        <td class='px-4 py-3'>" . htmlspecialchars($row['name']) . "</td>
                                        <td class='px-4 py-3'>" . htmlspecialchars($course) . "</td>
                                        <td class='px-4 py-3'>" . htmlspecialchars($row['status']) . "</td>
                                        <td class='px-4 py-3'>" . htmlspecialchars($row['date']) . "</td>
                                        <td class='px-4 py-3'>
                                            <form method='POST' class='inline'>
                                                <input type='hidden' name='action' value='toggle_status'>
                                                <input type='hidden' name='toggle_id' value='" . htmlspecialchars($row['id']) . "'>
                                                <button type='submit' class='bg-yellow-500 hover:bg-yellow-600 text-gray-900 px-3 py-1 rounded font-medium'>
                                                    Toggle Status
                                                </button>
                                            </form>
                                        </td>
                                    </tr>";
                                    $id++;
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center py-4 text-gray-300'>No results found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-gray-800 rounded-xl p-8 w-full max-w-md relative">
            <h2 class="text-2xl font-semibold text-yellow-400 mb-6">Add Admin</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_instructor">
                <input type="hidden" name="id_num" value="<?php echo htmlspecialchars($generate_id); ?>">

                <div class="mb-4">
                    <label class="block mb-1 text-sm">ID Number</label>
                    <input type="text" readonly class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded" value="<?php echo htmlspecialchars($generate_id); ?>">
                </div>
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded" placeholder="Enter name">
                </div>
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded" placeholder="Password">
                </div>
                <div class="mb-4">
                    <label class="block mb-1 text-sm">Confirm Password</label>
                    <input type="password" name="cpass" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded" placeholder="Confirm password">
                </div>
                <div class="mb-6">
                    <label class="block mb-1 text-sm">Department</label>
                    <select name="role" required class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded">
                        <option value="CSD">CSD</option>
                        <option value="CJDS">CJDS</option>
                        <option value="ENG DEPARTMENT">Engineering Department</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        Cancel
                    </button>
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 px-4 py-2 rounded font-semibold">
                        Add
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
