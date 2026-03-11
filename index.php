<?php
session_start();
// Assume $_SESSION['username'] is set when the user logs in
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train Ticket Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Open+Sans:wght@400;700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="model.css">
    <script>
        let isUserLoggedIn = <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>;
        //console.log("isUserLoggedIn:", isUserLoggedIn);        
    </script>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">TrainPick</div>
        <div class="login">
            <?php if (isset($_SESSION['user'])): ?>
                <ul class="navoption">
                    <li>
                        <h4 id="profileLink" onclick="openprofile()">Profile</h4>
                        <div class="profile-container" id="profile">
                            <!-- Profile Picture -->
                            <div class="profile-pic">
                                <?php
                                $username = isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : '';
                                $firstLetter = strtoupper(substr($username, 0, 1));
                                echo "<h2>$firstLetter</h2>";
                                ?>
                            </div>


                            <!-- User Info and Logout in a single container -->
                            <div class="info-logout">
                                <div class="user-info">
                                    <h3 class="username">
                                        <?php
                                        echo isset($_SESSION['user']['username']) ? htmlspecialchars($_SESSION['user']['username']) : 'Guest';
                                        ?>
                                    </h3>
                                    <a href="#" class="edit-profile">Edit Profile</a>
                                </div>

                                <div class="logout-section">
                                    <a href="logout.php?type=user"> <i class="bi bi-power"></i></a>

                                </div>
                            </div>
                        </div>


                    </li>
                    <li>
                        <h4><a class="at" href="trips.php">Trips</a></h4>
                    </li>
                    <li>
                        <h4><a class="at" href="help.php">help</a></h4>
                    </li>

                </ul>
            <?php else: ?>
                <div class="icon" onclick="openModal()"><i class="bi bi-person-circle"></i>
                    <h4>Login</h4>
                </div>
            <?php endif; ?>
        </div>

    </div>


    <!-- Background Video -->
    <div class="video-container">
        <video autoplay loop muted>
            <source src="train.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <!-- Content Box -->
    <div class="content" id="search">
        <h2>Book Your Train Ticket</h2>
        <p class="lead-text">Search, compare, and book in seconds with live availability and seat options.</p>
        <form action="trainlist.php" method="GET">
            <div class="search-container">
                <!-- From Station -->
                <div class="search-box">
                    <i class="bi bi-train-front"></i>
                    <div>
                        <small>From</small>
                        <input type="text" name="from_station" placeholder="NDLS - NEW DELHI" required>
                    </div>
                </div>

                <!-- Swap Icon -->
                <i class="bi bi-arrow-left-right swap-icon"></i>

                <!-- To Station -->
                <div class="search-box">
                    <i class="bi bi-train-front"></i>
                    <div>
                        <small>To</small>
                        <input type="text" name="to_station" placeholder="MMCT - Mumbai Central" required>
                    </div>
                </div>

                <!-- Departure Date -->
                <div class="search-box">
                    <i class="bi bi-calendar-check"></i>
                    <div>
                        <small>Departure Date</small>
                        <input type="date" name="departure_date" required>
                    </div>
                </div>

                <!-- Search Button -->
                <button type="submit" class="search-button">SEARCH</button>
            </div>
        </form>
        <div class="quick-stats">
            <div class="stat-card">
                <h3>2,000+</h3>
                <p>Routes Covered</p>
            </div>
            <div class="stat-card">
                <h3>1M+</h3>
                <p>Tickets Booked</p>
            </div>
            <div class="stat-card">
                <h3>4.8★</h3>
                <p>Average Rating</p>
            </div>
        </div>
    </div>

    <!-- Container where modal will be injected -->
    <div id="modalContainer"></div>

    <!-- Scripts: load the modal loader first, then modal actions, then main -->
    <script src="modalloder.js"></script>
    <script src="script.js"></script>
    <!-- Add this before closing </body> -->

<!-- Extra Section: Why Choose Us -->
<div class="why-choose-us bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-4">Why Choose TrainPick?</h2>
        <div class="row">
            <div class="col-md-4">
                <i class="bi bi-clock-history display-4 text-primary"></i>
                <h4 class="mt-3">Easy & Fast Booking</h4>
                <p>Book your train tickets effortlessly with real-time availability and instant confirmation.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-shield-check display-4 text-success"></i>
                <h4 class="mt-3">Secure Payments</h4>
                <p>Your transactions are fully protected with top-grade security standards.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-headset display-4 text-warning"></i>
                <h4 class="mt-3">24/7 Customer Support</h4>
                <p>Our dedicated team is here to assist you anytime, anywhere.</p>
            </div>
        </div>
    </div>
</div>

