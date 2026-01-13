<!DOCTYPE html>
<html>
    <head>
        <title>SnapFlix</title>
        <link rel = "stylesheet" href = "css/landing.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>
    <body>
        <!--Header-->
        <header class="header">
            <div class="logo-container">
                <img class="logo" src = "src\logo.png">
            </div>
            <!-- Search Bar -->
            <div class="search-container">
            <i class='bx bx-search'></i>
                <input type="text" placeholder="Search...">
                <button>Search</button>
            </div>
            <div class="button_container">
                <a href="login.php"><button id="login" >Log In</button></a>
                <a href="register.php"><button id="signup">Sign Up</button></a>
            </div>
        </header>
    <!--Header end-->
    <!DOCTYPE html>
<html>
<head>
    <title>Display Images</title>
    <link rel="stylesheet" href="css/homePage1.css">
</head>
<body>

   <!--Banner slider-->
   <div class="slider-container">
            <div class="slider">
                <img id="slider-image" src="src/SliderImages/slider1.png" alt="Slideshow Image">
                <div id="caption" class="caption">Modern Image 1 Caption</div>
            </div>
            <button class="prev" onclick="changePhoto(-1)">◀</button>
            <button class="next" onclick="changePhoto(1)">▶</button>
        </div>

        <script >
        let currentPhotoIndex = 0;
        const images = [
            { src: "src/SliderImages/slider1.png", caption: "The Garfield Movie" },
            { src: "src/SliderImages/slider2.jpg", caption: "Deadpool & Wolverine" },
            { src: "src/SliderImages/slider3.jpg", caption: "Sinhabahu" },
            { src: "src/SliderImages/slider4.jpg", caption: "Kung Fu Panda 4" },
            { src: "src/SliderImages/slider5.jpg", caption: "Civil War" }
        ];
        const sliderImage = document.getElementById('slider-image');
        const caption = document.getElementById('caption');

        function changePhoto(step) {
        sliderImage.classList.remove('fade-in');
        caption.classList.remove('show-caption');

        currentPhotoIndex += step;

        if (currentPhotoIndex >= images.length) {
            currentPhotoIndex = 0;
        } else if (currentPhotoIndex < 0) {
            currentPhotoIndex = images.length - 1;
        }

        setTimeout(() => {
            sliderImage.src = images[currentPhotoIndex].src;
            caption.innerHTML = images[currentPhotoIndex].caption;

            sliderImage.classList.add('fade-in');
            caption.classList.add('show-caption');
        }, 500);
        }

        setInterval(() => {
        changePhoto(1);
        }, 4000);</script>
        <!--Banner slider end-->

    <?php
    function displayImages() {
        include_once 'config.php';

        // Query to select image and movie name
        $sql = "SELECT Image, Name FROM moviemanagement";
        $stmt = $con->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Start the image container
            echo "<div class='image-container' ;>";

            // Loop through each image
            while ($row = $result->fetch_assoc()) {
                $filename = $row['Image'];
                $movieName = $row['Name'];

                // Construct the image path
                $imagePath = "src/Images/" . $filename;

                // Display each image inside a div
                echo "<div class='image-item' style='height: 510px;';>";
                echo "<img src='$imagePath' alt='Movie Image'>";
                echo "<div class='movie-name'>$movieName</div>";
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
        <footer class="footer">
            <div class="footer-columns">

                <div class="footer-column">
                    <img class = "footer-logo" src="src\logo.png"><br><br>
                    <a class = "footer-link" href="privacy_policy.php">Privacy Policy |</a>
                    <a class = "footer-link" href="term.php">Teams & Conditions</a>
                </div>
                
                <div class="footer-column">
                    <a class = "footer-link" href="#">About Us |</a>
                    <a class = "footer-link" href="#">Contact US</a>
                </div>
    
                <div class="footer-column">
                    <h2>Follow Us</h2>
                        <a class = "footer-link" href = "x">Facebook |</a>
                        <a class = "footer-link" href = "x">Linkdin |</a>
                        <a class = "footer-link" href = "x">Twitter |</a>
                        <a class = "footer-link" href = "x">Instergram</a>
                </div>
            </div>

            <div class="footer-bottom">
            &copy; 2024 Apenuth ticket ganno | All Rights Reserved
            </div>
        </footer>
    </body>
</html>