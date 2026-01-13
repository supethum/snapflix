<?php
require 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $section_title = $_POST['section_title'];
    $section_content = $_POST['section_content'];

    $sql = "UPDATE privacy_policy SET section_title='$section_title', section_content = '$section_content' WHERE section_title ='$section_title'";
    
    if($con->query($sql) === TRUE){
        echo "<script>alert('Policy section updated successfully');</script>";
    }
    else{
        echo "Error: ". $sql ."<br>".$con->error;
    }

$con->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Privacy Policy</title>
    <link rel="stylesheet" href="css\input_policy1.css">
</head>
<body>
    <?php
            include_once 'adminMenuBar.php';
        ?>
    <header>
        <h1>Update Privacy Policy</h1>
    </header>
    <section id="form-section">
        <form action="" method="post">
            <label for="section_title">Select Section Title</label>
            <select id="section_title" name="section_title" required>
                <?php
                require 'config.php';
                $sql = "SELECT DISTINCT section_title FROM privacy_policy";
                $result = $con->query($sql);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $option = $row['section_title'];
                        echo "<option value='".$option."'>".$option."</option>";
                    }
                }
                else{
                    echo "<option value=''> No such section available </option>";
                }
                $con->close();
                ?>
            </select>
            <label for="section_content">Input Section Content:</label>
            <textarea id="section_content" name="section_content" rows="10" cols="50" required></textarea><br><br>
            <input type="submit" value="Update">
        </form>
    </section>
</body>
</html>