<!-- Popular Routes -->
<div class="popular-routes">
    <div class="container">
        <div class="section-title">
            <h2>Popular Routes</h2>
            <p>Quick picks for your next trip. Tap a route to prefill your search.</p>
        </div>
        <div class="route-grid">
            <a class="route-card" href="trainlist.php?from_station=NDLS%20-%20NEW%20DELHI&to_station=BCT%20-%20MUMBAI%20CENTRAL">
                <h4>New Delhi → Mumbai</h4>
                <span>15h 45m • 5+ trains daily</span>
            </a>
            <a class="route-card" href="trainlist.php?from_station=HWH%20-%20HOWRAH&to_station=NDLS%20-%20NEW%20DELHI">
                <h4>Kolkata → New Delhi</h4>
                <span>17h 10m • 4+ trains daily</span>
            </a>
            <a class="route-card" href="trainlist.php?from_station=MAS%20-%20CHENNAI&to_station=SBC%20-%20BENGALURU">
                <h4>Chennai → Bengaluru</h4>
                <span>4h 30m • 12+ trains daily</span>
            </a>
            <a class="route-card" href="trainlist.php?from_station=PUNE%20-%20PUNE&to_station=ADI%20-%20AHMEDABAD">
                <h4>Pune → Ahmedabad</h4>
                <span>9h 15m • 3+ trains daily</span>
            </a>
        </div>
    </div>
</div>

<!-- How It Works -->
<div class="how-it-works">
    <div class="container">
        <div class="section-title">
            <h2>How It Works</h2>
            <p>Simple steps from search to confirmed booking.</p>
        </div>
        <div class="steps">
            <div class="step">
                <i class="bi bi-search"></i>
                <h4>Search</h4>
                <p>Enter stations and date to see live availability instantly.</p>
            </div>
            <div class="step">
                <i class="bi bi-seat"></i>
                <h4>Select Seats</h4>
                <p>Choose class, seat preference, and view fare details.</p>
            </div>
            <div class="step">
                <i class="bi bi-credit-card"></i>
                <h4>Pay Securely</h4>
                <p>Fast checkout with multiple payment options.</p>
            </div>
            <div class="step">
                <i class="bi bi-check-circle"></i>
                <h4>Get Ticket</h4>
                <p>Instant confirmation sent to your email and profile.</p>
            </div>
        </div>
    </div>
</div>

<!-- App Promo -->
<div class="app-promo">
    <div class="container promo-inner">
        <div class="promo-text">
            <h2>Travel Smarter with the TrainPick App</h2>
            <p>Save searches, get real-time alerts, and manage trips on the go.</p>
            <div class="badge-row">
                <span class="store-badge"><i class="bi bi-apple"></i> App Store</span>
                <span class="store-badge"><i class="bi bi-google-play"></i> Google Play</span>
            </div>
        </div>
        <div class="promo-card">
            <div class="promo-screen">
                <h4>Live PNR Updates</h4>
                <p>Track your train and get platform info in seconds.</p>
                <button class="btn btn-dark btn-sm">Enable Alerts</button>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="testimonials">
    <div class="container">
        <div class="section-title">
            <h2>What Travelers Say</h2>
            <p>Trusted by daily commuters and long-distance explorers.</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <p>“Fast booking and easy seat selection. I never miss a deal now.”</p>
                <h5>Riya S. • Mumbai</h5>
            </div>
            <div class="testimonial-card">
                <p>“The interface is super clean and the support team is helpful.”</p>
                <h5>Arjun K. • Delhi</h5>
            </div>
            <div class="testimonial-card">
                <p>“Notifications helped me avoid delays. Highly recommended.”</p>
                <h5>Meera P. • Bengaluru</h5>
            </div>
        </div>
    </div>
</div>

<!-- FAQ -->
<div class="faq">
    <div class="container">
        <div class="section-title">
            <h2>Frequently Asked Questions</h2>
            <p>Everything you need to know before you book.</p>
        </div>
        <div class="faq-grid">
            <div class="faq-item">
                <h5>Can I cancel or modify my ticket?</h5>
                <p>Yes, manage cancellations and modifications from the Trips section.</p>
            </div>
            <div class="faq-item">
                <h5>Which payment methods are supported?</h5>
                <p>UPI, cards, net banking, and wallets are available.</p>
            </div>
            <div class="faq-item">
                <h5>How do I get my e-ticket?</h5>
                <p>We send a confirmation email and it appears in your profile instantly.</p>
            </div>
            <div class="faq-item">
                <h5>Is support available 24/7?</h5>
                <p>Yes, chat or email support is available round the clock.</p>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Section -->
<div class="cta-section bg-primary text-white py-5">
    <div class="container text-center">
        <h2>Ready to Start Your Journey?</h2>
        <p class="lead">Book your tickets now and explore amazing destinations with TrainPick!</p>
        <a href="#search" class="btn btn-light btn-lg">Book Now</a>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white pt-4">
    <div class="container">
        <div class="row">
            <!-- About -->
            <div class="col-md-4">
                <h5>About TrainPick</h5>
                <p>TrainPick is your trusted partner for booking train tickets across India with ease and comfort.</p>
            </div>
            <!-- Quick Links -->
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-white">Home</a></li>
                    <li><a href="help.php" class="text-white">Help Center</a></li>
                    <li><a href="trips.php" class="text-white">My Trips</a></li>
                    <li><a href="contact.php" class="text-white">Contact Us</a></li>
                </ul>
            </div>
            <!-- Contact -->
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p><i class="bi bi-envelope-fill"></i> support@trainpick.com</p>
                <p><i class="bi bi-phone-fill"></i> +91 12345 67890</p>
                <p><i class="bi bi-geo-alt-fill"></i> Bhubaneswar, Odisha, India</p>
            </div>
        </div>
        <hr class="bg-white">
        <p class="text-center mb-0">&copy; 2025 TrainPick. All Rights Reserved.</p>
    </div>
</footer>

</body>

</html>
