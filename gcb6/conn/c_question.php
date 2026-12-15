<?php

    session_start();
    include "conn.php";

    $id = $_POST['id'];
    $answer = $_POST['answer'];

    $sql = "SELECT * FROM `tb_user` WHERE `answer` ='$answer' AND `user_id` ='$id'";
    $query = $conn->query($sql);

    if($query->num_rows > 0){
    $row = $query->fetch_assoc();
    
    header("location:../login/repassword.php?id=$id");

} else {
    header("location:../login/c_question.php?error=1");
}

?>