<?php
include 'dbconfig.php'; // Include your database connection file

header('Content-Type: application/json'); // Set JSON response header

try {
    // Create a database connection
    $db = new Database();
    $conn = $db->getConnection(); // Get the connection from Database class

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Database Connection Failed: " . $conn->connect_error);
    }

    // Query to get users whose messages are not assigned to any authority
    // Also fetch the last message and total message count
    $sql = "SELECT u.user_id AS id, u.username, u.email, 
                   COUNT(m.id) AS total_messages,
                   (SELECT message FROM messages m2 WHERE m2.user_id = u.user_id ORDER BY m2.created_at DESC LIMIT 1) AS last_message
            FROM user u
            JOIN messages m ON u.user_id = m.user_id
            WHERE m.assigned_to IS NULL
            GROUP BY u.user_id, u.username, u.email";

    $result = $conn->query($sql);
    $users = [];

    // Fetch data into an array
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }

    // Return JSON response
    echo json_encode($users);

    // Close connection
    $db->close();
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
