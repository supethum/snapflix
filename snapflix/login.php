<?php
// Database connection
include_once 'config.php';

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check if the user is an admin
    $query = "SELECT id, password FROM admin_details WHERE name = '$username'";
    $result = $con->query($query);

    if ($result->num_rows > 0) {
        //check the password
        $row = $result->fetch_assoc();
        $admin_id = $row['id'];
        $admin_password = $row['password'];

        if ($password === $admin_password) {
            //start admin session
            session_start();
            $_SESSION['admin_id'] = $admin_id;
            echo "<script>
                alert('You have successfully logged in as an admin.');
                window.location.href = 'admin_dash.php';
              </script>";
            exit();
        } else {
            echo "<script>alert('Invalid admin password.');</script>";
        }
    } else {
        // Admin not found, check if the user is a normal user
        $query = "SELECT user_id, user_password FROM user WHERE user_name = '$username'";
        $result = $con->query($query);

        if ($result->num_rows > 0) {
            //check the password
            $row = $result->fetch_assoc();
            $user_id = $row['user_id'];
            $stored_password = $row['user_password'];

            if ($password === $stored_password) {
                // Correct user password, start user session
                session_start();
                $_SESSION['user_id'] = $user_id;
                echo "<script>
                    alert('You have successfully logged in!');
                    window.location.href = 'homePage.php';
                  </script>";
                exit();
            } else {
                echo "<script>alert('Invalid user password.');</script>";
            }
        } else {
            echo "<script>alert('User not found.');</script>";
        }
    }

    $result->close();
}

$con->close();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>SnapFlix</title>
        <link rel = "stylesheet" href = "css/login.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>

    <body>
        <div class="element"></div>
      <div>
      <div class="wrapper">
      <form  method="post" action="">
        <h1>Login</h1>
        <div class="input-box">
            <input type="text" placeholder="Username" name="username" required>
            <i class='bx bxs-user'></i>
        </div>
        <div class="input-box">
            <input type="password" placeholder="Password" name="password" required>
            <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="remember-forgot">
            <label><input type="checkbox">Remember me</label>
            <a href="reset.php">Forgot password?</a>
        </div>

        <button type="submit" class="btn">Login</button>

        <div class="register-link">
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>
      </form>

    </body>
</html>
    