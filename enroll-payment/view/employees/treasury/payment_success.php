<?php
session_start();

$payment = null;
$referenceNumber = null;

// Only allow payment processing if token is valid and present in session
if (isset($_GET['token']) && isset($_SESSION['paymongo'][$_GET['token']])) {
    $token = $_GET['token'];
    $paymentData = $_SESSION['paymongo'][$token];
    unset($_SESSION['paymongo'][$token]); // One-time use

    include "../../../db/config.php";
    $amount = floatval($paymentData['amount']);
    $student_num = $paymentData['student_num'];

    // Get latest enrollment for student
    $enrollmentStmt = $conn->prepare("SELECT * FROM enrollment WHERE student_num = ? ORDER BY id DESC LIMIT 1");
    $enrollmentStmt->bind_param("s", $student_num);
    $enrollmentStmt->execute();
    $enrollmentRow = $enrollmentStmt->get_result()->fetch_assoc();
    $enrollment_id = (int)($enrollmentRow['id'] ?? 0);

    // Ensure balance record exists
    $balCheckStmt = $conn->prepare("SELECT id, total_due, total_paid, balance FROM balance WHERE enrollment_id = ?");
    $balCheckStmt->bind_param("i", $enrollment_id);
    $balCheckStmt->execute();
    $balanceRow = $balCheckStmt->get_result()->fetch_assoc();
    if (!$balanceRow) {
        $insertBalStmt = $conn->prepare("INSERT INTO balance (enrollment_id, total_due, total_paid, balance) VALUES (?, 0, 0, 0)");
        $insertBalStmt->bind_param("i", $enrollment_id);
        $insertBalStmt->execute();
        $current_balance = 0.0;
        $total_paid = 0.0;
    } else {
        $current_balance = (float)$balanceRow['balance'];
        $total_paid = (float)$balanceRow['total_paid'];
    }

    // Insert payment
    $payStmt = $conn->prepare("INSERT INTO payments (student_id, amount, paid_at) VALUES (?, ?, NOW())");
    $payStmt->bind_param("id", $enrollment_id, $amount);
    $payStmt->execute();
    $payment_id = $conn->insert_id;

    // Update balance
    $new_total_paid = $total_paid + $amount;
    $new_balance = $current_balance - $amount;
    $updateBalStmt = $conn->prepare("UPDATE balance SET total_paid = ?, balance = ?, updated_at = NOW() WHERE enrollment_id = ?");
    $updateBalStmt->bind_param("ddi", $new_total_paid, $new_balance, $enrollment_id);
    $updateBalStmt->execute();

    // Get payment info for receipt
    $stmt = $conn->prepare("
        SELECT p.id, p.amount, p.paid_at,
               e.student_num, e.firstName, e.middleName, e.lastName,
               b.balance
        FROM payments p
        LEFT JOIN enrollment e ON p.student_id = e.id
        LEFT JOIN balance b ON e.id = b.enrollment_id
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $payment = $stmt->get_result()->fetch_assoc();

    // Generate reference number
    $referenceNumber = 'PAY-' . str_pad($payment['id'], 6, '0', STR_PAD_LEFT) . '-' . date('Ymd', strtotime($payment['paid_at']));
} else if (isset($pid)) {
    // Fallback for direct DB lookup (optional)
    include "../../../db/config.php";
    $stmt = $conn->prepare("SELECT p.id, p.amount, p.paid_at, e.student_num, e.firstName, e.middleName, e.lastName, b.balance FROM payments p LEFT JOIN enrollment e ON p.student_id = e.id LEFT JOIN balance b ON e.id = b.enrollment_id WHERE p.id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $payment = $stmt->get_result()->fetch_assoc();
    $referenceNumber = $payment
        ? 'PAY-' . str_pad($payment['id'], 6, '0', STR_PAD_LEFT) . '-' . date('Ymd', strtotime($payment['paid_at']))
        : null;
} else {
    $referenceNumber = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Payment Success</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Print styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #receipt, #receipt * {
                visibility: visible;
            }
            #receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            /* Hide buttons when printing */
            #print-btn, #back-btn {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center p-6">

<?php if ($payment): ?>
    <div id="receipt" class="bg-gray-800 rounded-2xl shadow-2xl p-8 w-full max-w-lg border border-gray-700">
        <h1 class="text-3xl font-bold text-yellow-400 text-center mb-6"> Payment Successful</h1>

        <div class="text-sm text-gray-400 mb-4 text-center">Reference No:</div>
        <div class="text-center text-lg font-mono bg-gray-700 text-white py-2 px-4 rounded mb-6 tracking-wider">
            <?= htmlspecialchars($referenceNumber) ?>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-400">Student Number:</span>
                <span class="font-medium"><?= htmlspecialchars($payment['student_num']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Name:</span>
                <span class="font-medium">
                    <?= htmlspecialchars(trim(($payment['lastName'] ?? '') . ', ' . ($payment['firstName'] ?? '') . ' ' . ($payment['middleName'] ?? ''))) ?>
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Amount Paid:</span>
                <span class="font-semibold text-green-400">₱<?= number_format($payment['amount'], 2) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Date Paid:</span>
                <span><?= date('F j, Y - g:i A', strtotime($payment['paid_at'])) ?></span>
            </div>
            <div class="flex justify-between mt-4">
                <span class="text-gray-400 font-semibold">Remaining Balance:</span>
                <span class="font-semibold text-yellow-400">₱<?= number_format($payment['balance'], 2) ?></span>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center space-x-4">
        <button id="print-btn" onclick="window.print()" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg shadow-md transition">
             Print Receipt
        </button>
        <a href="transaction.php" id="back-btn" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold px-6 py-2 rounded-lg shadow-md transition">
             Back to Transactions
        </a>
    </div>

<?php else: ?>
    <div class="text-center text-gray-400 text-lg">
        Payment details not found or invalid token.
    </div>
<?php endif; ?>

</body>
</html>
