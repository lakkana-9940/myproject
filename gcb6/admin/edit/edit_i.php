<?php

    include "../conn.php";

    $id = $_POST['id'];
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

    $sql = "UPDATE `tb_information` SET `title`='$title',`content`='$content',`pub_at`='$pub_at',`exp_at`='$exp_at',
    `img`='$newname' WHERE `information_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_i.php");
    
?>