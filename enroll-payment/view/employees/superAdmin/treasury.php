<?php
declare(strict_types=1);
include "../../../db/config.php";
session_start();

/* Flash helpers for PRG */
function flash_push(array $items): void {
    $_SESSION['swals'] = array_merge($_SESSION['swals'] ?? [], $items);
}
function flash_drain(): array {
    $items = $_SESSION['swals'] ?? [];
    unset($_SESSION['swals']);
    return $items;
}

/* Access control */
if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? null) !== 'superadmin') {
    http_response_code(403);
    exit("Forbidden");
}

/* DB setup */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');

/* CSRF */
function ensure_csrf_token(): void {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function validate_csrf_or_fail(string $redirectTo): void {
    $token = $_POST['csrf_token'] ?? null;
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(400);
        flash_push([['icon'=>'error','title'=>'Invalid CSRF','text'=>'Please reload the page and try again.']]);
        header("Location: {$redirectTo}");
        exit;
    }
}

/* Utils */
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function generateId(mysqli $conn): string {
    $year = date("Y");
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $digits = '';
        for ($i=0; $i<5; $i++) $digits .= (string) random_int(1,9);
        $candidate = $year . '-' . $digits;
        $q = $conn->prepare("SELECT 1 FROM add_accounts WHERE username=? LIMIT 1");
        $q->bind_param("s", $candidate);
        $q->execute();
        if (!$q->get_result()->fetch_row()) return $candidate;
    }
    return $year . '-' . (string) random_int(10000, 99999);
}
function validate_name(string $name): ?string {
    $name = trim(preg_replace('/\s+/', ' ', $name));
    if ($name === '' || mb_strlen($name) > 100) return 'Name must be 1–100 characters.';
    return null;
}
function validate_password_rules(string $pw): ?string {
    if (strlen($pw) < 8) return 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $pw)) return 'Password needs an uppercase letter.';
    if (!preg_match('/[a-z]/', $pw)) return 'Password needs a lowercase letter.';
    if (!preg_match('/\d/', $pw)) return 'Password needs a digit.';
    return null;
}

/* Init */
ensure_csrf_token();
if (!isset($_SESSION['generate_id'])) $_SESSION['generate_id'] = generateId($conn);
$generate_id = $_SESSION['generate_id'];

$resultToUse = null;
$swals = flash_drain(); // load flash messages from previous POST

