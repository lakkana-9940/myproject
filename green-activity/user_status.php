<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

$id = (int) $_POST["id"];
$status = $_POST["status"];

if ($status != "active" && $status != "suspended") {
    exit("สถานะไม่ถูกต้อง");
}

$sql = "UPDATE users SET status = '$status'
        WHERE id = $id AND role = 'member'";

mysqli_query($conn, $sql);

header("Location: users.php");
exit;