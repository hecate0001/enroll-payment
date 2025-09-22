<?php
$secret_key = "sk_test_ZxQwuLRuxwAnuH5eyWLsSqBh"; // secret key

session_start();
if (isset($_POST['amount'])) {
    $amount = floatval($_POST['amount']); // original amount
    $amount_cents = $amount * 100; // for PayMongo
    $student_num = isset($_SESSION['transaction_student']['student_num']) ? $_SESSION['transaction_student']['student_num'] : '';
} else {
    die("No amount provided.");
}

$url = "https://api.paymongo.com/v1/checkout_sessions";

$data = [
    "data" => [
        "attributes" => [
            "line_items" => [
                [
                    "name" => "Custom Payment",
                    "currency" => "PHP",
                    "amount" => intval($amount_cents),
                    "description" => "Payment entered by user",
                    "quantity" => 1
                ]
            ],
            "payment_method_types" => ["card", "gcash", "paymaya", "grab_pay"],
            "success_url" => "http://localhost/enroll(2)/view/employees/treasury/payment_success.php?amount=" . urlencode($amount) . "&student_num=" . urlencode($student_num),
            "cancel_url" => "http://localhost/enroll(2)/view/employees/treasury/transaction.php"
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Basic " . base64_encode($secret_key . ":")
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['data']['attributes']['checkout_url'])) {
    $link = $result['data']['attributes']['checkout_url'];
    header("Location: " . $link);
    exit;
} else {
    echo "Error creating checkout session:<br>";
    echo "<pre>" . print_r($result, true) . "</pre>";
}
?>