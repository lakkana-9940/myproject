<?php

    session_start();
    include "conn.php";

    $username = $_POST['username'];
    $phone = $_POST['phone'];

    $sql = "SELECT * FROM `tb_user` WHERE `username` ='$username' AND `phone` ='$phone'";
    $query = $conn->query($sql);

    if($query->num_rows > 0){
    $row = $query->fetch_assoc();

    $id = $row['user_id'];
    header("location:../login/c_question.php?id=$id");

} else {
    header("location:../login/c_user.php?error=1");
}

?>