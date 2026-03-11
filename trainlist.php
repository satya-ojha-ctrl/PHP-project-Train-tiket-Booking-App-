<?php
session_start();
include 'dbconfig.php';

$db = new Database();

$from_station = isset($_GET['from_station']) ? htmlspecialchars($_GET['from_station']) : '';
$to_station = isset($_GET['to_station']) ? htmlspecialchars($_GET['to_station']) : '';
$departure_date = isset($_GET['departure_date']) ? htmlspecialchars($_GET['departure_date']) : '';

$trains = $db->searchTrainsByRoute($from_station, $to_station, $departure_date);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Available Trains</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="model.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .train-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .train-header h4 {
            margin-bottom: 10px;
            color: #0056b3;
        }

        .station-times {
            font-size: 15px;
            margin-bottom: 15px;
            color: #444;
        }

        .compartment-box {
            background-color: #e9f7ef;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            margin-bottom: 15px;
            transition: 0.3s ease;
        }

        .compartment-box:hover {
            background-color: #d1f2eb;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .compartment-type {
            font-weight: bold;
            color: #007bff;
        }

        .compartment-fare {
            color: #28a745;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">
            Available Trains from <?php echo $from_station; ?> to <?php echo $to_station; ?> on <?php echo $departure_date; ?>
        </h2>

        <?php if (!empty($trains)): ?>
            <?php foreach ($trains as $train): ?>
                <div class="train-card">
                    <div class="train-header">
                        <h4><?php echo htmlspecialchars($train['train_number']) . ' - ' . htmlspecialchars($train['train_name']); ?></h4>
                    </div>
                    <div class="station-times">
                        <strong>From:</strong> <?php echo htmlspecialchars($train['from_station']); ?> (Dep: <?php echo htmlspecialchars($train['from_departure_time']); ?>) <br>
                        <strong>To:</strong> <?php echo htmlspecialchars($train['to_station']); ?> (Arr: <?php echo htmlspecialchars($train['to_arrival_time']); ?>)
                    </div>

                    <div class="row">
                        <?php foreach ($train['compartments'] as $compartment): ?>
                            <div class="col-md-3 col-sm-6">
                                <?php if (isset($_SESSION['user']['user_id'])): ?>
                                    <!-- If logged in, allow booking -->
                                    <a href="seats.php?compartment_id=<?php echo $compartment['compartment_id']; ?>&train_number=<?php echo $train['train_number']; ?>&from_station=<?php echo $from_station; ?>&to_station=<?php echo $to_station; ?>&journey_date=<?php echo $departure_date; ?>&arrival_time=<?php echo $train['to_arrival_time']; ?>&departure_time=<?php echo $train['from_departure_time']; ?>&ticketfare=<?php echo $compartment['fare']; ?>"
                                        style="text-decoration: none; color: inherit;">
                                        <div class="compartment-box">
                                            <div class="compartment-type"><?php echo htmlspecialchars($compartment['compartment_type']); ?></div>
                                            <div>Seats Available: <?php echo htmlspecialchars($compartment['available_seats']); ?></div>
                                            <div class="compartment-fare">Fare: ₹<?php echo htmlspecialchars($compartment['fare']); ?></div>
                                        </div>
                                    </a>
                                <?php else: ?>
                                    <!-- If not logged in, show box and trigger modal -->
                                    <div class="compartment-box " style="cursor: pointer;" onclick="showModal('plese loogin to book tiket')">
                                        <div class="compartment-type"><?php echo htmlspecialchars($compartment['compartment_type']); ?></div>
                                        <div>Seats Available: <?php echo htmlspecialchars($compartment['available_seats']); ?></div>
                                        <div class="compartment-fare">Fare: ₹<?php echo htmlspecialchars($compartment['fare']); ?></div>
                                    </div>
                                <?php endif; ?>


                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning text-center">No trains found for this route.</div>
        <?php endif; ?>
        <div id="modalContainer"></div>
        <script src="modalloder.js"></script>
        <script src="script.js"></script>
    </div>

</body>

</html>

<?php $db->close(); ?>