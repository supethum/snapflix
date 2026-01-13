<?php
include_once 'header.php';
?>

<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $offer_name = $_POST['offer_name'];
    $offer_size = $_POST['offer_size'];
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $email = $_POST['email'];
    $card_number = $_POST['card_number'];
    $card_expiry = $_POST['card_expiry'];
    $card_cvv = $_POST['card_cvv'];

    $sql = "INSERT INTO payments (offer_name, offer_size, name, contact, date, time, email) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssssss", $offer_name, $offer_size, $name, $contact, $date, $time, $email);

    if ($stmt->execute()) {
        $success_message = "Payment processed successfully!";
    } else {
        $error_message = "Error processing payment. Please try again.";
    }

    $stmt->close();
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Movie Booking System</title>
    <link rel="stylesheet" href="css/payment2.css">
</head>
<body>
    <main>
        <h1>Payment</h1>
        <?php
        if (isset($success_message)) {
            echo "<p class='success'>$success_message</p>";
        }
        if (isset($error_message)) {
            echo "<p class='error'>$error_message</p>";
        }
        ?>
        <div class="payment-container">
            <div class="order-summary">
                <h2>Order Summary</h2>
                <p><strong>Offer Name:</strong> <span id="offer-name"></span></p>
                <p><strong>Offer Size:</strong> <span id="offer-size"></span></p>
            </div>
            <form action="payment2.php" method="post" id="payment-form">
                <input type="hidden" name="offer_name" id="offer_name">
                <input type="hidden" name="offer_size" id="offer_size">
                <h2>User Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact:</label>
                        <input type="tel" name="contact" id="contact" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Date:</label>
                        <input type="date" name="date" id="date" required>
                    </div>
                    <div class="form-group">
                        <label for="time">Time:</label>
                        <input type="time" name="time" id="time" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                </div>
                <h2>Card Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="card_number">Card Number:</label>
                        <input type="text" name="card_number" id="card_number" required>
                    </div>
                    <div class="form-group">
                        <label for="card_expiry">Expiry Date:</label>
                        <input type="text" name="card_expiry" id="card_expiry" placeholder="MM/YY" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="card_cvv">CVV:</label>
                        <input type="text" name="card_cvv" id="card_cvv" required>
                    </div>
                </div>
                <button class="proceed" type="submit">Process Payment</button>
            </form>

        </div>
    </main>

    <script >
        document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const offerName = urlParams.get('offer_name');
    const offerSize = urlParams.get('offer_size');

    document.getElementById('offer-name').textContent = offerName;
    document.getElementById('offer-size').textContent = offerSize;
    document.getElementById('offer_name').value = offerName;
    document.getElementById('offer_size').value = offerSize;
});

    </script>
</body>
</html>
<?php
include_once 'footer.php';
?>

