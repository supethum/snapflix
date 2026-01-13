<?php
require 'config.php';

if(isset($_POST['register'])){

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $dob =$_POST['dob'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        echo "All fields are required.";
        exit;
    }

    if ($password !== $confirmPassword) {
        echo "Passwords does not match.";
        exit;
    }

    if (strlen($password) < 6) {
        echo "Password must be at least 6 characters.";
        exit;
    }

    $sql = "INSERT INTO user VALUES ('', '$username', '$email', '$dob', '$password', '')";

    if($con->query($sql)){
        header("Location: login.php");
        
    }
    }
    else{
        echo "Error".$con->error;
    }
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Movie Booking</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <div class="container">
        <h2>Create Your Account</h2>
        <form method="post" action="" id="signUpForm">
            <div class="form-content">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username">
                <span class="error" id="username-error"></span>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email">
                <span class="error" id="email-error"></span>

                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob">

                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create a password">
                <span class="error" id="password-error"></span>

                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password">
                <span class="error" id="confirmPassword-error"></span>
                
                <input type="submit" name="register" id="register" value="sign up">
                <p>Already have an account? <a href="login.php">Log In</a></p>
            </div>
        </form>
    </div>
    <script src="js/scripts_signup.js"></script>
</body>
</html>