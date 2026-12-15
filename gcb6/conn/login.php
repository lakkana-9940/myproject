<?php

    session_start();
    include "conn.php";

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM `tb_user` WHERE `username` ='$username' AND `password` ='$password'";
    $query = $conn->query($sql);

    if($query->num_rows > 0){
    $row = $query->fetch_assoc();

    $_SESSION['id'] = $row['user_id'];
    $_SESSION['name'] = $row['username'];
    $_SESSION['address'] = $row['address'];
    $_SESSION['phone'] = $row['phone'];
    $_SESSION['role'] = $row['role'];
    $_SESSION['login'] = true;  
    header("location:../user/index.php");

} else {
    header("location:../login/login.php?error=1");
}

?>