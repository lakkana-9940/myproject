<?php

    include "../conn.php";

    $id = $_GET['id'];
    $role = 'dis';

    $sql = "UPDATE `tb_user` SET `role` ='$role' WHERE `user_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_u.php");

?>