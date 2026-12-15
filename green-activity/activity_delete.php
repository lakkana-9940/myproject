<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

$id = (int) $_POST["id"];

$sql = "SELECT id FROM reports WHERE activity_id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    exit("ลบไม่ได้ เพราะมีรายงานผลแล้ว
          <br><a href='activities.php'>กลับ</a>");
}

$sql = "DELETE FROM activities WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: activities.php");
    exit;
} else {
    echo "ลบไม่สำเร็จ";
}