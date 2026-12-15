<?php
session_start();
require_once "connect.php";

if (($_SESSION["role"] ?? "") != "admin") {
    header("Location: login.php");
    exit;
}

// $search = $_GET["search"] ?? "";

// $sql = "SELECT * FROM users
//         WHERE role = 'member'
//         AND (fullname LIKE '%$search%' OR email LIKE '%$search%')
//         ORDER BY id DESC";

// $result = mysqli_query($conn, $sql);
$sql = "SELECT * FROM users
        WHERE role = 'member'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสมาชิก</title>
</head>
<body>

    <?php include "menu_admin.php"; ?>

    <h1>จัดการสมาชิก</h1>

    <!-- <form action="users.php" method="get">
        <input type="text" name="search"
               placeholder="ค้นหาชื่อหรืออีเมล">
        <button type="submit">ค้นหา</button>
        <a href="users.php">แสดงทั้งหมด</a>
    </form> -->

    <br>

    <table border="1" cellpadding="8">
        <tr>
            <th>รหัส</th>
            <th>ชื่อ–นามสกุล</th>
            <th>อีเมล</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
        </tr>

        <?php while ($user = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $user["id"]; ?></td>
                <td><?php echo $user["fullname"]; ?></td>
                <td><?php echo $user["email"]; ?></td>
                <td>
                    <?php
                    echo $user["status"] == "active"
                        ? "ใช้งานได้"
                        : "ถูกระงับ";
                    ?>
                </td>
                <td>
                    <form action="user_status.php" method="post">
                        <input type="hidden" name="id"
                               value="<?php echo $user["id"]; ?>">

                        <?php if ($user["status"] == "active") { ?>
                            <button name="status" value="suspended">
                                ระงับสิทธิ์
                            </button>
                        <?php } else { ?>
                            <button name="status" value="active">
                                คืนสิทธิ์
                            </button>
                        <?php } ?>
                    </form>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>