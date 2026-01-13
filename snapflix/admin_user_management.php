
<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin User Management</title>
        <link rel="stylesheet" href="css\admin_user_management.css">
        <script src="js\admin_user_management.js" defer></script>

    </head>
    <body>
        <?php
            include_once 'adminMenuBar.php';
        ?>
        <fieldset>
        <h1>Admin Manager</h1>
            <form id="adminForm" method = "post" action = "saveAdminData.php">  <!--create data sent method & location-->
                <input type="text" id="adminName" placeholder="Admin Name" name = "aName" >
                <input type="text" id="email" placeholder="Enter Email" name = "aEmail" >
                <select id="authority" name="aAuthority">
                    <option value="">Select One</option>
                    <option value="User Management">User Management</option>
                    <option value="Content Management">Content Management</option>
                    <option value="Security and Privacy Management">Security and Privacy Management</option>
                    <option value="Financial Authority">Financial Authority</option>
                    <option value="Technical Management">Technical Management</option>
                </select>
                <input type="text" id="password" placeholder="Password" name = "aPassword" >
                <div id="error_message_password"></div>

                <input type="text" id="contactNo" placeholder="Contact Number" name = "aContact" >
                <div id="error_message_contact"></div>

                <input type="file" id="adminImage" accept="image/*" name = "aImage" > 
        
                <input type = "submit" value="Add Member">
                <input type = "reset">
            </form>
            <div id="error_message"></div>
            
        </fieldset>
        <div class="adminData">
            <table border="1">
            <tr>    
            <th>ID</th>
                <th class="col1">Name</th>
                <th class="col1">Email</th>
                <th class="col1">Password</th>
                <th class="col1">Authority</th>
                <th class="col1">Contact No</th>
                <th class="col1">Profile Photo</th>
                <th class="col1">Edit</th>
                <th class="col1">Delete</th>                
            </tr>
                <?php

                require 'config.php';
                    $sql="select * from admin_details";
                    $result=$con->query($sql);

                    if($result->num_rows>0){
                        while($row=$result->fetch_assoc())
                        {
                            echo"<tr><td>".$row["id"]."</td><td>".$row["name"]."</td><td>".$row["email"]."</td><td>".$row["password"]."</td><td>".$row["authority"]."</td><td>".$row["contact_no"]."</td><td>".$row["profile_photo"]."</td>";
                            echo "<td><a href='adminUserUpdate.php? id=$row[id] &name=$row[name] &email=$row[email] &password=$row[password] &contact_no=$row[contact_no] &profile_photo=$row[profile_photo]'>Update</a></td>";
                            echo "<td><a href='adminUserDelete.php ? id=$row[id]'>Delete</a></td></tr>";   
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