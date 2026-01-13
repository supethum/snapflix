<?php
require 'config.php';

$id = $name = $email = $password = $contact_no = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $name = isset($_GET['name']) ? $_GET['name'] : '';
    $email = isset($_GET['email']) ? $_GET['email'] : '';
    $password = isset($_GET['password']) ? $_GET['password'] : '';
    $contact_no = isset($_GET['contact_no']) ? $_GET['contact_no'] : '';

    if (isset($_POST['update'])) {
        // Retrieve new values from the form
        $new_name = $_POST['name'];
        $new_email = $_POST['email'];
        $new_password = $_POST['password'];
        $new_contact_no = $_POST['contact_no'];

        // Update query to modify the record in the database
        $sql = "UPDATE admin_details SET name='$new_name', email='$new_email', password='$new_password', contact_no='$new_contact_no' WHERE id='$id'";

        if ($con->query($sql) === TRUE) {
            echo "Record updated successfully";
            header("Location: admin_user_management.php");
            exit();
        } else {
            echo "Error updating record: " . $con->error;
        }
    }
} else {
    echo "No record found";
}
?>

<!DOCTYPE html>
<html>
<head>
   <title>Update Admin Details</title>
   <link rel="stylesheet" href="css/adminUpdate1.css">
</head>
<body>
    <?php
        include_once 'adminMenuBar.html';
    ?>
    <h2>Update Admin Details</h2>
    <div class = "updateForm">
    <form class="form2" onsubmit="return confirmUpdate();" method="POST">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($password); ?>" required><br><br>

        <label for="contact_no">Contact No:</label>
        <input type="text" name="contact_no" value="<?php echo htmlspecialchars($contact_no); ?>" required><br><br>

        <input type="submit" name="update" value="Update">
    </form>
    </div>
</body>
</html>

<?php
$con->close();
?>
