<?php
include_once 'header.php';
?>
<?php
require_once 'config.php';

    if (isset($_GET['id']) && isset($_GET['showtime']) && isset($_GET['seats'])) {
        // Retrieve the parameters
        $movieId = htmlspecialchars($_GET['id']); // Get movie ID
        $showtime = htmlspecialchars($_GET['showtime']); // Get showtime
        $numberOfSeats = htmlspecialchars($_GET['seats']); // Get number of seats


    }
    $sql = "SELECT * FROM moviemanagement WHERE ID='$movieId'";
    $stmt = $con->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
    // Start the image container
        echo "<div class='image-container'>";


        $row = $result->fetch_assoc();
        $movieName = $row['Name'];
        $movieId = $row['ID'];

        $total = $numberOfSeats * 1000.00;

        // Insert booking into the database
        $insertSql = "INSERT INTO booking  VALUES ('', '$userId','$movieName', '$showtime', '$numberOfSeats', '$total')";
        if ($con->query($insertSql) === TRUE) {
            $success_message = "Booking successful!";
        } else {
            $error_message = "Error processing booking: " . $con->error;
        }

}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Movie Booking System</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>
    <main>
        <h1>Payment</h1>
        <?php
        ?>
            <div class="order-summary">
                <h2>Order Summary</h2>
                <p><strong>Movie Name:</strong> <span id="movie-name"><?php echo $movieName; ?></span></p>
                <p><strong>Show Time:</strong> <span id="show-time"><?php echo $showtime; ?></span></p>
                <p><strong>Seat Count:</strong> <span id="seat-count"><?php echo $numberOfSeats; ?></span></p>
                <p><strong>Total Ammount:</strong> <span id="total-ammount"><?php echo"Rs." . $total; ?></span></p>
                <button class="proceed" name="proceed" onclick="confirmBooking()">Proceed</button>
            </div>
    </main>
    <script>
    function confirmBooking() {
        if (confirm("Are you sure you want to proceed with the booking?")) {
            alert('Booking Successfull!');
            window.location.href = 'homePage.php';
        }
    }
    </script>
</body>
</html>
<?php
include_once 'footer.php';
?>
