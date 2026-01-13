<?php
include_once 'header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Display Images</title>
    <link rel="stylesheet" href="css/homePage1.css">
</head>
<body>
<h1 class="page_heading">COMING SOON</h1>
    <?php
    function displayImages() {
        include 'config.php';

        // Query to select image and movie name
        $sql = "SELECT * FROM moviemanagement WHERE Theme='ComingSoon'";
        $stmt = $con->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Start the image container
            echo "<div class='image-container'>";

            // Loop through each image and display it with movie name and button
            while ($row = $result->fetch_assoc()) {
                $filename = $row['Image'];
                $movieName = $row['Name'];
                $movieId = $row['ID'];

                // Construct the image path
                $imagePath = "src/Images/" . $filename;

                // Display each image inside a div
                echo "<div class='image-item'>";
                echo "<img src='$imagePath' alt='Movie Image'>";
                echo "<div class='movie-name'>$movieName</div>";
                echo "<a href='details.php?id=$movieId'><button class='view-button'>View Details</button></a>";
                echo "</div>";
            }

            // Close the image container
            echo "</div>";
        } else {
            echo "No images found.";
        }

        $stmt->close();
        $con->close();
    }

    // Call the function to display all images
    displayImages();
    ?>
    <!-- HTML -->
<button id="back-to-top" onclick="scrollToTop()">
    <i class="fas fa-chevron-up"></i>
  </button>

<!-- CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>#back-to-top {
      height: 30px;
      position: fixed;
      bottom: 20px;
      right: 20px;
      display: none;
      background-color: transparent;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 5%;
      cursor: pointer;
      font-size: 20px;
      transition: background-color 0.3s ease;
    }

    #back-to-top:hover {
      background-color: transparent;
    }

    #back-to-top i {
      font-size: 24px;
    }
</style>
<!-- JavaScript -->
<script src="js\nowShowing.js" defer></script>
</body>
</html>
<?php
include_once 'footer.php';
?>