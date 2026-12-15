<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

$id = (int) $_GET["id"];

$sql = "SELECT * FROM activities WHERE id = $id";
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
    <title>แก้ไขกิจกรรม</title>
</head>
<body>

    <?php include "menu_admin.php"; ?>

    <h1>แก้ไขกิจกรรม</h1>

    <form action="activity_update.php" method="post">

        <input type="hidden" name="id"
               value="<?php echo $activity["id"]; ?>">

        <label>ชื่อกิจกรรม</label><br>
        <input type="text" name="title"
               value="<?php echo htmlspecialchars($activity["title"]); ?>"
               required>
        <br><br>

        <label>รายละเอียด</label><br>
        <textarea name="detail" rows="5" cols="40" required><?php
            echo htmlspecialchars($activity["detail"]);
        ?></textarea>
        <br><br>

        <label>วันที่เริ่ม</label><br>
        <input type="date" name="start_date"
               value="<?php echo $activity["start_date"]; ?>" required>
        <br><br>

        <label>วันที่สิ้นสุด</label><br>
        <input type="date" name="end_date"
               value="<?php echo $activity["end_date"]; ?>" required>
        <br><br>

        <button type="submit">บันทึกการแก้ไข</button>
        <a href="activities.php">ยกเลิก</a>

    </form>

</body>
</html>