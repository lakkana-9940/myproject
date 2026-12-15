<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$id = (int) $_GET["id"];
$user_id = (int) $_SESSION["user_id"];

$sql = "SELECT * FROM reports
        WHERE id = $id AND user_id = $user_id";

$result = mysqli_query($conn, $sql);
$report = mysqli_fetch_assoc($result);

if (!$report) {
    exit("ไม่พบรายงาน");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขรายงาน</title>
</head>
<body>

    <?php include "menu_member.php"; ?>

    <h1>แก้ไขรายงาน</h1>

    <form action="report_update.php" method="post">

        <input type="hidden" name="id"
               value="<?php echo $report["id"]; ?>">

        <label>วันที่ทำกิจกรรม</label><br>
        <input type="date" name="report_date"
               value="<?php echo $report["report_date"]; ?>" required>
        <br><br>

        <label>ผลการทำกิจกรรม</label><br>
        <textarea name="detail" rows="5" cols="40" required><?php
            echo htmlspecialchars($report["detail"]);
        ?></textarea>
        <br><br>

        <button type="submit">บันทึกการแก้ไข</button>
        <a href="my_reports.php">ยกเลิก</a>

    </form>

</body>
</html>