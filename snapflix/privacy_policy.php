<?php
include_once 'header.php';
include 'config.php';
$sql = "SELECT section_title, section_content FROM privacy_policy";
$result = $con->query($sql);
?>


<!DOCTYPE html>
<html>
    <head>
        <title>Privacy Policy</title>
        <link rel="stylesheet" href="css\privacy_policy.css">
    </head>
    <body>
        <header>
            <h1>Privacy Policy</h1>
        </header>
        <section id="content">
            <?php
            if ($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<h2>".$row['section_title']."</h2>";
                    echo "<p>".$row['section_content']."</p>";
                }
            }
            else{
                echo"<p>No policy details found.</p>";
            }
            $con->close();
            ?>
        </section>
    </body>
</html>
<?php
include_once 'footer.php';
?>