<?php
require('razorpay-php/Razorpay.php');
require('razorpay-php/Api.php');  // Manually include Api class
require('razorpay-php/HttpClient.php');  // Manually include HttpClient
require('dbconfig.php'); // Your database connection

use Razorpay\Api\Api;

// Razorpay API credentials
$apiKey = "your_razorpay_key";
$apiSecret = "your_razorpay_secret";
$api = new Api($apiKey, $apiSecret);

// Get train booking details from the form
$userId = $_POST['user_id'];
$trainId = $_POST['train_id'];
$scheduleId = $_POST['schedule_id'];
$amount = 50000;  // ₹500 (in paise)

// Create an order in Razorpay
$orderData = [
    'receipt' => 'ORDER_' . uniqid(),
    'amount' => $amount,
    'currency' => 'INR',
    'payment_capture' => 1
];

try {
    $order = $api->order->create($orderData);
    $orderId = $order['id'];

    // Save order in payments table
    $conn = new mysqli("localhost", "root", "", "train_db");
    $stmt = $conn->prepare("INSERT INTO payments (order_id, amount, currency, status) VALUES (?, ?, ?, 'created')");
    $stmt->bind_param("sds", $orderId, $amount / 100, $orderData['currency']);
    $stmt->execute();
    $stmt->close();

    // Return order details to frontend
    echo json_encode(["order_id" => $orderId, "amount" => $amount, "currency" => "INR"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
