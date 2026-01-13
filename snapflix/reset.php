<?php
require_once 'config.php'; // Include your database configuration

// Initialize variables
$email = '';
$username = '';
$new_password = '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];


    $sql = "SELECT user_name FROM user WHERE user_email = '$email'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);
        $username = $row['user_name'];


        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['new_password'])) {
            $username = $_POST['username'];
            $new_password = $_POST['new_password'];

            $update_sql = "UPDATE user SET user_password = '$new_password' WHERE user_email = '$email' AND user_name = '$username'";

            if (mysqli_query($con, $update_sql)) {
                echo "<script>
                    alert('Password updated successfully!');
                    window.location.href = 'login.php';
                </script>";
                exit();  
            } else {
                echo "<script>
                    alert('Failed to update password. Please check your username or try again.');
                    window.location.href = 'newpage.html';
                </script>";
            }
            
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="css/reset.css"> 
</head>
<body>
    <main>
        <h1>Reset Password</h1>

        <form method="POST" action="">
            <label for="email">Enter your email:</label>
            <input type="email" name="email" required>
            <button type="submit">Submit</button>
        </form>


        <?php if ($username): ?>
            <form method="POST" action="">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <label for="username">Username:</label>
                <input type="text" name="username" required>
                <label for="new_password">New Password:</label>
                <input type="password" name="new_password" required>
                <button type="submit">Reset Password</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>

<?php
$con->close();
?>
