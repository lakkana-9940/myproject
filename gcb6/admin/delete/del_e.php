<?php

    include "../conn.php";

    $id = $_GET['id'];

    $sql = "DELETE FROM `tb_elect` WHERE `elect_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_e.php");

?>