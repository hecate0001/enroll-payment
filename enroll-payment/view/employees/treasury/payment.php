<?php
session_start();

// Redirect if no student session
if (empty($_SESSION['transaction_student'])) {
    header("Location: transaction.php");
    exit;
}

$student = $_SESSION['transaction_student'];

include "../../../db/config.php";

// Get latest enrollment for this student
$student_num = $student['student_num'] ?? '';
$enrollmentStmt = $conn->prepare("
    SELECT * 
    FROM enrollment 
    WHERE student_num = ? 
    ORDER BY id DESC 
    LIMIT 1
");
$enrollmentStmt->bind_param("s", $student_num);
$enrollmentStmt->execute();
$enrollmentRow = $enrollmentStmt->get_result()->fetch_assoc();

$enrollment_id = (int)($enrollmentRow['id'] ?? 0);
if (!$enrollment_id) {
    die("❌ Enrollment not found for student number: " . htmlspecialchars($student_num));
}

// Resolve student_id for payments.student_id
$student_id = (int)($enrollmentRow['student_id'] ?? 0);
if (!$student_id) {
    $stuIdStmt = $conn->prepare("SELECT id FROM students WHERE student_num = ? LIMIT 1");
    $stuIdStmt->bind_param("s", $student_num);
    $stuIdStmt->execute();
    $student_id = (int)($stuIdStmt->get_result()->fetch_assoc()['id'] ?? 0);
    $stuIdStmt->close();
}
if (!$student_id) {
    die("❌ Student ID not found for student number: " . htmlspecialchars($student_num));
}

// Calculate total_due excluding certain fee types
$feeTotalStmt = $conn->prepare("
    SELECT SUM(amount) AS total_due 
    FROM fee_settings 
    WHERE is_active = 1 
      AND enrollment_id = ? 
      AND type NOT IN ('cash_total', 'installment_charge', 'installment_total')
");
$feeTotalStmt->bind_param("i", $enrollment_id);
$feeTotalStmt->execute();
$total_due = (float)($feeTotalStmt->get_result()->fetch_assoc()['total_due'] ?? 0.0);

// Ensure balance record exists
$balCheckStmt = $conn->prepare("
    SELECT id, total_due, total_paid, balance 
    FROM balance 
    WHERE enrollment_id = ?
");
$balCheckStmt->bind_param("i", $enrollment_id);
$balCheckStmt->execute();
$balanceRow = $balCheckStmt->get_result()->fetch_assoc();

if (!$balanceRow) {
    $insertBalStmt = $conn->prepare("
        INSERT INTO balance (enrollment_id, total_due, total_paid, balance) 
        VALUES (?, ?, 0, ?)
    ");
    $insertBalStmt->bind_param("idd", $enrollment_id, $total_due, $total_due);
    $insertBalStmt->execute();

    $current_balance = $total_due;
    $total_paid = 0.0;
} else {
    $current_balance = (float)$balanceRow['balance'];
    $total_paid = (float)$balanceRow['total_paid'];
}

// Handle Payment Submission safely with a transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);

    $conn->begin_transaction();

    try {
        // Lock the balance row to prevent race conditions
        $lockStmt = $conn->prepare("
            SELECT id, total_due, total_paid, balance 
            FROM balance 
            WHERE enrollment_id = ? 
            FOR UPDATE
        ");
        $lockStmt->bind_param("i", $enrollment_id);
        $lockStmt->execute();
        $locked = $lockStmt->get_result()->fetch_assoc();

        if (!$locked) {
            // Create balance row if somehow missing
            $createBal = $conn->prepare("
                INSERT INTO balance (enrollment_id, total_due, total_paid, balance) 
                VALUES (?, ?, 0, ?)
            ");
            $createBal->bind_param("idd", $enrollment_id, $total_due, $total_due);
            $createBal->execute();
            $locked = [
                'total_due'   => $total_due,
                'total_paid'  => 0.0,
                'balance'     => $total_due,
            ];
        }

        $locked_total_due  = (float)$locked['total_due'];
        $locked_total_paid = (float)$locked['total_paid'];
        $locked_balance    = (float)$locked['balance'];

        // Dynamic minimum: allow clearing small remaining balances < 500
        $minPayment = min(500.0, $locked_balance);

        if ($amount < $minPayment) {
            throw new Exception("Minimum payment is ₱" . number_format($minPayment, 2));
        }
        if ($amount > $locked_balance) {
            throw new Exception("Payment amount cannot exceed remaining balance ₱" . number_format($locked_balance, 2));
        }

        // Insert payment
        $payStmt = $conn->prepare("
            INSERT INTO payments (student_id, amount, paid_at) 
            VALUES (?, ?, NOW())
        ");
        $payStmt->bind_param("id", $enrollment_id, $amount);
        if (!$payStmt->execute()) {
            throw new Exception("Payment failed: " . $payStmt->error);
        }
        $payment_id = $conn->insert_id;

        // Update balance totals
        $new_total_paid = $locked_total_paid + $amount;
        $new_balance    = $locked_total_due - $new_total_paid;

        $updateBalStmt = $conn->prepare("
            UPDATE balance 
            SET total_paid = ?, balance = ?, updated_at = NOW() 
            WHERE enrollment_id = ?
        ");
        $updateBalStmt->bind_param("ddi", $new_total_paid, $new_balance, $enrollment_id);
        $updateBalStmt->execute();

        // ✅ NEW: Update enrollment.status in same transaction
        if ($new_balance <= 0) {
            $new_status = 'paid';
        } elseif ($new_total_paid >= 300) {
            $new_status = 'enrolled';
        } else {
            $new_status = 'pending';
        }
        $updEnr = $conn->prepare("UPDATE enrollment SET status = ? WHERE id = ?");
        $updEnr->bind_param("si", $new_status, $enrollment_id);
        $updEnr->execute();

        // Maintain enrolled table if needed
        if ($new_total_paid >= 300) {
            $enrolledUpsert = $conn->prepare("
                INSERT INTO enrolled (student_num, firstName, middleName, lastName, course, status)
                VALUES (?, ?, ?, ?, ?, 'active')
                ON DUPLICATE KEY UPDATE status = VALUES(status)
            ");
            $enrolledUpsert->bind_param(
                "sssss",
                $enrollmentRow['student_num'],
                $enrollmentRow['firstName'],
                $enrollmentRow['middleName'],
                $enrollmentRow['lastName'],
                $enrollmentRow['course']
            );
            $enrolledUpsert->execute();
        }

        $conn->commit();

        unset($_SESSION['transaction_student']);
        header("Location: payment_success.php?pid=" . (int)$payment_id);
        exit;

    } catch (Exception $ex) {
        $conn->rollback();
        $error = $ex->getMessage();
    }
}

// Build display name
$displayName = trim(
    ($student['name'] ?? '') !== '' 
        ? $student['name'] 
        : implode(' ', array_filter([
            $enrollmentRow['firstName'] ?? '',
            $enrollmentRow['middleName'] ?? '',
            $enrollmentRow['lastName'] ?? ''
        ]))
);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <title>Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-6 font-sans">
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-4">Payment for <?= htmlspecialchars($student['student_num']) ?></h1>
    <p class="mb-2">Name: <?= htmlspecialchars($displayName) ?></p>
    <p class="mb-2">Course: <?= htmlspecialchars($student['course'] ?? ($enrollmentRow['course'] ?? '')) ?></p>
    <p class="mb-6 font-semibold text-green-400">
        Total Assessment: ₱<?= number_format($total_due, 2) ?>
    </p>
    <p class="mb-6 font-semibold text-yellow-400">
        Remaining Balance: ₱<?= number_format($current_balance, 2) ?>
    </p>

    <?php if (!empty($error)): ?>
        <div class="bg-red-600 p-2 mb-4 rounded"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="checkout.php">
        <?php $uiMin = min(500.0, $current_balance); ?>
        <label class="block mb-2 font-semibold">Amount (Minimum: <?= '₱' . number_format($uiMin, 2) ?>)</label>
        <input 
            type="number" 
            name="amount" 
            min="<?= htmlspecialchars((string)$uiMin) ?>" 
            max="<?= htmlspecialchars((string)$current_balance) ?>" 
            step="0.01" 
            class="w-full mb-4 p-2 rounded bg-gray-700 focus:outline-none" 
            placeholder="e.g. 3000.00" 
            <?= $current_balance <= 0 ? 'disabled' : 'required' ?>
        >
        <button class="w-full bg-green-600 hover:bg-green-700 py-2 rounded font-bold" <?= $current_balance <= 0 ? 'disabled' : '' ?>>
            <?= $current_balance <= 0 ? 'Paid in Full' : 'Pay Now' ?>
        </button>
    </form>
</div>
</body>
</html>
