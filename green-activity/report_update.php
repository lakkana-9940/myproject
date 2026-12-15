<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$id = (int) $_POST["id"];
$user_id = (int) $_SESSION["user_id"];
$report_date = $_POST["report_date"];
$detail = $_POST["detail"];

$sql = "UPDATE reports
        SET report_date = '$report_date', detail = '$detail'
        WHERE id = $id AND user_id = $user_id";

if (mysqli_query($conn, $sql)) {
    header("Location: my_reports.php");
    exit;
} else {
    echo "แก้ไขไม่สำเร็จ";
}