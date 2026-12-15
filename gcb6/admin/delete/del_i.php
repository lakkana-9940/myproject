<?php

    include "../conn.php";

    $id = $_GET['id'];

    $sql = "DELETE FROM `tb_information` WHERE `information_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_i.php");

?>