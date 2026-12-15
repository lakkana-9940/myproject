<?php

    include "../conn.php";

    $id = $_GET['id'];

    $sql = "DELETE FROM `tb_donate` WHERE `donate_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_d.php");

?>