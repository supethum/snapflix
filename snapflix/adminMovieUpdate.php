<?php
    include 'config.php';


    if (!isset($_GET['id'])) {
        echo "<script>
                alert('Invalid request!');
                window.location.href = 'adminMovieManagement.php'; // Redirect after invalid request
              </script>";
        exit;
    }

    $id = $_GET['id'];


    $sql = "SELECT * FROM moviemanagement WHERE ID='$id'";
    $result = $con->query($sql);

    if ($result->num_rows === 0) {
        echo "<script>
                alert('No record found!');
                window.location.href = 'adminMovieManagement.php'; // Redirect if no record found
              </script>";
        exit;
    }

    $row = $result->fetch_assoc();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = $_POST['name'];
        $director = $_POST['director'];
        $cast = $_POST['cast'];
        $additional = $_POST['additional'];

        $updateSql = "UPDATE moviemanagement SET 
                        Name='$name', 
                        Director='$director', 
                        Cast='$cast', 
                        Additional='$additional' 
                    WHERE ID='$id'";

        if ($con->query($updateSql) === TRUE) {
            echo "<script>
                    alert('Record updated successfully!');
                    window.location.href = 'adminMovieManagement.php'; // Redirect after success
                  </script>";
        } else {
            echo "<script>
                    alert('Error updating record: " . $con->error . "');
                    window.location.href = 'adminMovieManagement.php'; // Redirect after failure
                  </script>";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie</title>
    <link rel = "stylesheet" href = "css\adminUpdate1.css">
    <script>
        // JavaScript function to confirm if the user wants to update
        function confirmUpdate() {
            return confirm('Are you sure you want to update this movie?');
        }
    </script>
</head>
<body>
        <?php
            include_once 'adminMenuBar.html';
        ?>
    <fieldset>
        <h2>Edit Movie Details</h2><br>
            <form method="post" onsubmit="return confirmUpdate();">
                <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">
                
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo $row['Name']; ?>" required><br><br>
                
                <label>Director:</label>
                <input type="text" name="director" value="<?php echo $row['Director']; ?>" required><br><br>
                
                <label>Cast:</label>
                <input type="text" name="cast" value="<?php echo $row['Cast']; ?>" required><br><br>
                
                <label>Additional:</label>
                <textarea name="additional"><?php echo $row['Additional']; ?></textarea><br><br>
                
                <input type="submit" value="Update">
            </form>
    </fieldset>
    <a href="adminMovieManagement.php">Go Back</a>
</body>
</html>

<?php
// Close the database connection
$con->close();
?>
