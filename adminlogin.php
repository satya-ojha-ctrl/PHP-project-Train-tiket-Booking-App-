<?php
session_start();
require_once 'dbconfig.php';


$db = new Database();

$email = isset($_POST['email']) ? trim($_POST['email']) : "";
$password = isset($_POST['password']) ? trim($_POST['password']) : "";

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Both email and password are required"]);
    $db->close();
    exit;
}

// Call the admin login function
$response = $db->loginAdmin($email, $password);

if ($response['status'] === 'success') {
    $_SESSION['admin'] = $response['admin'];
    $_SESSION['role'] = "admin"; // Set session role as admin

    // Send a JSON response including role information
    echo json_encode([
        "status" => "success",
        "message" => "Admin login successful",
        "role" => "admin"
    ]);
} else {
    echo json_encode($response);
}

$db->close();
?>
