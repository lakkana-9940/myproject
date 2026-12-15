<?php
session_start();
require_once "connect.php";

$email = $_POST["email"];
$password = $_POST["password"];

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user["password"])) {
    exit("อีเมลหรือรหัสผ่านไม่ถูกต้อง <a href='login.php'>ลองใหม่</a>");
}

if ($user["status"] != "active") {
    exit("บัญชีถูกระงับ <a href='login.php'>กลับ</a>");
}

$_SESSION["user_id"] = $user["id"];
$_SESSION["fullname"] = $user["fullname"];
$_SESSION["role"] = $user["role"];

if ($user["role"] == "admin") {
    header("Location: admin.php");
} else {
    header("Location: member.php");
}
exit;