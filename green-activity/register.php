<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก</title>
</head>
<body>

    <h1>สมัครสมาชิก</h1>

    <form action="register_save.php" method="post">

        <label>ชื่อ–นามสกุล</label><br>
        <input type="text" name="fullname" required>
        <br><br>

        <label>อีเมล</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>รหัสผ่าน</label><br>
        <input type="password" name="password"
               minlength="6" required>
        <br><br>

        <button type="submit">สมัครสมาชิก</button>

    </form>

    <p><a href="index.php">กลับหน้าหลัก</a></p>

</body>
</html>