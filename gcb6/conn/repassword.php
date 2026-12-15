<?php

    session_start();
    include "conn.php";

    $id = $_POST['id'];
    $password = md5($_POST['password']);

    $sql = "UPDATE `tb_user` SET `password` ='$password' WHERE `user_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../login/login.php");

?>