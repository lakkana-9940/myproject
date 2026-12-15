<?php

    session_start();
    include "conn.php";

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];
    $question = $_POST['question'];
    $answer = $_POST['answer'];

    $part = "../imu/";
    $name = $_FILES['img']['name'];
    $tm = $_FILES['img']['tmp_name'];
    $newname = "profile_user" .rand(0000,9999) . "_" . $name;
    $tmp = $part . basename($newname);
    move_uploaded_file($tm,$tmp);

    $sql = "INSERT INTO `tb_user` (`username`, `password`, `fname`, `lname`, `email`, `phone`, `address`, `role`, `question`, `answer`, `create_at`, `img`) 
    VALUES ('$username', '$password', '$fname', '$lname', '$email', '$phone', '$address', '$role','$question','$answer',current_timestamp(), '$newname');";
    $query = $conn->query($sql);

    header("location:../login/login.php");
    
?>