<?php

    include "../conn.php";

    $id = $_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE `tb_donate` SET `status` ='$status' WHERE `donate_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_d.php");

?>