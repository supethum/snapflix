<?php
include_once'config.php';
?>

<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Movie Management</title>
        <link rel = "stylesheet" href = "css\adminMovie.css">
    </head>
    <body>
        <?php
            include_once 'adminMenuBar.php';
        ?>
        <fieldset>
        <h1>Movie Management</h1>
            <form id="adminForm" method = "post" action = "saveMovieData.php">  <!--create data sent method & location-->
                <input type="text" id="movieName" placeholder="Movie Name" name = "mName" required>
                <select id="genreDropdown" name = "mGenre">
                    <option value="">Select Movie genere</option>
                    <option value="Action">Action</option>
                    <option value="Advanture">Advanture</option>
                    <option value="Animation">Animation</option>
                    <option value="Comedy">Comedy</option>
                    <option value="Crime">Crime</option>
                    <option value="Drama">Drama</option>
                    <option value="History">History</option>
                </select>
                <select id="languageDropdown" name = "mLanguage">
                    <option value="">Select Movie Language</option>
                    <option value="Sinhala">Sinhala</option>
                    <option value="English">English</option>
                    <option value="Tamil">Tamil</option>
                    <option value="Hindi">Hindi</option>
                </select>
                <input type="text" id="watchTime" placeholder="Watch Time" name = "mTime">
                <input type="date" id="releaseYear" placeholder="Release Year" name = "mYear">
                <input type="text" id="director" placeholder="Director" name = "mDirector" >
                <textarea id="cast" placeholder="Cast" name = "mCast"></textarea>
                <textarea id="additionalDetails" placeholder="Additional Details" name = "mAdditional"></textarea>
                <input type="file" id="movieImage" accept="image/*" name = "mImage" required>

                <select id="themeDropdown" name = "mTheme">
                    <option value="">select theme</option>
                    <option value="NowShowing">Now Showing</option>
                    <option value="ComingSoon">Coming Soon</option>
                </select>
                
                <select id="theaterDropdown" name = "mTheater">
                    <option value="">Select theater</option>
                    <option value="theater 1">theater 1</option>
                    <option value="theater 2">theater 2</option>
                    <option value="theater 3">theater 3</option>
                </select>

                <select id="showtimeDropdown" name = "mShowTime">
                    <option value="">Select Thow Time</option>
                    <option value="9.30 - 12.00">9.30 - 12.00</option>
                    <option value="1.30 - 4.00">1.30 - 4.00</option>
                    <option value="5.30 - 8.00">5.30 - 8.00</option>
                </select><br>
        
                <input type = "submit" value = "Create">
                <input type = "reset">
            </form>
        </fieldset>

        <div class="movieData">
            <table  border="1">
            <tr>    
            <th>Movie ID</th>
                <th class="col1">Movie Name</th>
                <th class="col1">Genre</th>
                <th class="col1">Language</th>
                <th class="col1">Watch Time</th>
                <th class="col1">Year</th>
                <th class="col1">Director</th>
                <th class="col1">Cast</th>
                <th class="col1">Additional Data</th>
                <th class="col1">Theme</th>
                <th class="col1">Theater</th>
                <th class="col1">Show Time</th>
                <th class="col1">Image</th>
                <th class="col1">Edit</th>
                <th class="col1">Delete</th>                
            </tr>
                <?php
                    $sql="select * from moviemanagement";
                    $result=$con->query($sql);

                    if($result->num_rows>0){
                        while($row=$result->fetch_assoc())
                        {
                            echo"<tr><td>".$row["ID"]."</td><td>".$row["Name"]."</td><td>".$row["Genre"]."</td><td>".$row["Language"]."</td><td>".$row["WatchTime"]."</td><td>".$row["Year"]."</td><td>".$row["Director"]."</td><td class='truncate'>".$row["Cast"]."</td><td class='truncate'>".$row["Additional"]."</td><td>".$row["Theme"]."</td><td>".$row["Theater"]."</td><td>".$row["ShowTime"]."</td><td>".$row["Image"]."</td>";
                            echo "<td><a href='adminMovieUpdate.php? id=$row[ID] &name=$row[Name] &director=$row[Director] &cast=$row[Cast] &aditional=$row[Additional]'>Update</a></td>";
                            echo "<td><a href='adminMovieDeleteConfirmation.php ? id=$row[ID]'>Delete</a></td></tr>";   
                        }
                    }
                    else{
                        echo "Empty Rows";
                    }
                
                echo"</table>";

                mysqli_close($con);

                ?>
        </div>
    </body>
</html>