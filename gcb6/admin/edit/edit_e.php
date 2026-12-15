<?php

    include "../conn.php";

    $id = $_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE `tb_elect` SET `status` ='$status' WHERE `elect_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_e.php");

?>