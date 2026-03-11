<?php
header('Content-Type: application/json');

// 1. Get the amount from your JavaScript fetch
$input = json_decode(file_get_contents('php://input'), true);
$amount = isset($input['amount']) ? (int)($input['amount'] * 100) : 0;

if ($amount <= 0) {
    echo json_encode(['error' => 'Invalid amount']);
    exit;
}

// 2. Your Razorpay Credentials
$key_id = 'rzp_test_54LioHQVROtI0B';
$key_secret = 'Yc1lwNgbNV1e8B0SlzVo4sUy';

// 3. Prepare the data for Razorpay
$data = json_encode([
    'amount' => $amount,
    'currency' => 'INR',
    'receipt' => 'train_' . time()
]);

// 4. Create the Stream Context (This replaces cURL)
$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n" .
                     "Authorization: Basic " . base64_encode("$key_id:$key_secret"),
        'content' => $data,
        'ignore_errors' => true // This allows us to see the error message if Razorpay rejects us
    ],
    'ssl' => [
        'verify_peer' => false,     // Equivalent to CURLOPT_SSL_VERIFYPEER => false
        'verify_peer_name' => false
    ]
];

$context = stream_context_create($options);

// 5. Execute the request
$response = file_get_contents('https://api.razorpay.com/v1/orders', false, $context);

if ($response === false) {
    echo json_encode(['error' => 'Failed to connect to server. Check your internet or firewall.']);
} else {
    echo $response; // This sends the Order ID back to your JavaScript
}