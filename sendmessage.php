<?php
require_once "dbconfig.php";

header("Content-Type: application/json");
$response = ["status" => "error", "message" => "Invalid request"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = new Database();

    $type = $_POST["type"] ?? null;
    $userId = $_POST["user_id"] ?? null;
    $authorityId = $_POST["asignid"] ?? null;
    $messageId = $_POST["messageid"] ?? null;
    $message = $_POST["message"] ?? null;
    $replay = $_POST["replay"] ?? null;

    if ($type === "message" && !empty($userId) && !empty($message)) {
        // User sending a message
        $response = $db->sendMessage($userId, $message);
    } elseif ($type === "replay" && !empty($authorityId) && !empty($messageId) && !empty($replay)) {
        // Authority replying to a message
        $response = $db->replayTomessage($messageId, $authorityId,$replay);
    } else {
        $response = ["status" => "error", "message" => "Missing or invalid parameters"];
    }

    $db->close();
}

echo json_encode($response);
