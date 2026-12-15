<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$id = (int) $_POST["id"];
$user_id = (int) $_SESSION["user_id"];

$sql = "DELETE FROM reports
        WHERE id = $id AND user_id = $user_id";

if (mysqli_query($conn, $sql)) {
    header("Location: my_reports.php");
    exit;
} else {
    echo "ลบไม่สำเร็จ";
}