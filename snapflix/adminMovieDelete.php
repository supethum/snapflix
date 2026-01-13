<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the delete statement
    $sql = "DELETE FROM moviemanagement WHERE ID = $id";

    // Execute the query and check if the deletion was successful
    if ($con->query($sql) === TRUE) {
        echo "<script>
                alert('Movie deleted successfully!');
                window.location.href = 'adminMovieManagement.php';  // Redirect to admin page
              </script>";
    } else 
    {
        echo "<script>
                alert('Error deleting movie: " . $con->error . "');
                window.location.href = 'adminMovieManagement.php';  // Redirect to admin page
              </script>";
    }
} 
else {
    echo "<script>
            alert('No movie ID provided!');
            window.location.href = 'adminMovieManagement.php';  // Redirect to admin page
          </script>";
}

// Close the database connection
$con->close();
?>
