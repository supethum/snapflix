<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    echo "<script>
            var confirmDeletion = confirm('Are you sure you want to delete this movie?');
            if (confirmDeletion) {
                window.location.href = 'adminMovieDelete.php?id=$id';  // Proceed to delete the movie
            } else {
                window.location.href = 'adminMovieManagement.php';  // Cancel deletion and redirect to the admin page
            }
          </script>";
} 
else {
    echo "<script>
            alert('No movie ID provided!');
            window.location.href = 'adminMovieManagement.php';  // Redirect to admin page if no ID is provided
          </script>";
}
?>
