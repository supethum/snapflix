<?php
include_once 'header.php';
?>

<?php
if (isset($_GET['id'])) {
    $movieId = $_GET['id'];

    include 'config.php';

    // Query to fetch the movie details using the ID
    $sql = "SELECT * FROM moviemanagement WHERE ID = $movieId";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        $movie = $result->fetch_assoc();

        $filename = $movie['Image'];
        $imagePath = "src/Images/" . $filename;
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $movie['Name'];?></title>
        <link rel="stylesheet" href="css/movie-details.css">
    </head>
    <body>
        <main>
            <section class="movie-details">
                <div class="movie-poster">
                <?php    
                    echo "<img src='$imagePath' alt='Movie Image'>";
                ?>
                </div>
                <div class="movie-info">
                    <h1><?php echo $movie['Name']; ?></h1>
                    <p><strong>Genre:</strong> <?php echo $movie['Genre']; ?></p>
                    <p><strong>Language:</strong> <?php echo $movie['Language']; ?></p>
                    <p><strong>Duration:</strong> <?php echo $movie['WatchTime']; ?></p>
                    <p><strong>Director:</strong> <?php echo $movie['Director']; ?></p>
                    <p><strong>Cast:</strong> <?php echo $movie['Cast']; ?></p>
                    <p><strong>Year:</strong> <?php echo date('Y', strtotime($movie['Year'])); ?></p>
                    <p><strong>Theme:</strong> <?php echo $movie['Theme']; ?></p>
                </div>
            </section>

            <section class="movie-description">
                <h2>Over view</h2>
                <p><?php echo $movie['Additional']; ?></p>
            </section>

            <section class="theater-times">
                <h2>Theater and Showtimes</h2>
                <div class="theater-row">
                    <span class="theater-name"><?php echo $movie['Theater']; ?></span>
                    <div class="showtime-buttons">
                        <a href="seatSelection.php?id=<?php echo $movieId; ?>&showtime=<?php echo urlencode($movie['ShowTime']); ?>">
                            <button class="showtime-btn"><?php echo $movie['ShowTime']; ?></button>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <?php
    } else {
        echo "<p>Movie not found.</p>";
    }
    $con->close();
    }
    else 
    {
    echo "<p>No movie ID provided.</p>";
}
?>

</body>
</html>
<?php
include_once 'footer.php';
?>
