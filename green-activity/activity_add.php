<?php
session_start();

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สร้างกิจกรรม</title>
</head>
<body>

    <?php include "menu_admin.php"; ?>

    <h1>สร้างกิจกรรม</h1>

    <form action="activity_save.php" method="post">

        <label>ชื่อกิจกรรม</label><br>
        <input type="text" name="title" required>
        <br><br>

        <label>รายละเอียด</label><br>
        <textarea name="detail" rows="5" cols="40" required></textarea>
        <br><br>

        <label>วันที่เริ่ม</label><br>
        <input type="date" name="start_date" required>
        <br><br>

        <label>วันที่สิ้นสุด</label><br>
        <input type="date" name="end_date" required>
        <br><br>

        <button type="submit">บันทึกกิจกรรม</button>
        <a href="activities.php">ยกเลิก</a>

    </form>

</body>
</html>