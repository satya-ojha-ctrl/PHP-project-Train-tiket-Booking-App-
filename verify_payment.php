<?php
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);


include 'dbconfig.php';

$key_id = 'rzp_test_54LioHQVROtI0B';
$key_secret = 'Yc1lwNgbNV1e8B0SlzVo4sUy';

// Decode incoming JSON
$data = json_decode(file_get_contents('php://input'), true);
$payment = $data['payment'];
$booking = $data['booking'];
$passengerDetails = $data['passenger'];


if (
    !isset($payment['razorpay_payment_id']) ||
    !isset($payment['razorpay_order_id']) ||
    !isset($payment['razorpay_signature'])
) {
    echo json_encode(['success' => false, 'error' => 'Missing required payment parameters']);
    exit;
}

// Verify Razorpay signature
$generatedSignature = hash_hmac(
    'sha256',
    $payment['razorpay_order_id'] . "|" . $payment['razorpay_payment_id'],
    $key_secret
);

if ($generatedSignature !== $payment['razorpay_signature']) {
    echo json_encode(['success' => false, 'error' => 'Invalid payment signature']);
    exit;
}

// Set user ID from session into booking
$booking['user_id'] = $_SESSION['user']['user_id'] ?? null;
if (!$booking['user_id']) {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit;
}


$booking['booking_date'] = date('Y-m-d H:i:s'); 

// Set status fields
$payment['status'] = 'Success';
$booking['status'] = 'BOOKED';
$payment['created_at'] = date('Y-m-d H:i:s');
$db=new Database();
$response = $db->bookSeat($payment, $booking, $passengerDetails);

if ($response['success']) {
    echo json_encode(['status' => 'success', 'message' => $response['message']]);
} else {
    echo json_encode(['status' => 'error', 'message' => $response['message']]);
}
