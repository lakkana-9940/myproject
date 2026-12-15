<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "green_activity"
);

if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");