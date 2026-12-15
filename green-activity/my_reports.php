<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];

$sql = "SELECT reports.*, activities.title
        FROM reports
        JOIN activities ON reports.activity_id = activities.id
        WHERE reports.user_id = $user_id
        ORDER BY reports.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานของฉัน</title>
</head>
<body>

    <?php include "menu_member.php"; ?>

    <h1>รายงานของฉัน</h1>

    <a href="activity_list.php">เลือกกิจกรรมเพื่อเพิ่มรายงาน</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ชื่อกิจกรรม</th>
            <th>วันที่ทำกิจกรรม</th>
            <th>ผลการทำกิจกรรม</th>
            <th>จัดการ</th>
        </tr>

        <?php while ($report = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $report["title"]; ?></td>
                <td><?php echo $report["report_date"]; ?></td>
                <td><?php echo $report["detail"]; ?></td>
                <td>
                    <a href="report_edit.php?id=<?php echo $report["id"]; ?>">
                        แก้ไข
                    </a>

                    <form action="report_delete.php" method="post"
                        style="display:inline;">
                        <input type="hidden" name="id"
                            value="<?php echo $report["id"]; ?>">

                        <button type="submit"
                                onclick="return confirm('ต้องการลบรายงานนี้หรือไม่?');">
                            ลบ
                        </button>
                    </form>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>