<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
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
    <title>จัดการกิจกรรม</title>
</head>
<body>

    <?php include "menu_admin.php"; ?>

    <h1>จัดการกิจกรรม</h1>

    <a href="activity_add.php">สร้างกิจกรรม</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>รหัส</th>
            <th>ชื่อกิจกรรม</th>
            <th>รายละเอียด</th>
            <th>วันที่เริ่ม</th>
            <th>วันที่สิ้นสุด</th>
            <th>จัดการ</th>
        </tr>

        <?php while ($activity = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $activity["id"]; ?></td>
                <td><?php echo $activity["title"]; ?></td>
                <td><?php echo $activity["detail"]; ?></td>
                <td><?php echo $activity["start_date"]; ?></td>
                <td><?php echo $activity["end_date"]; ?></td>
                <td>
                    <a href="activity_edit.php?id=<?php echo $activity["id"]; ?>">
                        แก้ไข
                    </a>

                    <form action="activity_delete.php" method="post"
                        style="display:inline;">
                        <input type="hidden" name="id"
                            value="<?php echo $activity["id"]; ?>">

                        <button type="submit"
                                onclick="return confirm('ต้องการลบกิจกรรมนี้หรือไม่?');">
                            ลบ
                        </button>
                    </form>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>