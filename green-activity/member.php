<?php
session_start();

if (($_SESSION["role"] ?? "") != "member") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้าสมาชิก</title>
</head>
<body>

    <?php include "menu_member.php"; ?>

    <h1>หน้าสมาชิก</h1>
    <p>ยินดีต้อนรับ <?php echo $_SESSION["fullname"]; ?></p>

</body>
</html>