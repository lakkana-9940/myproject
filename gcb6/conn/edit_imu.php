<?php

    include "conn.php";

    $id = $_POST['id'];
    
    $part = "../imu/";
    $name = $_FILES['img']['name'];
    $tm = $_FILES['img']['tmp_name'];
    $newname = "profile_user" .rand(0000,9999) . "_" . $name;
    $tmp = $part . basename($newname);
    move_uploaded_file($tm,$tmp);

    $sql = "UPDATE `tb_user` SET `img`='$newname' WHERE `user_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../user/profile.php");
    
?>