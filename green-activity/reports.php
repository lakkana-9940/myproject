<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

$sql = "SELECT reports.*, activities.title, users.fullname
        FROM reports
        JOIN activities ON reports.activity_id = activities.id
        JOIN users ON reports.user_id = users.id
        ORDER BY reports.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานผลกิจกรรม</title>
</head>
<body>

    <?php include "menu_admin.php"; ?>

    <h1>รายงานผลกิจกรรมของสมาชิก</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>รหัสรายงาน</th>
            <th>ชื่อกิจกรรม</th>
            <th>ผู้รายงาน</th>
            <th>วันที่ทำกิจกรรม</th>
            <th>ผลการทำกิจกรรม</th>
        </tr>

        <?php while ($report = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $report["id"]; ?></td>
                <td><?php echo $report["title"]; ?></td>
                <td><?php echo $report["fullname"]; ?></td>
                <td><?php echo $report["report_date"]; ?></td>
                <td><?php echo $report["detail"]; ?></td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>