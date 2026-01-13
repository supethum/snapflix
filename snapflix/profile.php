<?php
ob_start();

include_once 'header.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM user WHERE user_id = '$user_id'";
$result = mysqli_query($con, $query);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: index.php?");
        exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['delete_profile'])) {
        // Delete user from database
        $delete_query = "DELETE FROM user WHERE user_id = '$user_id'";
        mysqli_query($con, $delete_query);
        
        // End the session and redirect to login
        session_destroy();
        header("Location: index.php?message=Profile deleted successfully!");
        exit();
    }

    $new_name = $_POST['name'];
    $new_dob = $_POST['dob'];
    $new_email = $_POST['email'];

    //copied code from the w3 school
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
        $profile_picture = $_FILES['profile_picture']['name'];
    } else {
        $profile_picture = $user['profile_picture'];
    }

    $update_query = "UPDATE user SET user_name = '$new_name', user_dob = '$new_dob', user_email = '$new_email', profile_picture = '$profile_picture' WHERE user_id = '$user_id'";
    mysqli_query($con, $update_query);

    $result = mysqli_query($con, $query);
    $user = mysqli_fetch_assoc($result);

    $success_message = "Profile updated successfully!";  
}
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="css/profile.css">
    <script src="js/profile.js" defer></script>
</head>
<div id="user">
<body>

<div class="pro-container">
    <section>
        <div class="title">
            <h2>Your Profile</h2>
        </div>

        <div class="btn">
            <form action="" method="POST" onsubmit="return confirmLogout();">
                <button type="submit" name="logout" class="logout-button">Logout</button>
            </form>

            <form action="" method="POST" onsubmit="return confirmDelete();">
                <button type="submit" name="delete_profile" class="delete-button">Delete Profile</button>
            </form>
        </div>
    </section>
    <?php if (isset($success_message)) { echo "<script>alert('$success_message');</script>"; } ?>

    <img id="picture" src="<?php echo !empty($user['profile_picture']) ? 'uploads/' . $user['profile_picture'] : 'src\icon.jpg'; ?>" alt="Profile Picture">
    
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo $user['user_name']; ?>" required>

        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" value="<?php echo $user['user_dob']; ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $user['user_email']; ?>" required>

        <label for="profile_picture">Profile Picture</label>
        <input type="file" id="profile_picture" name="profile_picture" accept="image/*">

        <button type="submit">Update Profile</button>
    </form>

</div>

</body>
</div>
</html>
<?php
include_once 'footer.php';
?>