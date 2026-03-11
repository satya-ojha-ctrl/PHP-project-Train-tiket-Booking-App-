<?php
session_start();
require_once 'dbconfig.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = new Database();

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

$response = $db->registerAdmin($email, $password);

if ($response['status'] === "success") {
    $loginResponse = $db->loginAdmin($email, $password);

    if ($loginResponse['status'] === "success") {
        $_SESSION['admin'] = $loginResponse['admin'];
        $_SESSION['role'] = "admin";
        $response['message'] .= " and you are now logged in as Admin";
    }
}

echo json_encode($response);
$db->close();
?>
