<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM admin_details WHERE id='$id'";

    if ($con->query($sql) === TRUE) {
        echo "Record deleted successfully";
        header("Location: admin_user_management.php");
        exit();
    } else {
        echo "Error deleting record: " . $con->error;
    }
} else {
    echo "No record ID provided.";
    header("Location: admin_user_management.php");
    exit();
}

$con->close();
?>
