<?php
session_start();
require_once 'dbconfig.php';

$db = new Database();
$userId = $_SESSION['user']['user_id']; // Assumes session contains 'user_id'
$journeys = $db->getUserBookings($userId);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Booked Journey</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            padding: 30px;
            color: white;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .journey-card {
            margin-bottom: 25px;
            border-radius: 10px;
        }

        .no-journey {
            text-align: center;
            font-size: 24px;
            padding: 40px 20px;
            color: #555;
        }

        .btn-book {
            display: block;
            margin: 0 auto;
            padding: 12px 30px;
            background: #1e3c72;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }

        .btn-book:hover {
            background: #163060;
        }

        .passenger-details {
            background-color: #f8f9fa;
            padding: 12px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .passenger-details li {
            margin-left: 20px;
        }

        .seat-list {
            list-style-type: none;
            padding-left: 0;
        }

        .seat-list li {
            margin-bottom: 8px;
        }

        h2.title {
            color: #333;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>

    <script>
        const journeys = <?php echo json_encode($journeys, JSON_PRETTY_PRINT); ?>;
        console.log("User Journey Details:", journeys);
    </script>

    <div class="container">
        <h2 class="title">Your Journey Details</h2>

        <?php if (empty($journeys)) : ?>
            <div class="no-journey">No Journey Found</div>
            <a href="index.php" class="btn btn-book">Book Now</a>
        <?php else : ?>
            <?php foreach ($journeys as $journey) : ?>
                <div class="card journey-card shadow">
                    <div class="card-body">
                        <h5 class="card-title"><strong>Train:</strong> <?php echo htmlspecialchars($journey['train_name']); ?></h5>
                        <p><strong>From:</strong> <?php echo htmlspecialchars($journey['station_from']); ?></p>
                        <p><strong>To:</strong> <?php echo htmlspecialchars($journey['station_to']); ?></p>
                        <p><strong>Date:</strong> <?php echo htmlspecialchars($journey['journey_date']); ?></p>
                        <p><strong>Status:</strong> <?php echo htmlspecialchars($journey['status']); ?></p>

                        <?php if (isset($journey['seats']) && !empty($journey['seats'])) : ?>
                            <h6 class="mt-3"><strong>Seats Booked:</strong></h6>
                            <ul class="seat-list">
                                <?php foreach ($journey['seats'] as $seat) : ?>
                                    <li>
                                        <strong>Seat Number: <?php echo htmlspecialchars($seat['seat_number']); ?></strong><br>
                                        <strong>Compatment Type : <?php echo htmlspecialchars($seat['compartment_type']); ?></strong>
                                        <ul class="passenger-details">
                                            <li><strong>Name:</strong> <?php echo htmlspecialchars($seat['passenger_name']); ?></li>
                                            <li><strong>Gender:</strong> <?php echo htmlspecialchars($seat['passenger_gender']); ?></li>
                                            <li><strong>Age:</strong> <?php echo htmlspecialchars($seat['passenger_age']); ?></li>
                                            <li><strong>ID Type:</strong> <?php echo htmlspecialchars($seat['passenger_id_type']); ?></li>
                                            <li><strong>ID Number:</strong> <?php echo htmlspecialchars($seat['passenger_id_number']); ?></li>
                                        </ul>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="text-muted">No seat details available for this journey.</p>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>

</html>