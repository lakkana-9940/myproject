<?php

    session_start();
    include "conn.php";

    $id = $_SESSION['id'];
    $username = $_SESSION['name'];
    $tree = $_POST['tree'];

    $part = "../imd/";
    $name = $_FILES['img']['name'];
    $tm = $_FILES['img']['tmp_name'];
    $newname = "donate_" .rand(0000,9999) . "_" . $name;
    $tmp = $part . basename($newname);
    move_uploaded_file($tm,$tmp);

    $sql = "INSERT INTO `tb_donate` (`user_id`, `username`, `tree_count`, `status`, `donate_at`, `img`) 
    VALUES ('$id', '$username', '$tree', 'รอการตรวจสอบสลิป', current_timestamp(), '$newname');";
    $query = $conn->query($sql);

    header("location:../user/donate.php?success=1");
    
    $_SESSION['paye'] ='รับข้อมูลการโดเนทของคุณแล้ว! โปรดรอเจ้าหน้าที่ตรวจสอบข้อมูล 🌳';

?>