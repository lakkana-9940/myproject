<?php

    include "../conn.php";

    $id = $_POST['id'];
    
    $part = "paye/";
    $name = $_FILES['img']['name'];
    $tm = $_FILES['img']['tmp_name'];
    $newname = "paye_" .rand(0000,9999) . "_" . $name;
    $tmp = $part . basename($newname);
    move_uploaded_file($tm,$tmp);

    $sql = "UPDATE `tb_elect` SET `slip`='$newname' WHERE `elect_id` ='$id'";
    $query = $conn->query($sql);
    
    header("location:../admin_e.php");
    
?>