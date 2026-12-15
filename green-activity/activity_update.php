<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

$id = (int) $_POST["id"];
$title = $_POST["title"];
$detail = $_POST["detail"];
$start_date = $_POST["start_date"];
$end_date = $_POST["end_date"];

$sql = "UPDATE activities
        SET title = '$title',
            detail = '$detail',
            start_date = '$start_date',
            end_date = '$end_date'
        WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: activities.php");
    exit;
} else {
    echo "แก้ไขไม่สำเร็จ";
}