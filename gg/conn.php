<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gg"; // เปลี่ยนเป็นชื่อฐานข้อมูลของคุณ

// เชื่อมต่อ MySQLi
$conn = mysqli_connect($host, $user, $pass, $dbname);
?>