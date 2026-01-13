<?php
include_once 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offers and Promotions - Movie Booking System</title>
    <link rel="stylesheet" href="css/offers.css">
</head>
<body>

    <main>
        <h1>OFFERS AND PROMOTIONS</h1>
        <div class="offers-container">
            <div class="offer-card">
                <div class="offer-image">
                    <img src="src/movie1.jpg" alt="Offer 1">
                    <span class="discount-label">50% OFF</span>
                </div>
                <h2>Weekend Special</h2>
                <p>Get 50% off on all movie tickets this weekend!</p>
                <button>Claim Offer</button>
            </div>
            <div class="offer-card">
                <div class="offer-image">
                    <img src="src/movie1.jpg" alt="Offer 2">
                    <span class="discount-label">30% OFF</span>
                </div>
                <h2>Family Package</h2>
                <p>30% discount on family bookings of 4 or more!</p>
                <button>Claim Offer</button>
            </div>
            <div class="offer-card">
                <div class="offer-image">
                    <img src="src/movie1.jpg" alt="Offer 3">
                    <span class="discount-label">40% OFF</span>
                </div>
                <h2>Student Discount</h2>
                <p>40% off for students with valid ID!</p>
                <button>Claim Offer</button>
            </div>
            <div class="offer-card">
                <div class="offer-image">
                    <img src="src/movie1.jpg" alt="Offer 4">
                    <span class="discount-label">50% OFF</span>
                </div>
                <h2>Matinee Madness</h2>
                <p>50% off on all morning show tickets!</p>
                <button>Claim Offer</button>
            </div>
            <div class="offer-card">
                <div class="offer-image">
                    <img src="src/movie1.jpg" alt="Offer 5">
                    <span class="discount-label">30% OFF</span>
                </div>
                <h2>Senior Citizen Offer</h2>
                <p>30% discount for senior citizens!</p>
                <button>Claim Offer</button>
            </div>
            <div class="offer-card">
                <div class="offer-image">
                    <img src="src/movie1.jpg" alt="Offer 6">
                    <span class="discount-label">40% OFF</span>
                </div>
                <h2>Midweek Madness</h2>
                <p>40% off on all tickets from Tuesday to Thursday!</p>
                <button>Claim Offer</button>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const claimButtons = document.querySelectorAll('.offer-card button');

            claimButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const offerTitle = this.parentElement.querySelector('h2').textContent;
                    alert(`You've claimed the "${offerTitle}" offer! Enjoy your discount!`);
                });
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const claimButtons = document.querySelectorAll('.offer-card button');

            claimButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const offerTitle = this.parentElement.querySelector('h2').textContent;
                    const offerSize = this.parentElement.querySelector('.discount-label').textContent;
                    window.location.href = `payment2.php?offer_name=${encodeURIComponent(offerTitle)}&offer_size=${encodeURIComponent(offerSize)}`;
                });
            });
        });


    </script>
</body>
</html>
<?php
include_once 'footer.php';
?>
