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
    <title>หน้าแอดมิน</title>
</head>
<body>

    <?php include "menu_admin.php"; ?>

    <h1>หน้าแอดมิน</h1>
    <p>ยินดีต้อนรับ <?php echo $_SESSION["fullname"]; ?></p>

</body>
</html>