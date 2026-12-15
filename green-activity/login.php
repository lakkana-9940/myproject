<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ</title>
</head>
<body>

    <h1>เข้าสู่ระบบ</h1>

    <form action="login_check.php" method="post">
        <label>ชื่อผู้ใช้</label><br>
        <input type="text" name="email" required>
        <br><br>

        <label>รหัสผ่าน</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <p><a href="register.php">สมัครสมาชิก</a></p>

</body>
</html>