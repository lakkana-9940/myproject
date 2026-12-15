<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("../include/inc.php")?>
</head>

<style>
    .container {
        height: 100vh;
    }
</style>

<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="main p-3 shadow" style="max-width: 600px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">เข้าสู่ระบบ</h1>
            <h3 class="text-secondary text-center">กรูณาสมัครสมาชิกเพื่อเข้าสู่ระบบ</h3>

            <form action="../conn/login.php" method="post">

                <label for="" class="form-label mt-3">ชื่อผู้ใช้งาน <span class="text-danger">*</span></label>
                <input type="text" name="username" id="" class="form-control" placeholder="username" required>

                <label for="" class="form-label mt-3">รหัสผ่าน <span class="text-danger">*</span></label>
                <input type="password" name="password" id="" class="form-control" placeholder="password" required>

                <div class="d-flex justify-content-end w-100 mt-3">
                    <a href="c_user.php" class="text-danger">ลืมรหัสผ่าน</a>
                </div>

                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <a href="register.php">
                    <button type="button" class="btn btn-success mt-3 w-100">สมัครสมาชิก</button>
                </a>
                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="../user/index.php" class="text-dark">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>