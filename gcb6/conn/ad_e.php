<?php

    session_start();
    include "conn.php";

    $id = $_SESSION['id'];
    $username = $_SESSION['name'];
    $address = $_SESSION['address'];
    $phone = $_SESSION['phone'];
    $type = $_POST['type'];
    $name_bank = $_POST['name_bank'];
    $bank = $_POST['bank'];
    $kg = intval($_POST['kg']);

    if($type == 'เครื่องใช้ไฟฟ้า'){
        $sum = $kg*40;
    } else if ($type == 'อุปกรณ์สื่อสารขนาดเล็ก'){
        $sum = $kg*50;
    }else if ($type == 'แบตเตอรี่'){
        $sum = $kg*30;
    } else {
        $sum = 0;
    }

    if(isset($_POST['cal'])){
        header("location:../user/sell.php?sum=$sum & kg=$kg#sell");
        exit();
    }

    if(isset($_POST['con'])){

    $part = "../ime/";
    $name = $_FILES['img']['name'];
    $tm = $_FILES['img']['tmp_name'];
    $newname = "slipelect_" . rand(0000,9999) . "_" . $name;
    $tmp = $part . basename($newname);
    move_uploaded_file($tm,$tmp);

    $sql = "INSERT INTO `tb_elect` (`user_id`, `username`, `type`, `status`, `sell_at`, `kg`, `address`, `bank_name`, `bank`, `img`, `slip`) 
    VALUES ('$id', '$username', '$type', 'รออนุมัติ', current_timestamp(), '$kg', '$address', '$name_bank', '$bank', '$newname', '')";
    $query = $conn->query($sql);

    $_SESSION['paye'] ='รับข้อมูลการขายของคุณแล้ว! โปรดรอเจ้าหน้าที่ตรวจสอบข้อมูล 🛒';

    header("location:../user/sell.php?success=1#sell");

    }
?>