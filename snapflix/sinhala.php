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
<h1 class="page_heading">SINHALA</h1>


    <?php
    function displayImages() {
        include 'config.php';

        // Query to select image and movie name
        $sql = "SELECT * FROM moviemanagement WHERE Language='Sinhala'";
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
                echo "<div class='movie-name'>$movieName</div>"; // Display movie name
                echo "<a href='details.php?id=$movieId'><button class='view-button'>View Details</button></a>"; // Display button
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
</body>
</html>
<?php
include_once 'footer.php';
?>