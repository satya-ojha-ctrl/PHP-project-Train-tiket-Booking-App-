<?php
header('Content-Type: application/json');
session_start();
require_once 'dbconfig.php';

$db = new Database();
$username    = isset($_POST['username']) ? trim($_POST['username']) : "";
$email    = isset($_POST['email']) ? trim($_POST['email']) : "";
$password = isset($_POST['password']) ? trim($_POST['password']) : "";
$confirm  = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : "";

if (empty($email) || empty($password) || empty($confirm)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    $db->close();
    exit;
}

if ($password !== $confirm) {
    echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
    $db->close();
    exit;
}

// Register Admin
$response = $db->registerUser($username ,$email, $password);

if ($response['status'] === "success") {
    // Auto-login the admin after registration
    $loginResponse = $db->loginuser($email, $password);
    
    if ($loginResponse['status'] === "success") {
        $_SESSION['user'] = $loginResponse['user'];
        $_SESSION['role'] = "user";
        $response['message'] .= " and you are now logged in as user";
    }
}

echo json_encode($response);
$db->close();
?>
