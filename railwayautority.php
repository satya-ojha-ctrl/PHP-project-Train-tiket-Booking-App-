<?php
session_start();
require_once 'dbconfig.php';
$isAdmin = isset($_SESSION['admin']);
$admin_id = isset($_SESSION['admin']['id']) ? $_SESSION['admin']['id'] : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $train_name = $_POST["train_name"];
    $stations = $_POST['stations'];
    $arrival_times = $_POST['arrival_times'];
    $departure_times = $_POST['departure_times'];
    $distances = $_POST['distances'];
    $fares = $_POST['fares'];

    // Create DBClass object and add train
    $db = new Database();
    if ($db->addTrain($train_name, $stations, $arrival_times, $departure_times, $distances, $fares)) {
        echo "<script>
        alert('Train added successfully');
       
      if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
        }

        </script>";
    } else {
        echo "<script>
        alert('fail adding new train');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Authority Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="model.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            display: flex;
            background-color: #121212;
            color: white;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #1c1c1c;
            position: fixed;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #333;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            text-align: center;
        }

        .video-container {
            position: relative;
            height: 300px;
            overflow: hidden;
            margin: 20px auto;
            border-radius: 10px;
        }

        video {
            width: 100%;
            height: auto;
        }

        .card-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .card {
            width: 300px;
            background: #1e1e1e;
            border: none;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(255, 255, 255, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        /*models*/
        .addtrain-model {
            position: absolute;
            display: none;
            width: calc(100% - 260px);
            border-bottom: 30px;
            background-color: black;
            z-index: 1;
            min-height: 90%;
            height: fit-content;
        }

        form {
            padding: 0px 30px 0px 30px;
        }

        .viewqiery-model {
            position: absolute;
            display: none;
            width: calc(100% - 260px);
            height: 90%;
            border-bottom: 30px;
            background-color: black;
            z-index: 1;
        }

        .repots-model {
            position: absolute;
            display: none;
            width: calc(100% - 260px);
            height: 90%;
            border-bottom: 30px;
            background-color: black;
            z-index: 1;
        }

        /* Footer */
        footer {
            background: #181818;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 30px;
        }

        .message {
            background: rgb(80, 155, 15);
            padding: 10px;
            border-radius: 10px;
            margin: 5px 0;
            max-width: 70%;
        }

        .authority-message {
            background: #c7d4ff;
            align-self: flex-end;
            padding: 10px;
            border-radius: 10px;
            margin: 5px 0;
            max-width: 70%;
        }

        .user-message {
            background: rgb(23, 73, 209);
            align-self: flex-start;
            padding: 10px;
            border-radius: 10px;
            margin: 5px 0;
            max-width: 50%;
        }

        .routs {
            width: 100%;
            display: flex;
            background: #1c1c1c;
            flex-direction: column;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .route-container {
            width: 100%;
            padding: 15px;
            display: flex;
            flex-wrap: wrap;
            background: #1c1c1c;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .train-name {
            width: 100%;
            padding-top: 5px;
            padding-bottom: 5px;
            padding-right: 15px;
            padding-left: 15px;
            margin-bottom: 20px;
        }

        .fare-container {
            width: 100%;
            padding: 15px;
            background: #1c1c1c;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .station {
            padding: 8px;
            border: 2px solid black;
            background: #1c1c1c;
            text-align: center;
            border-radius: 5px;
            min-width: 100px;
        }

        .station input {
            width: 90px;
            padding: 3px;
            font-size: 12px;
        }

        .distance {
            text-align: center;
            font-size: 12px;
        }

        .distance input {
            width: 50px;
            text-align: center;
            padding: 3px;
        }

        .distance ::placeholder {
            font-size: 10px;
        }

        .arrival-departure {
            font-size: 10px;
            display: flex;
            justify-content: center;
            gap: 3px;
            align-items: center;
            margin-top: 5px;
        }

        .arrival-departure input {
            width: 55px;
            font-size: 10px;
            padding: 3px;
        }

        .fare-row {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 5px;
        }

        .fare-row input {
            width: 70px;
            padding: 3px;
        }

        .add-stop-btn,
        .submit-btn {
            margin-top: 15px;
            padding: 8px 12px;
            border: none;
            background-color: #007bff;
            color: white;
            font-size: 14px;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Dashboard</h3>
        <a href="#">Home</a>
        <a href="#">Trains</a>
        <a href="#">Customers</a>
        <a href="#">Reports</a>
        <?php if ($isAdmin): ?>
            <a href="logout.php?type=authority">Logout</a>
        <?php else: ?>
            <a href="#" onclick="openModal()">Login</a>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Train Authority Dashboard</h1>
        <!----hidenmodels---->
        <div class="addtrain-model">
            <div id="addTrainModal" class="custom-modal">
                <div class="modal-content">
                    <button class="close-btn" onclick="closetrainModal()">X</button>
                    <h4 class="mb-3 mt-3">Add Train Details</h4>
                    <form id="trainRouteForm" method="POST" >
                        <input class="train-name" type="text" name="train_name" placeholder="Train Name" required>
                        <div class="routs">
                            <h2>Add Train Routs</h2>
                            <div class="route-container" id="routeContainer">
                                <div class="station">
                                    <div>Station</div>
                                    <input type="text" name="stations[]" placeholder="Name" required>
                                    <div class="arrival-departure">
                                        ARR <input type="time" name="arrival_times[]">
                                        DEP <input type="time" name="departure_times[]">
                                    </div>
                                </div>
                                <div class="distance"><input type="text" name="distances[]" placeholder="Distance" required></div>
                                <div class="station">
                                    <div>Station</div>
                                    <input type="text" name="stations[]" placeholder="Name" required>
                                    <div class="arrival-departure">
                                        ARR <input type="time" name="arrival_times[]">
                                        DEP <input type="time" name="departure_times[]">
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="fare-container">
                            <h3> Add Ticket Price</h3>
                            <div id="fareContainer"></div>
                        </div>

                        <button type="button" class="add-stop-btn" id="addStopBtn">Add New Stop</button>
                        <button type="submit" class="submit-btn">Submit</button>
                    </form>


                </div>
            </div>

        </div>
        <div class="viewqiery-model">
            <div class="container-fluid h-100 w-100 d-flex">
                <!-- User List Sidebar -->
                <div class="user-list p-3 bg-dark text-white" style="width: 25%; overflow-y: auto;">
                    <div class="d-flex ">
                        <i class="bi bi-chevron-left me-4" onclick="closequerymodel()"></i>
                        <h5 class="mb-3 ">User Queries</h5>
                    </div>

                    <ul class="list-group" id="userList">
                        <!-- Dynamic User List -->
                    </ul>
                </div>

                <!-- Chat Box -->
                <div class="chat-box p-3 flex-grow-1 d-flex flex-column bg-white text-black">
                    <h5 id="chatTitle" class="mb-3">Select a user to chat</h5>
                    <div class="chat-messages flex-grow-1 d-flex flex-column overflow-auto p-2 border border-secondary" id="chatMessages">
                        <!-- Chat Messages Load Here -->
                    </div>
                    <div class="chat-input mt-3">
                        <input type="text" id="chatInput" class="form-control" placeholder="Type a message...">
                        <button class="btn btn-success mt-2 w-100" onclick="sendMessage()">Send</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="repots-model"></div>

        <div class="video-container">
            <video autoplay loop muted>
                <source src="train.mp4" type="video/mp4">
            </video>
        </div>

        <!-- Cards Section -->
        <div class="card-container">
            <div class="card">
                <i class="bi bi-train-front display-3 text-primary"></i>
                <h3>Add New Train</h3>
                <p>Add details of a new train.</p>
                <button class="btn btn-primary" onclick="opentrainmodel()">Add Train</button>
            </div>
            <div class="card">
                <i class="bi bi-chat-left-text display-3 text-danger"></i>
                <h3>Customer Queries</h3>
                <p>Manage customer complaints.</p>
                <button class="btn btn-danger" onclick="openquerymodel()">View Queries</button>
            </div>
            <div class="card">
                <i class="bi bi-bar-chart-line display-3 text-warning"></i>
                <h3>Reports</h3>
                <p>View train reports & statistics.</p>
                <button class="btn btn-warning" onclick="openreportmodel()">View Reports</button>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            &copy; 2025 Train Authority | All Rights Reserved
        </footer>
        <div id="modalContainer"></div>
        <script src="modalloder.js"></script>
        <script src="script.js"></script>
    </div>

    <!-- scripts -->
    <script>
        var AdminId = <?php echo json_encode($admin_id); ?>;

        function opentrainmodel() {
            var isAdminLoggedIn = <?php echo json_encode($isAdmin); ?>;
            console.log(isAdminLoggedIn);
            if (isAdminLoggedIn) {
                let modal = document.querySelector(".addtrain-model");
                modal.style.display = "block";

            } else {
                showModal('Please login for this activity.'); // Assuming this is defined in modalloder.js
            }
        }

        function closetrainModal() {

            let modal = document.querySelector(".addtrain-model");
            modal.style.display = "none";
        }

        function openquerymodel() {
            var isAdminLoggedIn = <?php echo json_encode($isAdmin); ?>;
            console.log(isAdminLoggedIn);
            if (isAdminLoggedIn) {
                let modal = document.querySelector(".viewqiery-model");
                modal.style.display = "block";

            } else {
                showModal('Please login for this activity.');
            }
        }

        function closequerymodel() {
            let modal = document.querySelector(".viewqiery-model");
            modal.style.display = "none";
        }

        function openreportmodel() {

        }
        var currentUserId = null;

        function loadUserChat(userId) {
            console.log("User ID before AJAX request:", userId);
            currentUserId = userId;
            $.ajax({
                url: "fetchmessage.php",
                type: "GET",
                data: {
                    user_id: userId
                },
                dataType: "json",
                success: function(response) {
                    console.log("Chat Messages Response:", response);

                    let chatBox = $("#chatMessages");
                    chatBox.html(""); // Clear chat box
                    let lastMessageId = null;
                    response.forEach(msg => {
                        let messageHtml = "";
                        if (msg.message !== null) {
                            messageHtml += `
                        <div class="message user-message">
                            <strong>user:</strong> ${msg.message} 
                            <br><small>${msg.created_at}</small>
                        </div>`;
                        }

                        if (msg.reply) {
                            messageHtml += `
                            <div class="message authority-message">
                                <strong>you:</strong> ${msg.reply} 
                                <br><small>${msg.created_at}</small>
                            </div>`;
                        }

                        chatBox.append(messageHtml);
                        lastMessageId = msg.id;
                    });
                    $("#chatInput").attr("data-last-msg-id", lastMessageId);
                    chatBox.scrollTop(chatBox[0].scrollHeight); // Auto-scroll to latest message
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    console.error("Server Response:", xhr.responseText);
                }
            });
        }

        function sendMessage() {
            let message = $("#chatInput").val().trim();
            let userId = $("#chatTitle").attr("data-user-id"); // Assuming userId is stored in chatTitle
            let lastMessageId = $("#chatInput").attr("data-last-msg-id");
            console.log({
                type: "replay",
                asignid: AdminId,
                messageid: lastMessageId,
                replay: message
            });

            if (message === "") return;

            $.ajax({
                url: "sendmessage.php",
                type: "POST",
                data: {
                    type: "replay",
                    asignid: AdminId,
                    messageid: lastMessageId,
                    replay: message
                },
                dataType: "json",
                success: function(response) {
                    console.log("Message Sent Response:", response);

                    if (response.status === "success") {

                        $("#chatInput").val(""); // Clear input field
                        loadUserChat(currentUserId);
                        chatBox.scrollTop(chatBox[0].scrollHeight); // Auto-scroll
                    } else {
                        console.error("Server Error:", response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    console.error("Server Response:", xhr.responseText);
                }
            });
        }

        $(document).ready(function() {
            function loadUsers() {
                $.ajax({
                    url: "loadusers.php",
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        console.log("Users List Response:", response);

                        if (!Array.isArray(response)) {
                            console.error("Invalid JSON format:", response);
                            return;
                        }

                        let userList = $("#userList");
                        userList.html(""); // Clear previous users

                        response.forEach(user => {
                            let userHtml = `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            ${user.username}
                            <button class="btn btn-sm btn-primary" onclick="loadUserChat(${user.id})">
                                Chat
                            </button>
                        </li>`;
                            userList.append(userHtml);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                        console.error("Server Response:", xhr.responseText);
                    }
                });
            }





            // Handle form submission
            $("#chatForm").submit(function(e) {
                e.preventDefault();
                sendMessage();
            });

            // Handle Enter key submission
            $("#chatInput").keydown(function(e) {
                if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            // Auto-refresh chat every 2 seconds
            setInterval(loadUsers, 5000);
        });
    </script>
    <script>
        function updateFareEntries() {
            const stations = document.querySelectorAll("[name='stations[]']");
            const fareContainer = document.getElementById("fareContainer");

            let existingFares = {};
            document.querySelectorAll("#fareContainer .fare-row").forEach(row => {
                let fromTo = row.querySelector("div").innerText;
                existingFares[fromTo] = {
                    general: row.querySelector("[name*='GENERAL']").value || "",
                    sleeper: row.querySelector("[name*='SLEEPER']").value || "",
                    second_ac: row.querySelector("[name*='3AC']").value || "",
                    first_ac: row.querySelector("[name*='2AC']").value || "",
                    third_ac: row.querySelector("[name*='1AC']").value || "",
                };
            });

            fareContainer.innerHTML = "";

            let stationList = [];
            stations.forEach((station) => {
                stationList.push(station.value.trim());
            });

            for (let i = 0; i < stationList.length - 1; i++) {
                let from = stationList[i] || `Station ${i + 1}`;
                let to = stationList[i + 1] || `Station ${i + 2}`;
                let key = `${from} ➝ ${to}`;

                let fareRow = document.createElement("div");
                fareRow.classList.add("fare-row");
                fareRow.innerHTML = `
                    <div>${key}</div>
                    <input type="number" name="fares[${from}_${to}][GENERAL]" placeholder="General" value="${existingFares[key]?.general || ""}" required>
                    <input type="number" name="fares[${from}_${to}][SLEEPER]" placeholder="Sleeper" value="${existingFares[key]?.sleeper || ""}" required>
                    <input type="number" name="fares[${from}_${to}][3AC]" placeholder="3AC" value="${existingFares[key]?.second_ac || ""}" required>
                    <input type="number" name="fares[${from}_${to}][2AC]" placeholder="2AC" value="${existingFares[key]?.first_ac || ""}" required>
                    <input type="number" name="fares[${from}_${to}][1AC]" placeholder="1AC" value="${existingFares[key]?.third_ac || ""}" required>
                `;
                fareContainer.appendChild(fareRow);
            }
        }

        document.getElementById("addStopBtn").addEventListener("click", () => {
            const routeContainer = document.getElementById("routeContainer");

            // Store existing station values before modifying the DOM
            const stations = document.querySelectorAll("[name='stations[]']");
            const stationValues = Array.from(stations).map(station => station.value);

            const arrivalTimes = document.querySelectorAll("[name='arrival_times[]']");
            const arrivalValues = Array.from(arrivalTimes).map(arrival => arrival.value);

            const departureTimes = document.querySelectorAll("[name='departure_times[]']");
            const departureValues = Array.from(departureTimes).map(departure => departure.value);

            // Add new distance input
            const distance = document.createElement("div");
            distance.classList.add("distance");
            distance.innerHTML = '<input type="text" name="distances[]" placeholder="Distance" required>';
            routeContainer.appendChild(distance);

            // Add new station input
            const station = document.createElement("div");
            station.classList.add("station");
            station.innerHTML = `
        <div>Station</div>
        <input type="text" name="stations[]" placeholder="Name" required>
        <div class="arrival-departure">
            ARR <input type="time" name="arrival_times[]">
            DEP <input type="time" name="departure_times[]">
        </div>
    `;
            routeContainer.appendChild(station);

            // Restore the values after adding new elements
            const updatedStations = document.querySelectorAll("[name='stations[]']");
            updatedStations.forEach((input, index) => {
                if (stationValues[index] !== undefined) {
                    input.value = stationValues[index];
                }
            });

            const updatedArrivalTimes = document.querySelectorAll("[name='arrival_times[]']");
            updatedArrivalTimes.forEach((input, index) => {
                if (arrivalValues[index] !== undefined) {
                    input.value = arrivalValues[index];
                }
            });

            const updatedDepartureTimes = document.querySelectorAll("[name='departure_times[]']");
            updatedDepartureTimes.forEach((input, index) => {
                if (departureValues[index] !== undefined) {
                    input.value = departureValues[index];
                }
            });

            updateFareEntries();
        });


        document.getElementById("trainRouteForm").addEventListener("change", (event) => {
            if (event.target.name === "stations[]") {
                updateFareEntries();
            }
        });


        updateFareEntries();
    </script>
</body>

</html>