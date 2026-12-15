<?php

    include "../conn.php";

    $id = $_POST['id'];
    $role = $_POST['role'];

    $sql = "UPDATE `tb_user` SET `role` ='$role' WHERE `user_id` ='$id'";
    $query = $conn->query($sql);

    header("location:../admin_u.php");

?>