/* POST actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_or_fail('treasury.php');

    // Search (you could also convert this form to GET to avoid POST refresh prompts)
    if (isset($_POST['search']) && trim($_POST['search']) !== '') {
        $search = trim($_POST['search']);
        $stmt = $conn->prepare(
            "SELECT id, name, username, status, date
             FROM add_accounts
             WHERE role = 'treasury'
               AND (username LIKE CONCAT('%', ?, '%')
                 OR name LIKE CONCAT('%', ?, '%')
                 OR status LIKE CONCAT('%', ?, '%'))
             ORDER BY date DESC"
        );
        $stmt->bind_param("sss", $search, $search, $search);
        $stmt->execute();
        $resultToUse = $stmt->get_result();

    // Toggle status
    } elseif (isset($_POST['toggle_id'])) {
        $toggleId = (int) $_POST['toggle_id'];
        $sel = $conn->prepare("SELECT role, status FROM add_accounts WHERE id = ?");
        $sel->bind_param("i", $toggleId);
        $sel->execute();
        $acc = $sel->get_result()->fetch_assoc();

        if (!$acc) {
            flash_push([['icon'=>'error','title'=>'Not found','text'=>'Account does not exist.']]);
        } elseif ($acc['role'] === 'superadmin') {
            flash_push([['icon'=>'error','title'=>'Action blocked','text'=>'Cannot modify superadmin.']]);
        } else {
            $new = ($acc['status'] === 'active') ? 'inactive' : 'active';
            $upd = $conn->prepare("UPDATE add_accounts SET status = ? WHERE id = ?");
            $upd->bind_param("si", $new, $toggleId);
            $upd->execute();
            flash_push([['icon'=>'success','title'=>'Status updated','text'=>"Account is now {$new}."]]);
        }
        header("Location: treasury.php");
        exit;

    // Create treasury account
    } elseif (isset($_POST['name'], $_POST['password'], $_POST['cpass'])) {
        $name = (string) $_POST['name'];
        $username = (string) ($_SESSION['generate_id'] ?? generateId($conn));
        $password = (string) $_POST['password'];
        $cpass = (string) $_POST['cpass'];
        $errors = [];

        if ($e = validate_name($name)) $errors[] = $e;
        if ($password !== $cpass) $errors[] = 'Passwords do not match.';
        if (!$errors && ($e = validate_password_rules($password))) $errors[] = $e;

        if ($errors) {
            $msgs = array_map(fn($m)=>['icon'=>'warning','title'=>'Validation','text'=>$m], $errors);
            flash_push($msgs);
            header("Location: treasury.php");
            exit;
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $conn->prepare(
                    "INSERT INTO add_accounts (name, username, password, role, status)
                     VALUES (?, ?, ?, 'treasury', 'active')"
                );
                $stmt->bind_param("sss", $name, $username, $hash);
                $stmt->execute();
                unset($_SESSION['generate_id']);
                $_SESSION['generate_id'] = generateId($conn);
                flash_push([['icon'=>'success','title'=>'Created','text'=>'Treasury account created.']]);
                header("Location: treasury.php");
                exit;
            } catch (mysqli_sql_exception $ex) {
                if ((int)$ex->getCode() === 1062) {
                    $_SESSION['generate_id'] = generateId($conn);
                    flash_push([['icon'=>'error','title'=>'ID collision','text'=>'Generated ID already exists. Try again.']]);
                } else {
                    flash_push([['icon'=>'error','title'=>'Error','text'=>'Failed to create account.']]);
                }
                header("Location: treasury.php");
                exit;
            }
        }
    }
}

/* Default list */
if (!$resultToUse) {
    $stmt = $conn->prepare(
        "SELECT id, name, username, status, date
         FROM add_accounts
         WHERE role = 'treasury'
         ORDER BY date DESC"
    );
    $stmt->execute();
    $resultToUse = $stmt->get_result();
}

?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style.css">
    <title>Treasury</title>
