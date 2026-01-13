<?php
include_once 'header.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Movie Seat Selection</title>
  <link rel="stylesheet" href="css/seatSelection.css">
</head>
<body>
  <div class="container">
    <h1>Movie Seat Selection</h1>
    <div class="screen">SCREEN</div>
    
    <div class="seats-row">
      <div class="seat booked"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
    </div>

    <div class="seats-row">
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
    </div>

    <div class="seats-row">
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
    </div>

    <div class="seats-row">
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
    </div>

    <div class="seats-row">
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
      <div class="seat booked"></div>
      <div class="seat available"></div>
      <div class="seat available"></div>
    </div>

    <button id="book-btn" class="btn">Book Now</button>
  </div>

  <script src="js/seatSelection.js"></script>
</body>
</html>
<?php
include_once 'footer.php';
?>
