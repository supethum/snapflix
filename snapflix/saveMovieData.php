<?php

require 'config.php';

$name = $_POST['mName'];
$genre = $_POST['mGenre'];
$language = $_POST['mLanguage'];
$watchtime = $_POST['mTime'];
$year = $_POST['mYear'];
$director = $_POST['mDirector'];
$cast = $_POST['mCast'];
$additional = $_POST['mAdditional'];
$image = $_POST['mImage'];
$theme = $_POST['mTheme'];
$theater = $_POST['mTheater'];
$showtime = $_POST['mShowTime'];
$image = $_POST['mImage'];

$sql = "INSERT INTO moviemanagement values ('','$name','$genre','$language','$watchtime','$year','$director','$cast','$additional','$theme','$theater','$showtime','$image')";

if ($con -> query ($sql))
{
    echo "<script>
            alert('Movie Insert successfully!');
            window.location.href = 'adminMovieManagement.php';  // Redirect to admin page
            </script>";
}
else{
    echo "Error".$con -> error;
}

$con -> close(); //close the connection

?>