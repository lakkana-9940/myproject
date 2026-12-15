<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

$title = $_POST["title"];
$detail = $_POST["detail"];
$start_date = $_POST["start_date"];
$end_date = $_POST["end_date"];

$sql = "INSERT INTO activities
        (title, detail, start_date, end_date)
        VALUES
        ('$title', '$detail', '$start_date', '$end_date')";

if (mysqli_query($conn, $sql)) {
    header("Location: activities.php");
    exit;
} else {
    echo "บันทึกไม่สำเร็จ";
}