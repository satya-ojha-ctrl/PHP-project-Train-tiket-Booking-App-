<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user']['user_id'])) {
    // Redirect to login page with message
    header("Location: index.php");
    exit();
}



include 'dbconfig.php';
$db = new Database();
$apiKey = "rzp_test_54LioHQVROtI0B";
$compartment_id = $_GET['compartment_id'];
$train_number = $_GET['train_number'];
$from_station = $_GET['from_station'];
$to_station = $_GET['to_station'];
$journey_date = $_GET['journey_date'];
$fare = $_GET['ticketfare'];
$seats = $db->getSeatsByCompartmentId($compartment_id, $journey_date,$from_station,$to_station);


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Train Compartment Seat Booking</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      background: #f0f4f8;
      overflow-x: hidden;
    }

    header {
      background-color: #0077b6;
      padding: 20px;
      color: white;
      text-align: center;
      font-size: 24px;
      letter-spacing: 1px;
      font-weight: bold;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .train {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 80px);
      position: relative;
      bottom: 100px;
    }

    .compartment {
      position: absolute;
      width: 700px;
      height: 280px;
      display: flex;
      justify-content: center;
      align-items: center;
      background: radial-gradient(circle at 50% -50%, rgba(0, 183, 255, 0.3), transparent);
      border-radius: 25px;
      border: 2px solid rgba(0, 0, 255, 0.2);
      box-shadow: 0px 15px 25px rgba(0, 0, 255, 0.1);
      opacity: 0.85;
    }

    .compartment::before,
    .compartment::after {
      content: "";
      position: absolute;
      top: 0;
      width: 50px;
      height: 100%;
      background: radial-gradient(circle, rgba(13, 93, 98, 0.6), rgba(238, 255, 253, 0.3));
      box-shadow: inset 0 5px 10px rgba(255, 255, 255, 0.3);
      backdrop-filter: blur(5px);
    }

    .compartment::before {
      left: -20px;
      border-radius: 0 100% 100% 0 / 90%;
    }

    .compartment::after {
      right: -20px;
      border-radius: 100% 0 0 100% / 90%;
    }

    .left {
      transform: scale(0.9);
      opacity: 0.5;
      left: -380px;
      z-index: 0;
    }

    .right {
      transform: scale(0.9);
      opacity: 0.5;
      right: -380px;
      z-index: 0;
    }

    .middle {
      z-index: 2;
    }

    .seats {
      display: flex;
      gap: 19px;
      height: 90%;
    }

    .column {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: center;
    }

    .aisle-gap {
      height: 30px;
    }

    .seat {
      width: 40px;
      height: 40px;
      margin: 4px 0;
      border-radius: 5px;
      background-color: #ccc;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
      font-weight: bold;
    }

    .seat:hover {
      background-color: #00b4d8;
      color: white;
      transform: scale(1.05);
    }

    .seat.selected {
      background-color: #0077b6;
      color: white;
      box-shadow: 0 0 10px rgba(0, 119, 182, 0.6);
    }

    .book-btn {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      background: #0077b6;
      color: white;
      padding: 12px 30px;
      border: none;
      border-radius: 30px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 5px 15px rgba(0, 119, 182, 0.3);
      display: none;
      transition: all 0.3s ease;
    }

    .book-btn:hover {
      background: #0096c7;
    }

    .roofgril {
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: absolute;
      height: 50%;
      width: 80%;

      pointer-events: none;
      z-index: 1;
      /* Lower z-index than the seats */
    }

    .gril {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 70%;
      width: 25%;
      background: radial-gradient(circle at 50% -50%, rgba(0, 183, 255, 0.3), transparent);
      border-radius: 15px;
      border: 2px solid rgba(0, 0, 255, 0.2);
      box-shadow: 0px 15px 25px rgba(0, 0, 255, 0.1);
      opacity: 0.85;
      pointer-events: none;
      z-index: 1;
      /* Make sure the gril is above the seats */
    }

    .window {
      height: 90%;
      width: 80%;
      background: radial-gradient(circle at 50% -50%, rgba(0, 183, 255, 0.3), transparent);
      border-radius: 15px;
      border: 2px solid rgba(0, 0, 255, 0.2);
      box-shadow: 0px 15px 25px rgba(0, 0, 255, 0.1);
      opacity: 0.85;
      pointer-events: none;
    }

    .hidenmodel {
      display: none;
      height: 80%;
      width: 60%;
      position: absolute;
      top: 55%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: white;
      z-index: 3;
      overflow-y: scroll;
    }

    .preview {
      display: none;
      height: 90%;
      width: 60%;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: white;
      z-index: 4;
      overflow-y: scroll;
    }

    #preview-content {
      padding: 10px 5px 30px 5px;
    }

    @keyframes zoomIn {
      from {
        transform: scale(0.5) translate(-50%, -50%);
        opacity: 0;
      }

      to {
        transform: scale(1) translate(-50%, -50%);
        opacity: 1;
      }
    }

    .show {
      display: flex;
      animation: zoomIn 0.4s ease forwards;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      border-radius: 10px;
      padding: 20px;
      justify-content: center;

    }

    #seat-stepper {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 20px;
      gap: 20px;

    }

    .step-icon {
      font-size: 28px;
      color: #0077b6;
    }

    .step-line {
      width: 40px;
      height: 2px;
      background-color: #0077b6;
      margin: 0 5px 20px 5px;
      align-self: center;
    }

    .head {
      display: flex;
      align-items: center;
      justify-content: end;

    }

    .head h4 {
      margin: 0;
      cursor: pointer;
      color: rgb(201, 80, 116);
    }

    .container {
      width: 100%;
    }

    h2 {
      text-align: center;
      margin: 0;
    }

    .form-container.grid-style {
      max-width: 500px;
      margin: 20px auto;
      padding: 20px;
      border-radius: 12px;
      background: #f8f9fa;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      font-family: 'Segoe UI', sans-serif;
    }

    .form-container h3 {
      text-align: center;
      margin-bottom: 15px;
      color: #333;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 4px;
      color: #444;
    }

    .form-group input,
    .form-group select {
      padding: 6px 8px;
      font-size: 13px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .form-actions {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }

    .form-actions button {
      flex: 1;
      padding: 8px;
      font-size: 13px;
      font-weight: 600;
      background-color: #007bff;
      border: none;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .form-actions button:hover {
      background-color: #0056b3;
    }

    .modal-content {
      width: 100%;
    }

    .payment_btn {
      padding: 8px;
      font-size: 13px;
      font-weight: 600;
      background-color: #007bff;
      border: none;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .payment_btn:hover {
      background-color: #0056b3;
    }

    .close-prev-btn {
      font-size: 25px;
      color: red;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <header>Train Seat Booking</header>
  <div style="text-align:center; margin-top: 20px; font-size: 18px; color: #333;">
    <p><strong>From:</strong> <?php echo htmlspecialchars($from_station); ?> &nbsp;
      <strong>To:</strong> <?php echo htmlspecialchars($to_station); ?> &nbsp;
      <strong>Date:</strong> <?php echo htmlspecialchars($journey_date); ?>
    </p>
    <p style="font-size: 16px; color: #555;">Select your seat below to book now.</p>
  </div>
  <div class="hidenmodel" id="hidenodel">
    <div class="container">
      <div class="head">
        <h4 onclick="closeModal()">Back ></h4>
      </div>
      <h2>Enter Passanger Details</h2>
      <div class="seatstepr" id="seat-stepper"></div>
      <div class="form" id="seat-form"></div>
    </div>

  </div>
  <div class="preview" id="preview">
    <div class="modal-content">
      <span class="close-prev-btn" onclick="closePreview()" class="close">&times;</span>
      <h2>Ticket Summary</h2>
      <div id="preview-content"></div>
    </div>
  </div>
  <div class="train">
    <div class="compartment dummy left">
      <div class="roofgril">
        <div class="gril">
          <div class="window"></div>
        </div>
        <div class="gril">
          <div class="window"></div>
        </div>
        <div class="gril">
          <div class="window"></div>
        </div>
      </div>
    </div>

    <div class="compartment middle">
      <div class="roofgril">
        <div class="gril">
          <div class="window"></div>
        </div>
        <div class="gril">
          <div class="window"></div>
        </div>
        <div class="gril">
          <div class="window"></div>
        </div>
      </div>
      <div class="seats" id="seats-container"></div>
    </div>

    <div class="compartment dummy right">
      <div class="roofgril">
        <div class="gril">
          <div class="window"></div>
        </div>
        <div class="gril">
          <div class="window"></div>
        </div>
        <div class="gril">
          <div class="window"></div>
        </div>
      </div>
    </div>

    <button class="book-btn" id="bookBtn">Book Ticket</button>
  </div>

  <script>
    const seatData = <?php echo json_encode($seats); ?>;
    console.log(seatData);
    const seatContainer = document.getElementById("seats-container");
    const rows = 4;
    const cols = 10;
    let selectedSeats = [];
    const bookBtn = document.getElementById("bookBtn");

    let index = 0;

    for (let c = 0; c < cols; c++) {
      const column = document.createElement("div");
      column.classList.add("column");

      for (let r = 0; r < rows; r++) {
        if (r === 1) {
          const gap = document.createElement("div");
          gap.classList.add("aisle-gap");
          column.appendChild(gap);
        }

        if (index < seatData.length) {
          const seatInfo = seatData[index];
          const seat = document.createElement("div");
          seat.classList.add("seat");
          seat.innerText = seatInfo.seat_number;
          seat.setAttribute("data-seat-id", seatInfo.seat_id);
          seat.setAttribute("data-seat-number", seatInfo.seat_number);

          if (seatInfo.status === "booked") {
            seat.style.backgroundColor = "#c74e4e";
            seat.style.cursor = "not-allowed";
            seat.classList.add("booked");
          } else {
            seat.classList.add("available");

            seat.addEventListener("click", () => {
              if (seat.classList.contains("selected")) {
                seat.classList.remove("selected");
                const indexToRemove = selectedSeats.indexOf(seatInfo.seat_id);
                if (indexToRemove !== -1) {
                  selectedSeats.splice(indexToRemove, 1);
                  passengerDetails.splice(indexToRemove, 1); // Remove corresponding passenger detail
                }
              } else {
                seat.classList.add("selected");
                selectedSeats.push(seatInfo.seat_id);
              }

              bookBtn.style.display = selectedSeats.length > 0 ? "block" : "none";
              renderStepper();
              renderForm(); // Re-render the form to reflect changes
            });
          }

          column.appendChild(seat);
          index++;
        }
      }

      seatContainer.appendChild(column);
    }

    bookBtn.addEventListener("click", () => {
      const hidemnodel = document.getElementById("hidenodel");

      if (selectedSeats.length > 0) {
        hidemnodel.classList.add("show");
        passengerDetails = Array(selectedSeats.length).fill(null); // Reset passenger details
        currentSeatIndex = 0;
        isSubmitted = false;
        renderStepper();
        renderForm();
      }
    });

    let passengerDetails = [];
    let currentSeatIndex = 0;
    let isSubmitted = false;

    function renderStepper() {
      const stepper = document.getElementById("seat-stepper");

      stepper.innerHTML = selectedSeats.map((seatId, i) => {
        const seat = seatData.find(s => s.seat_id == seatId);
        const seatNumber = seat ? seat.seat_number : `Seat ${seatId}`;

        let iconClass;

        if (passengerDetails[i]) {
          iconClass = 'bi-check-circle-fill'; // ✅ Completed
        } else if (i === currentSeatIndex) {
          iconClass = 'bi-circle-fill'; // 🔵 Current
        } else {
          iconClass = 'bi-circle'; // ⚪ Upcoming
        }

        return `
      <div style="text-align: center;">
        <i class="bi ${iconClass} step-icon" id="step-${i}"></i>
        <div>Seat ${seatNumber}</div>
      </div>
    `;
      }).join('<div class="step-line"></div>');
    }


    function renderForm() {
      const formDiv = document.getElementById("seat-form");
      const data = passengerDetails[currentSeatIndex] || {};

      let buttonHTML = '';

      if (isSubmitted) {
        buttonHTML = `<button onclick="showPreview()">Preview All Data</button>`;
      } else if (selectedSeats.length === 1) {
        buttonHTML = `<button onclick="submitAndPreview()">Submit & Preview</button>`;
      } else if (currentSeatIndex === 0) {
        buttonHTML = `<button onclick="nextSeat()">Next</button>`;
      } else if (currentSeatIndex < selectedSeats.length - 1) {
        buttonHTML = `<button onclick="prevSeat()">Prev</button> <button onclick="nextSeat()">Next</button>`;
      } else {
        buttonHTML = `<button onclick="prevSeat()">Prev</button> <button onclick="submitAll()">Submit</button>`;
      }

      formDiv.innerHTML = `
    <div class="form-container grid-style">
      <h3>Passenger - Seat ${seatData.find(s => s.seat_id == selectedSeats[currentSeatIndex])?.seat_number || ''}</h3>

      <div class="form-grid">
        <div class="form-group">
          <label>Name</label>
          <input type="text" id="name" value="${data.name || ''}" required>
        </div>

        <div class="form-group">
          <label>Age</label>
          <input type="number" id="age" value="${data.age || ''}" required>
        </div>

        <div class="form-group">
          <label>Gender</label>
          <select id="gender" required>
            <option value="">Select</option>
            <option ${data.gender === 'Male' ? 'selected' : ''}>Male</option>
            <option ${data.gender === 'Female' ? 'selected' : ''}>Female</option>
            <option ${data.gender === 'Other' ? 'selected' : ''}>Other</option>
          </select>
        </div>

        <div class="form-group">
          <label>Identity Type</label>
          <input type="text" id="identity_type" value="${data.identitytype || ''}" required>
        </div>

        <div class="form-group">
          <label>Identity Number</label>
          <input type="number" id="id_number" value="${data.identitynumber || ''}" required>
        </div>
      </div>

      <div class="form-actions">
        ${buttonHTML}
      </div>
    </div>
  `;

      renderStepper(); // Re-render the stepper after form update
    }

    function saveCurrentSeatData() {
      const name = document.getElementById("name").value.trim();
      const age = document.getElementById("age").value.trim();
      const gender = document.getElementById("gender").value;
      const identitytype = document.getElementById("identity_type").value.trim();
      const identitynumber = document.getElementById("id_number").value.trim();

      if (!name || !age || !gender || !identitytype || !identitynumber) {
        alert("Please fill in all fields.");
        return false;
      }

      passengerDetails[currentSeatIndex] = {
        seatId: selectedSeats[currentSeatIndex],
        name,
        age,
        gender,
        identitytype,
        identitynumber
      };

      return true;
    }

    function nextSeat() {
      if (saveCurrentSeatData()) {
        currentSeatIndex++;
        renderForm(); // Re-render form after moving to next seat
      }
    }

    function prevSeat() {
      currentSeatIndex--;
      renderForm(); // Re-render form after moving to previous seat
    }


    function submitAndPreview() {
      if (saveCurrentSeatData()) {
        isSubmitted = true;
        renderForm();
      }
    }

    function submitAll() {
      if (saveCurrentSeatData()) {
        isSubmitted = true;
        renderForm();
      }
    }

    function showPreview() {
      console.log("Passenger Details:", passengerDetails);
      const preview = document.getElementById("preview");
      const previewContent = document.getElementById("preview-content");

      // Example static details (replace with your dynamic ones as needed)
      const fromStation = "Puri";
      const toStation = "Bhubaneswar";
      const journeyDate = "2025-04-21"; // You can set this dynamically
      const trainNumber = "12821";
      const departureTime = "08:00 AM";
      const arrivalTime = "09:00 AM";
      const pricePerTicket = 120;
      const taxRate = 0.05;

      let content = `
    <div><strong>From:</strong> ${fromStation}</div>
    <div><strong>To:</strong> ${toStation}</div>
    <div><strong>Journey Date:</strong> ${journeyDate}</div>
    <div><strong>Train Number:</strong> ${trainNumber}</div>
    <div><strong>Departure:</strong> ${departureTime}</div>
    <div><strong>Arrival:</strong> ${arrivalTime}</div>
    <hr>
    <h3>Passenger Details</h3>
  `;

      passengerDetails.forEach((p, i) => {
        const seatNumber = seatData.find(s => s.seat_id == p.seatId)?.seat_number || '';
        content += `
      <div style="padding: 10px; border: 1px solid #ccc; margin-bottom: 10px; border-radius: 5px;">
        <div><strong>Passenger ${i + 1}</strong></div>
        <div>Name: ${p.name}</div>
        <div>Age: ${p.age}</div>
        <div>Gender: ${p.gender}</div>
        <div>Identity: ${p.identitytype} - ${p.identitynumber}</div>
        <div>Seat Number: ${seatNumber}</div>
      </div>
    `;
      });

      // Fare Calculation
      const totalFare = passengerDetails.length * pricePerTicket;
      const taxAmount = totalFare * taxRate;
      const grandTotal = totalFare + taxAmount;

      content += `
    <h4>Fare Calculation:</h4>
    <p>Fare per ticket: ₹${pricePerTicket}</p>
    <p>Total Passengers: ${passengerDetails.length}</p>
    <p>Total Fare (without tax): ₹${totalFare.toFixed(2)}</p>
    <p>Tax (5%): ₹${taxAmount.toFixed(2)}</p>
    <hr>
    <h3>Total Amount Payable: ₹${grandTotal.toFixed(2)}</h3>

    <div style="text-align: center; margin-top: 20px;">
      <button class="payment_btn" onclick="proceedToPayment(${grandTotal.toFixed(2)})">Proceed to Payment</button>
    </div>
  `;

      previewContent.innerHTML = content;
      preview.classList.add("show");
      // Add preview UI logic here if needed
    }

    function closeModal() {
      const modal = document.getElementById("hidenodel");
      modal.classList.remove("show");
      // Optional: clear content if needed
    }

    function closePreview() {
      document.getElementById("preview").classList.remove("show");
    }


    function proceedToPayment(amount) {
    
      const payment = {
        razorpay_payment_id: "",
        razorpay_order_id: "",
        razorpay_signature: "",
        amount: amount * 100,
        currency: "INR",
        status: "Pending",
        created_at:''
      };

      const booking = {
        compartment_id: "<?php echo $compartment_id ?>",
        train_number: "<?php echo $train_number ?>",
        from_station: "<?php echo $from_station ?>",
        to_station: "<?php echo $to_station ?>",
        journey_date: "<?php echo $journey_date ?>",
        booking_date: "", // You can set this in PHP or backend
        status: "",
        seat_id:'',
        payment_id: ""
      };

      fetch('create_razorpay_order.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            amount: amount
          })
        })
        .then(response => response.json())
        .then(data => {
          if (data && data.id) {
            const options = {
              key: "<?php echo $apiKey; ?>",
              amount: data.amount,
              currency: 'INR',
              name: 'Train Booking',
              description: 'Ticket Booking Payment',
              order_id: data.id,
              handler: function(response) {
                // Fill payment object
                payment.razorpay_payment_id = response.razorpay_payment_id;
                payment.razorpay_order_id = response.razorpay_order_id;
                payment.razorpay_signature = response.razorpay_signature;

                // Create the full request payload
                const requestBody = {
                  payment: payment,
                  booking: booking,
                  passenger: passengerDetails
                };

                // Send to verify_payment.php
                fetch('verify_payment.php', {
                    method: 'POST',
                    headers: {
                      'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(requestBody)
                  })
                  .then(res => res.json())
                  .then(result => {
                    if (result.status==="success") {
                      closePreview();
                      closeModal();
                      window.location.href = 'trips.php'; 
                      
                      alert("Payment successful and booking confirmed!");
                      
                    } else {
                      alert("Payment verified but failed to save booking.");
                      console.log("result:",result)
                    }
                  })
                  .catch(error => {
                    console.error('Verification Error:', error);
                    alert("Verification request failed.");
                  });
              },
              theme: {
                color: '#3399cc'
              }
            };

            const rzp = new Razorpay(options);
            rzp.open();
          } else {
            alert("Order creation failed.");
            console.log("Invalid response data:", data);
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert("Something went wrong. Please try again.");
          selectedSeats = [];  
        passengerDetails = [];  

       
        document.querySelectorAll('.seat.selected').forEach(seat => {
            seat.classList.remove('selected'); 
        });

    
        bookBtn.style.display = "none";
        });
    }
  </script>



</body>

</html>