<?php

    include "conn.php";

    $id = $_POST['id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];

    $sql = "UPDATE `tb_user` SET `fname`='$fname',`lname`='$lname',`email`='$email',`phone`='$phone',
    `address`='$address',`role`='$role' WHERE `user_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../user/profile.php");
    
?>