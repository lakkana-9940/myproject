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
            <h1 class="text-success text-center">ลืมรหัสผ่าน</h1>
            <h3 class="text-secondary text-center">กรอกข้อมูลเพื่อค้นหาบัญชี</h3>
            <form action="../conn/c_user.php" method="post">
                <label for="" class="form-label mt-3">username <span class="text-danger">*</span></label>
                <input type="text" name="username" id="" class="form-control" placeholder="username" required>
                <label for="" class="form-label mt-3">phone` <span class="text-danger">*</span></label>
                 <input type="tel" name="phone" id="" oninput="this.value=this.value.replace(/[^0-9]/g, '')" minlength="10" maxlength="10" class="form-control" placeholder="confirm password" required>
                <div class="d-flex justify-content-end w-100 mt-3">
                </div>
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="login.php" class="text-dark">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>