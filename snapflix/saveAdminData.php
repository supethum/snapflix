<?php

require 'config.php';

$name = $_POST['aName'];
$email = $_POST['aEmail'];
$password = $_POST['aPassword'];
$authority = $_POST['aAuthority'];
$contact = $_POST['aContact'];
$image = $_POST['aImage'];

$sql = "INSERT INTO admin_details values ('', '$name', '$email', '$password', '$authority', '$contact', '$image')";

if ($con -> query ($sql))
{
    echo "Insert sucesseful <br> Go back to dashboard! ";
}
else{
    echo "Error".$con -> error;
}

$con -> close();
?>