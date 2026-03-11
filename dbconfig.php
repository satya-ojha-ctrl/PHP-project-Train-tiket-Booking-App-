<?php

class Database
{
    private $conn;
    private $host = 'localhost';
    private $user = 'root';
    private $pass = 'root';
    private $dbname = 'forphp';

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    // ---------- User Methods ----------

    public function registerUser($username, $email, $password)
    {
        $stmt = $this->conn->prepare("SELECT user_id FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            return ["status" => "error", "message" => "Email already exists"];
        }
        $stmt->close();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO user (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Registration successful"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Registration failed"];
        }
    }

    public function loginUser($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT user_id, username, password FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            $stmt->close();
            return ["status" => "error", "message" => "Invalid email"];
        }
        $user = $result->fetch_assoc();
        $stmt->close();

        if (password_verify($password, $user['password'])) {
            return ["status" => "success", "message" => "Login successful", "user" => $user];
        } else {
            return ["status" => "error", "message" => "Wrong password"];
        }
    }

    public function updateUser($id, $username, $email)
    {
        $stmt = $this->conn->prepare("UPDATE user SET username = ?, email = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $username, $email, $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "User updated successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to update user"];
        }
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM user WHERE user_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "User deleted successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to delete user"];
        }
    }

    // ---------- Ticket Booking Methods ----------

    public function bookTicket($userId, $trainId, $seatNumber, $journeyDate)
    {
        $stmt = $this->conn->prepare("INSERT INTO bookings (user_id, train_id, seat_number, journey_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $userId, $trainId, $seatNumber, $journeyDate);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Ticket booked successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to book ticket"];
        }
    }

    public function updateBooking($bookingId, $seatNumber, $journeyDate)
    {
        $stmt = $this->conn->prepare("UPDATE bookings SET seat_number = ?, journey_date = ? WHERE id = ?");
        $stmt->bind_param("ssi", $seatNumber, $journeyDate, $bookingId);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Booking updated successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to update booking"];
        }
    }

    public function cancelBooking($bookingId)
    {
        $stmt = $this->conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->bind_param("i", $bookingId);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Booking cancelled successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to cancel booking"];
        }
    }

    public function getUserBookings($userId)
{
    $stmt = $this->conn->prepare("
        SELECT 
            b.booking_id, 
            b.train_number, 
            b.journey_date, 
            b.status, 
            t.train_name, 
            b.station_from, 
            b.station_to, 
            s.seat_number, 
            c.compartment_type AS compartment_type,
            p.name AS passenger_name, 
            p.gender AS passenger_gender,
            p.age AS passenger_age,
            p.id_type AS passenger_id_type,
            p.id_number AS passenger_id_number
        FROM bookings b
        JOIN trains t ON b.train_number = t.train_number
        JOIN passengers p ON b.booking_id = p.booking_id
        JOIN seat s ON p.seat_id = s.seat_id
        JOIN compartment c ON s.compartment_id = c.compartment_id
        WHERE b.user_id = ?
        ORDER BY b.booking_id, s.seat_number
    ");
    
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $bookings = [];
    while ($row = $result->fetch_assoc()) {
        $bookingId = $row['booking_id'];
        if (!isset($bookings[$bookingId])) {
            $bookings[$bookingId] = [
                'booking_id' => $row['booking_id'],
                'train_number' => $row['train_number'],
                'journey_date' => $row['journey_date'],
                'status' => $row['status'],
                'train_name' => $row['train_name'],
                'station_from' => $row['station_from'],
                'station_to' => $row['station_to'],
                'seats' => []
            ];
        }

        $bookings[$bookingId]['seats'][] = [
            'seat_number' => $row['seat_number'],
            'compartment_type' => $row['compartment_type'],
            'passenger_name' => $row['passenger_name'],
            'passenger_gender' => $row['passenger_gender'],
            'passenger_age' => $row['passenger_age'],
            'passenger_id_type' => $row['passenger_id_type'],
            'passenger_id_number' => $row['passenger_id_number']
        ];
    }
    
    $stmt->close();
    return array_values($bookings);
}


    

    // ---------- Train  Methods ----------//


    public function addTrain($train_name, $stations, $arrival_times, $departure_times, $distances, $fares)
    {
        $this->conn->begin_transaction();

        try {
            // 1. Insert Train
            $stmt = $this->conn->prepare("INSERT INTO trains (train_name) VALUES (?)");
            $stmt->bind_param("s", $train_name);
            $stmt->execute();
            $train_number = $stmt->insert_id;
            $stmt->close();

            // 2. Insert Compartments
            $compartments = ['GENERAL', 'SLEEPER', '3AC', '2AC', '1AC'];
            $compartment_ids = [];

            foreach ($compartments as $type) {
                $stmt = $this->conn->prepare("INSERT INTO compartment (train_number, compartment_type) VALUES (?, ?)");
                $stmt->bind_param("is", $train_number, $type);
                $stmt->execute();
                $compartment_ids[] = $stmt->insert_id;
                $stmt->close();
            }

            // 3. Insert Seats
            foreach ($compartment_ids as $comp_id) {
                $stmt = $this->conn->prepare("INSERT INTO seat (compartment_id, seat_number) VALUES (?, ?)");
                for ($i = 1; $i <= 40; $i++) {
                    $stmt->bind_param("ii", $comp_id, $i);
                    $stmt->execute();
                }
                $stmt->close();
            }

            $n = count($stations);

            // 4. Calculate Reverse Timings
            $reverse_stations = array_reverse($stations);
            $reverse_arrival = [];
            $reverse_departure = [];

            // Reverse route starts with forward last station's departure
            $reverse_departure[0] = $departure_times[$n - 1];

            for ($i = 1; $i < $n; $i++) {
                $fwd_dep = $departure_times[$n - $i - 1];
                $fwd_arr = $arrival_times[$n - $i];
                $travelMins = $this->calculateTravelMinutes($fwd_dep, $fwd_arr);

                $reverse_arrival[$i] = $this->addMinutes($reverse_departure[$i - 1], $travelMins);

                // If it's the last station in reverse, match departure to forward first station's departure
                if ($i === $n - 1) {
                    $reverse_departure[$i] = $departure_times[0];
                } else {
                    $reverse_departure[$i] = $this->addMinutes($reverse_arrival[$i], 30);
                }
            }

            // ✅ Update forward arrival[0] with reverse_arrival[last_index]
            $arrival_times[0] = $reverse_arrival[$n - 1];

            $direction = "FORWARD";
            for ($i = 0; $i < $n; $i++) {
                $distance = ($i == 0) ? 0 : ($distances[$i - 1] ?? 0);
                $stmt = $this->conn->prepare("INSERT INTO train_routs (train_number, station_name, arrival_time, departure_time, distance_from_previous, direction) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isssis", $train_number, $stations[$i], $arrival_times[$i], $departure_times[$i], $distance, $direction);
                $stmt->execute();
                $stmt->close();
            }


            $direction = "REVERSE";
            for ($i = 0; $i < $n; $i++) {
                $station_name = $reverse_stations[$i];
                $arrival = $reverse_arrival[$i] ?? '00:00:00';
                $departure = $reverse_departure[$i] ?? '00:00:00';
                $distance = ($i == 0) ? 0 : ($distances[$n - $i - 1] ?? 0);

                $stmt = $this->conn->prepare("INSERT INTO train_routs (train_number, station_name, arrival_time, departure_time, distance_from_previous, direction) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isssis", $train_number, $station_name, $arrival, $departure, $distance, $direction);
                $stmt->execute();
                $stmt->close();
            }

            // 7. Insert Fares (Both Directions)
            // 7. Insert Fares (Both Directions) using route_ids instead of station names
            foreach ($fares as $route => $compartment_fares) {
                list($from_station, $to_station) = explode("_", $route);

                // Get route_id for FORWARD direction
                $stmt = $this->conn->prepare("SELECT route_id FROM train_routs WHERE train_number = ? AND station_name = ? AND direction = 'FORWARD' ORDER BY route_id ASC LIMIT 1");
                $stmt->bind_param("is", $train_number, $from_station);
                $stmt->execute();
                $stmt->bind_result($route_id_from_forward);
                $stmt->fetch();
                $stmt->close();

                $stmt = $this->conn->prepare("SELECT route_id FROM train_routs WHERE train_number = ? AND station_name = ? AND direction = 'FORWARD' ORDER BY route_id ASC LIMIT 1");
                $stmt->bind_param("is", $train_number, $to_station);
                $stmt->execute();
                $stmt->bind_result($route_id_to_forward);
                $stmt->fetch();
                $stmt->close();

                // Get route_id for REVERSE direction
                $stmt = $this->conn->prepare("SELECT route_id FROM train_routs WHERE train_number = ? AND station_name = ? AND direction = 'REVERSE' ORDER BY route_id ASC LIMIT 1");
                $stmt->bind_param("is", $train_number, $to_station); // Notice reverse: to_station → from
                $stmt->execute();
                $stmt->bind_result($route_id_from_reverse);
                $stmt->fetch();
                $stmt->close();

                $stmt = $this->conn->prepare("SELECT route_id FROM train_routs WHERE train_number = ? AND station_name = ? AND direction = 'REVERSE' ORDER BY route_id ASC LIMIT 1");
                $stmt->bind_param("is", $train_number, $from_station);
                $stmt->execute();
                $stmt->bind_result($route_id_to_reverse);
                $stmt->fetch();
                $stmt->close();

                // Insert fare for both directions
                foreach ($compartment_fares as $compartment_type => $price) {
                    // Forward fare
                    $stmt = $this->conn->prepare("INSERT INTO train_fares (train_number, route_id_from, route_id_to, compartment_type, price) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("iiisd", $train_number, $route_id_from_forward, $route_id_to_forward, $compartment_type, $price);
                    $stmt->execute();
                    $stmt->close();

                    // Reverse fare
                    $stmt = $this->conn->prepare("INSERT INTO train_fares (train_number, route_id_from, route_id_to, compartment_type, price) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("iiisd", $train_number, $route_id_from_reverse, $route_id_to_reverse, $compartment_type, $price);
                    $stmt->execute();
                    $stmt->close();
                }
            }


            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            error_log("Error: " . $e->getMessage());
            echo "<script>console.error('PHP Error: " . addslashes($e->getMessage()) . "');</script>";
            $this->conn->rollback();
            return false;
        }
    }



    function calculateTravelMinutes($start, $end)
    {
        $startTime = DateTime::createFromFormat('H:i', $start);
        $endTime = DateTime::createFromFormat('H:i', $end);
        return ($endTime->getTimestamp() - $startTime->getTimestamp()) / 60;
    }

    function addMinutes($time, $mins)
    {
        $t = DateTime::createFromFormat('H:i', $time);
        $t->modify("+{$mins} minutes");
        return $t->format('H:i');
    }



    // ---------- Train  Methods ----------//


    public function searchTrainsByRoute($fromStation, $toStation, $journey_date)
    {
        $from = $this->conn->real_escape_string($fromStation);
        $to = $this->conn->real_escape_string($toStation);

        $stmt = $this->conn->prepare("
SELECT 
    t.train_number,
    t.train_name,
    c.compartment_id,
    c.compartment_type,
    (c.total_seats - COUNT(CASE WHEN b.status = 'confirmed' THEN 1 END)) AS available_seats,
    SUM(valid_fares.price) AS total_fare,
    valid_fares.from_station,
    valid_fares.from_departure_time,
    valid_fares.to_station,
    valid_fares.to_arrival_time
FROM trains t
JOIN compartment c ON t.train_number = c.train_number
LEFT JOIN bookings b 
    ON c.compartment_id = b.compartment_id 
    AND b.train_number = c.train_number 
    AND b.journey_date = ?  -- journey_date placeholder

-- Subquery to calculate valid fare segments and include station details
JOIN (
    SELECT 
        f.train_number,
        f.compartment_type,
        f.price,
        start.station_name AS from_station,
        start.departure_time AS from_departure_time,
        end.station_name AS to_station,
        end.arrival_time AS to_arrival_time
    FROM train_fares f
    JOIN train_routs r_from ON f.route_id_from = r_from.route_id
    JOIN train_routs r_to   ON f.route_id_to = r_to.route_id
    JOIN train_routs start  ON f.train_number = start.train_number AND start.station_name = ? -- from_station
    JOIN train_routs end    ON f.train_number = end.train_number   AND end.station_name = ?   -- to_station
    WHERE 
        start.direction = end.direction  -- match direction
        AND r_from.direction = start.direction
        AND r_to.direction = start.direction
        AND (
            (f.route_id_from >= start.route_id AND f.route_id_to <= end.route_id AND f.route_id_from < f.route_id_to) -- forward
            OR
            (f.route_id_from <= start.route_id AND f.route_id_to >= end.route_id AND f.route_id_from > f.route_id_to) -- reverse
        )
) AS valid_fares
    ON valid_fares.train_number = c.train_number 
    AND valid_fares.compartment_type = c.compartment_type

GROUP BY 
    t.train_number, 
    t.train_name,
    c.compartment_id,
    c.compartment_type,
    c.total_seats,
    valid_fares.from_station,
    valid_fares.from_departure_time,
    valid_fares.to_station,
    valid_fares.to_arrival_time;

         ");

        $stmt->bind_param("sss", $journey_date, $from, $to);
        $stmt->execute();
        $result = $stmt->get_result();

        $trains = [];
        while ($row = $result->fetch_assoc()) {
            $train_number = $row['train_number'];

            if (!isset($trains[$train_number])) {
                $trains[$train_number] = [
                    "train_number" => $row["train_number"],
                    "train_name" => $row["train_name"],
                    "from_station" => $row["from_station"],
                    "from_departure_time" => $row["from_departure_time"],
                    "to_station" => $row["to_station"],
                    "to_arrival_time" => $row["to_arrival_time"],
                    "compartments" => []
                ];
            }

            $trains[$train_number]["compartments"][] = [
                "compartment_id" => $row["compartment_id"],
                "compartment_type" => $row["compartment_type"],
                "available_seats" => $row["available_seats"],
                "fare" => $row["total_fare"]
            ];
        }

        $stmt->close();
        return array_values($trains);
    }

    public function getSeatsByCompartmentId($compartmentId, $journeyDate, $stationFrom, $stationTo)
    {
        // Step 1: Get route_id for station_from
        $stmt1 = $this->conn->prepare("SELECT route_id FROM train_routs WHERE station_name = ? LIMIT 1");
        $stmt1->bind_param("s", $stationFrom);
        $stmt1->execute();
        $stmt1->bind_result($fromRouteId);
        $stmt1->fetch();
        $stmt1->close();
    
        // Step 2: Get route_id for station_to
        $stmt2 = $this->conn->prepare("SELECT route_id FROM train_routs WHERE station_name = ? LIMIT 1");
        $stmt2->bind_param("s", $stationTo);
        $stmt2->execute();
        $stmt2->bind_result($toRouteId);
        $stmt2->fetch();
        $stmt2->close();
    
        // Step 3: Use exact SQL logic you provided (using station_from / station_to checks)
        $query = "
            SELECT 
                s.seat_id,
                s.seat_number,
                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM passengers p
                        INNER JOIN bookings b ON p.booking_id = b.booking_id
                        WHERE p.seat_id = s.seat_id
                          AND b.journey_date = ?
                          AND b.status = 'BOOKED'
                          AND (
                              (b.station_from = ? AND b.station_to = ?) OR
                              (b.station_from = ? AND b.station_to != ?) OR
                              (b.station_from != ? AND b.station_to = ?)
                          )
                    ) THEN 'booked'
                    ELSE 'available'
                END AS status
            FROM seat s
            WHERE s.compartment_id = ?
            ORDER BY s.seat_number
        ";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param(
            "sssssssi",
            $journeyDate,  // 1
            $stationFrom,  // 2
            $stationTo,    // 3
            $stationFrom,  // 4
            $stationFrom,  // 5
            $stationTo,    // 6
            $stationTo,    // 7
            $compartmentId // 8
        );
    
        $stmt->execute();
        $result = $stmt->get_result();
    
        $seats = [];
        while ($row = $result->fetch_assoc()) {
            $seats[] = $row;
        }
    
        $stmt->close();
        return $seats;
    }
    

    public function bookSeat($payment, $booking, $passenger)
    {
        $conn = $this->conn;

        // Start transaction
        $conn->begin_transaction();

        try {
            // 1. Insert Payment
            $stmt1 = $conn->prepare("INSERT INTO payment_details (razorpay_payment_id, razorpay_order_id, razorpay_signature, amount_paid, currency, payment_status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt1->bind_param(
                "sssisss",
                $payment['razorpay_payment_id'],
                $payment['razorpay_order_id'],
                $payment['razorpay_signature'],
                $payment['amount'],
                $payment['currency'],
                $payment['status'],
                $payment['created_at']
            );
            $stmt1->execute();
            $payment_id = $stmt1->insert_id;

            // 2. Insert Booking
            $stmt2 = $conn->prepare("INSERT INTO bookings (user_id, compartment_id, train_number, station_from, station_to, journey_date, booking_date, status, payment_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param(
                "iiisssssi",
                $booking['user_id'],
                $booking['compartment_id'],
                $booking['train_number'],
                $booking['from_station'],
                $booking['to_station'],
                $booking['journey_date'],
                $booking['booking_date'],
                $booking['status'],
                $payment_id
            );
            $stmt2->execute();
            $booking_id = $stmt2->insert_id;

            // 3. Update payment with booking ID
            $stmt4 = $conn->prepare("UPDATE payment_details SET booking_id = ? WHERE id = ?");
            $stmt4->bind_param("ii", $booking_id, $payment_id);
            $stmt4->execute();

            // 4. Insert Passengers
            $stmt3 = $conn->prepare("INSERT INTO passengers (booking_id, seat_id, name, age, gender, id_type, id_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
            foreach ($passenger as $p) {
                $stmt3->bind_param(
                    "iisissi",
                    $booking_id,
                    $p['seatId'],
                    $p['name'],
                    $p['age'],
                    $p['gender'],
                    $p['identitytype'],
                    $p['identitynumber']
                );
                $stmt3->execute();
            }

            // Commit
            $conn->commit();
            return ['success' => true, 'message' => 'Booking successful'];
        } catch (Exception $e) {
            $conn->rollback();
            return ['success' => false, 'message' => 'Booking failed: ' . $e->getMessage()];
        }
    }






    // ---------- Admin Methods ----------

    public function registerAdmin($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT id FROM authority WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            return ["status" => "error", "message" => "Email already exists"];
        }
        $stmt->close();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO authority (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $hashedPassword);
        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Admin registered successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Registration failed"];
        }
    }

    public function loginAdmin($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT id, email, password FROM authority WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            return ["status" => "error", "message" => "Invalid email"];
        }
        $admin = $result->fetch_assoc();
        $stmt->close();

        return password_verify($password, $admin['password']) ?
            ["status" => "success", "message" => "Login successful", "admin" => $admin] :
            ["status" => "error", "message" => "Wrong password"];
    }


    // ---------- Chat Methods ----------

    // Send a message
    public function sendMessage($userId, $message)
    {
        $stmt = $this->conn->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $message);

        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Message sent successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to send message"];
        }
    }

    // Fetch all unassigned messages (for authorities to view)
    public function getUnassignedMessages()
    {
        $stmt = $this->conn->prepare("SELECT m.id, m.user_id, u.username, m.message, m.created_at 
                                  FROM messages m
                                  JOIN user u ON m.user_id = u.user_id
                                  WHERE m.assigned_to IS NULL 
                                  ORDER BY m.created_at DESC");
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
        $stmt->close();
        return $messages;
    }

    // Assign a message to an authority
    public function replayTomessage($messageId, $authorityId, $reply)
    {
        $stmt = $this->conn->prepare("SELECT user_id, reply FROM messages WHERE id = ?");
        $stmt->bind_param("i", $messageId);
        $stmt->execute();
        $stmt->bind_result($userId, $existingReply);
        $stmt->fetch();
        $stmt->close();

        if ($userId === null) {
            return ["status" => "error", "message" => "Message not found"];
        }

        if ($existingReply === null) {
            // No reply exists, update the existing row
            $stmt = $this->conn->prepare("UPDATE messages SET assigned_to = ?, reply = ? WHERE id = ?");
            $stmt->bind_param("isi", $authorityId, $reply, $messageId);
        } else {
            // Reply already exists, insert a new row
            $stmt = $this->conn->prepare("INSERT INTO messages (user_id, assigned_to, reply) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $userId, $authorityId, $reply);
        }

        if ($stmt->execute()) {
            $stmt->close();
            return ["status" => "success", "message" => "Reply stored successfully"];
        } else {
            $stmt->close();
            return ["status" => "error", "message" => "Failed to store reply"];
        }
    }

    // Fetch all messages for a specific authority (both assigned and user replies)
    public function getMessagesForAuthority($authorityId)
    {
        $stmt = $this->conn->prepare("SELECT m.id, m.user_id, u.username, m.message, m.created_at 
                                  FROM messages m
                                  JOIN user u ON m.user_id = u.user_id
                                  WHERE m.assigned_to = ? 
                                  ORDER BY m.created_at ASC");
        $stmt->bind_param("i", $authorityId);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
        $stmt->close();
        return $messages;
    }

    // Fetch all messages between a user and their assigned authority
    public function getChatHistory($userId)
    {
        $stmt = $this->conn->prepare("
            SELECT m.id, m.user_id, m.message, m.reply, m.created_at, a.email AS authority_email
            FROM messages m
            LEFT JOIN authority a ON m.assigned_to = a.id
            WHERE m.user_id = ?
            ORDER BY m.created_at ASC
        ");

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        $stmt->close();
        return $messages;
    }



    public function getConnection()
    {
        return $this->conn;
    }

    public function close()

    {
        $this->conn->close();
    }
}
