<?php

    include "../conn.php";

    $title = $_POST['title'];
    $content = $_POST['content'];
    $pub_at = $_POST['pub_at'];
    $exp_at = $_POST['exp_at'];

    $part = "../../imf/";
    $name = $_FILES['img']['name'];
    $tm = $_FILES['img']['tmp_name'];
    $newname = "infor" .rand(0000,9999) . "_" . $name;
    $tmp = $part . basename($newname);
    move_uploaded_file($tm,$tmp);

    $sql = "INSERT INTO `tb_information` (`title`, `content`, `pub_at`, `exp_at`, `status`, `img`) 
    VALUES ('$title', '$content', '$pub_at', '$exp_at', 'ฉบับร่าง', '$newname')";
    $query = $conn->query($sql);

    header("location:../admin_i.php");
    
?>