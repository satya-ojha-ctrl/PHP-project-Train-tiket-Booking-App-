<?php
$apiKey = "rzp_test_54LioHQVROtI0B"; // Replace with your actual Test API Key
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Razorpay Payment with UPI & QR</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h2>Pay with Razorpay (UPI, QR, Card)</h2>
    <button id="pay-button">Pay Now</button>

    <script>
        var options = {
            "key": "<?php echo $apiKey; ?>",
            "amount": 50000, // Amount in paisa (500 INR)
            "currency": "INR",
            "name": "Your Business Name",
            "description": "Test Transaction",
            "image": "https://yourwebsite.com/logo.png",
            "order_id": "", // Generate server-side
            "handler": function (response) {
                window.location.href = "success.php?payment_id=" + response.razorpay_payment_id;
            },
            "prefill": {
                "name": "John Doe",
                "email": "john@example.com",
                "contact": "9999999999"
            },
            "theme": {
                "color": "#3399cc"
            },
            "payment_capture": 1,
            "method": {
                "upi": true,
                "card": true,
                "netbanking": true,
                "wallet": true,
                "qr": true
            }
        };

        document.getElementById('pay-button').onclick = function () {
            var rzp = new Razorpay(options);
            rzp.open();
        };
    </script>
</body>
</html>