</head>
<body>
<div class="relative min-h-screen w-full flex bg-gray-900">
    <!-- Sidebar -->
    <aside class="w-90 min-h-screen bg-gray-800 border-r border-gray-700 flex flex-col z-20">
        <div class="p-6 flex-1 flex flex-col">
            <h2 class="text-2xl font-bold text-yellow-500 mb-8">Admins & Employees</h2>
            <button onclick="document.getElementById('addModal').classList.remove('hidden');" class="w-full py-2 px-4 bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold rounded-lg shadow transition">
                Add Treasury
            </button>
            <nav class="flex flex-col gap-4 mt-6">
                <a href="admins.php" class="text-yellow-300 hover:text-white transition">Admins</a>
                <a href="employee.php" class="text-yellow-300 hover:text-white transition">Employees</a>
                <a href="treasury.php" class="text-white font-semibold transition">Treasury</a>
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
        <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
        <div class="relative z-10 w-full max-w-5xl p-6">
            <h1 class="text-2xl font-bold text-white mb-4">Treasury</h1>

            <div class="flex items-center justify-between mb-4">
                <form method="POST" class="flex items-center gap-2 ml-auto">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <input type="text" placeholder="Search treasury..." class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-500" name="search">
                    <button class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded-lg shadow transition">Search</button>
                </form>
            </div>

            <div class="overflow-x-auto max-h-[600px] rounded-lg shadow">
                <table class="min-w-full bg-gray-800 text-white border border-gray-700">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">#</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">ID Number</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Name</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Status</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Date</th>
                            <th class="px-4 py-3 border-b border-gray-700 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($resultToUse && $resultToUse->num_rows > 0) {
                            $seq = 1;
                            while ($row = $resultToUse->fetch_assoc()) {
                                $rid = (int)$row['id'];
                                echo "<tr>
                                    <td class='px-4 py-3 border-b border-gray-700'>".$seq."</td>
                                    <td class='px-4 py-3 border-b border-gray-700'>".e($row['username'])."</td>
                                    <td class='px-4 py-3 border-b border-gray-700'>".e($row['name'])."</td>
                                    <td class='px-4 py-3 border-b border-gray-700'>".e($row['status'])."</td>
                                    <td class='px-4 py-3 border-b border-gray-700'>".e($row['date'])."</td>
                                    <td class='px-4 py-3 border-b border-gray-700 space-x-2'>
                                        <form method='POST' class='inline'>
                                            <input type='hidden' name='csrf_token' value='".e($_SESSION['csrf_token'])."'>
                                            <input type='hidden' name='toggle_id' value='".$rid."'>
                                            <button type='submit' class='bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-semibold'>Toggle Status</button>
                                        </form>
                                    </td>
                                </tr>";
                                $seq++;
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-3 text-gray-300'>No results found.</td></tr>";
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
    <div class="absolute inset-0 bg-[url('img/bg-main.png')] bg-cover bg-center bg-no-repeat opacity-25 pointer-events-none bg-fixed"></div>
    <div class="bg-gray-800 rounded-lg shadow-lg p-8 w-full max-w-md relative">
        <h2 class="text-xl font-bold text-yellow-500 mb-4">Add Treasury</h2>
        <form method="POST" class="space-y-4" id="createTreasuryForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <div>
                <label class="block text-white mb-2" for="name">Full name</label>
                <input type="text" id="name" name="name"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"
                       maxlength="100" required>
            </div>

            <div>
                <label class="block text-white mb-2" for="generatedId">ID</label>
                <input type="text" id="generatedId" readonly
                       class="w-full px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded"
                       value="<?= e($generate_id) ?>">
            </div>

            <div>
                <label class="block text-white mb-2" for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"
                       placeholder="Enter Password" required
                       pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$"
                       title="At least 8 characters, with upper, lower, and a digit">
            </div>

            <div>
                <label class="block text-white mb-2" for="cpass">Confirm Password</label>
                <input type="password" id="cpass" name="cpass"
                       class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none"
                       placeholder="Confirm Password" required>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-gray-900 font-bold rounded-lg hover:bg-yellow-600 transition">Add</button>
            </div>
        </form>
        <button type="button" onclick="document.getElementById('addModal').classList.add('hidden');" class="absolute top-2 right-2 text-white text-xl">&times;</button>
    </div>
</div>

<!-- SweetAlert queue from PHP -->
<script>
window._swalQueue = window._swalQueue || [];
<?php if (!empty($swals)): ?>
window._swalQueue.push(...<?= json_encode($swals, JSON_UNESCAPED_UNICODE) ?>);
<?php endif; ?>

// Drain the queue after DOM ready
document.addEventListener('DOMContentLoaded', () => {
    const next = () => {
        const item = window._swalQueue.shift();
        if (!item) return;
        Swal.fire(item).then(next);
    };
    next();
});

// Client-side validation before submit
document.getElementById('createTreasuryForm')?.addEventListener('submit', function (e) {
     const name = this.querySelector('#name').value.trim();
    const pw = this.querySelector('#password').value;
    const cpw = this.querySelector('#cpass').value;
    const submitBtn = this.querySelector('button[type="submit"]');

    if (name.length < 1 || name.length > 100) {
        e.preventDefault();
        return Swal.fire({icon:'warning',title:'Validation',text:'Name must be 1–100 characters.'});
    }
    if (pw !== cpw) {
        e.preventDefault();
        return Swal.fire({icon:'warning',title:'Validation',text:'Passwords do not match.'});
    }
    const req = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    if (!req.test(pw)) {
        e.preventDefault();
        return Swal.fire({icon:'warning',title:'Validation',text:'Password must be 8+ chars with upper, lower, and a digit.'});
    }

    // Disable submit button to prevent double clicks
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
});
</script>
</body>
</html>
