<?php
include 'conn.php';

$email = $_POST['email'];
$password = $_POST['pass'];
$sql = "INSERT INTO user (id,email,pass)VALUES (NULL, '$email', '$password')";
$query = mysqli_query($conn, $sql);
if ($query) {
    header("location:./user/login.php");
}

?>