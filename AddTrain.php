<?php
$host = "localhost";
$username = "root";
$password = "root";
$dbname = "forphp";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $train_name = $_POST['train_name'];

    // Insert into trains table
    $stmt = $conn->prepare("INSERT INTO trains (train_name) VALUES (?)");
    $stmt->bind_param("s", $train_name);
    $stmt->execute();
    $train_number = $stmt->insert_id; // Get the auto-incremented train number
    $stmt->close();

    // Insert station details
    $stations = $_POST['stations'];
    $arrival_times = $_POST['arrival_times'];
    $departure_times = $_POST['departure_times'];
    $distances = $_POST['distances'];

    for ($i = 0; $i < count($stations); $i++) {
        $station_name = $stations[$i];
        $arrival_time = !empty($arrival_times[$i]) ? $arrival_times[$i] : NULL;
        $departure_time = !empty($departure_times[$i]) ? $departure_times[$i] : NULL;
        $distance = !empty($distances[$i]) ? $distances[$i] : NULL;

        $stmt = $conn->prepare("INSERT INTO train_stations (train_number, station_name, arrival_time, departure_time, distance) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $train_number, $station_name, $arrival_time, $departure_time, $distance);
        $stmt->execute();
        $stmt->close();
    }

    // Insert fare details
    foreach ($_POST['fares'] as $key => $fare) {
        list($from_station, $to_station) = explode("_", $key);
        $general_fare = $fare['general'] ?? 0;
        $sleeper_fare = $fare['sleeper'] ?? 0;
        $second_ac_fare = $fare['second_ac'] ?? 0;
        $first_ac_fare = $fare['first_ac'] ?? 0;
        $third_ac_fare = $fare['third_ac'] ?? 0;

        $stmt = $conn->prepare("INSERT INTO train_fares (train_number, from_station, to_station, general_fare, sleeper_fare, second_ac_fare, first_ac_fare, third_ac_fare) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issddddd", $train_number, $from_station, $to_station, $general_fare, $sleeper_fare, $second_ac_fare, $first_ac_fare, $third_ac_fare);
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode(["status" => "success", "message" => "Train data saved successfully"]);
}

$conn->close();
?>
