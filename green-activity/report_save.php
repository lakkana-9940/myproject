<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$activity_id = (int) $_POST["activity_id"];
$user_id = (int) $_SESSION["user_id"];
$report_date = $_POST["report_date"];
$detail = $_POST["detail"];

$sql = "INSERT INTO reports
        (activity_id, user_id, report_date, detail)
        VALUES
        ($activity_id, $user_id, '$report_date', '$detail')";

if (mysqli_query($conn, $sql)) {
    header("Location: my_reports.php");
    exit;
} else {
    echo "บันทึกไม่สำเร็จ";
}