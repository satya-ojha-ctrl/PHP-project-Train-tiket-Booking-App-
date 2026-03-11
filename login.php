<?php
session_start();
require_once 'dbconfig.php';

header('Content-Type: application/json');

// Database instance
$db = new Database();

// Collect form data safely
$email = isset($_POST['email']) ? trim($_POST['email']) : "";
$password = isset($_POST['password']) ? trim($_POST['password']) : "";

// Check empty fields
if (empty($email) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Both email and password are required."
    ]);
    $db->close();
    exit;
}

// Attempt login via database class
$response = $db->loginUser($email, $password);

// If login successful, set user session
if ($response['status'] === 'success') {
    $_SESSION['user'] = $response['user']; 
    echo json_encode([
        "status" => "success",
        "message" => "Login successful!",
        "user" => $response['user'] // You can return user data for testing
    ]);
} else {
    // Return error message if login failed
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password."
    ]);
}

$db->close();
?>
