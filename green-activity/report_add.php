<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$activity_id = (int) $_GET["activity_id"];

$sql = "SELECT * FROM activities WHERE id = $activity_id";
$result = mysqli_query($conn, $sql);
$activity = mysqli_fetch_assoc($result);

if (!$activity) {
    exit("ไม่พบกิจกรรม");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานผลกิจกรรม</title>
</head>
<body>

    <?php include "menu_member.php"; ?>

    <h1>รายงานผลกิจกรรม</h1>
    <h2><?php echo $activity["title"]; ?></h2>

    <form action="report_save.php" method="post">

        <input type="hidden" name="activity_id"
               value="<?php echo $activity["id"]; ?>">

        <label>วันที่ทำกิจกรรม</label><br>
        <input type="date" name="report_date" required>
        <br><br>

        <label>ผลการทำกิจกรรม</label><br>
        <textarea name="detail" rows="5" cols="40" required></textarea>
        <br><br>

        <button type="submit">บันทึกรายงาน</button>
        <a href="activity_list.php">ยกเลิก</a>

    </form>

</body>
</html>