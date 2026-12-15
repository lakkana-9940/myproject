<?php
require_once "connect.php";

$fullname = $_POST["fullname"];
$email = $_POST["email"];
$password = $_POST["password"];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
        (fullname, email, password, role, status)
        VALUES
        ('$fullname', '$email', '$hashed_password', 'member', 'active')";

if (mysqli_query($conn, $sql)) {
    echo "สมัครสมาชิกสำเร็จ";
    echo "<br><a href='index.php'>กลับหน้าหลัก</a>";
} else {
    echo "บันทึกข้อมูลไม่สำเร็จ";
    echo "<br><a href='register.php'>กลับไปสมัคร</a>";
}

?>