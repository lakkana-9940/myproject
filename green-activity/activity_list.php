<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM activities ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>กิจกรรมทั้งหมด</title>
</head>
<body>

    <?php include "menu_member.php"; ?>

    <h1>กิจกรรมทั้งหมด</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>ชื่อกิจกรรม</th>
            <th>รายละเอียด</th>
            <th>วันที่เริ่ม</th>
            <th>วันที่สิ้นสุด</th>
            <th>รายงานผล</th>
        </tr>

        <?php while ($activity = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $activity["title"]; ?></td>
                <td><?php echo $activity["detail"]; ?></td>
                <td><?php echo $activity["start_date"]; ?></td>
                <td><?php echo $activity["end_date"]; ?></td>
                <td>
                    <a href="report_add.php?activity_id=<?php echo $activity["id"]; ?>">
                        เพิ่มรายงาน
                    </a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>