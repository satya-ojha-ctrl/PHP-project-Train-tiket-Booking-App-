<?php
header('Content-Type: application/json'); // Set JSON header
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'dbconfig.php';

try {
    // Check if user_id is provided as a GET parameter
    if (!isset($_GET['user_id']) || empty($_GET['user_id'])) {
        throw new Exception("User ID is required.");
    }

    $userId = intval($_GET['user_id']); // Sanitize input
    $db = new Database();
    $messages = $db->getChatHistory($userId);

    if (!$messages) {
        $messages = []; // Return empty array if no messages
    }

    // Ensure it's properly formatted JSON
    echo json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
