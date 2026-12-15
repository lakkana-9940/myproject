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
<?php
    $id = $_GET['id'];
?>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="main p-3 shadow" style="max-width: 600px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">รหัสผ่านใหม่</h1>
            <h3 class="text-secondary text-center">กรูณากรอกรหัสผ่านใหม่</h3>

            <form action="../conn/repassword.php" method="post" onsubmit="return ck()">

                <label for="" class="form-label mt-3">รหัสผ่านใหม่ <span class="text-danger">*</span></label>
                <input type="password" name="password" id="1" class="form-control" placeholder="new password" required>

                <label for="" class="form-label mt-3">ยืนยันรหัสผ่าน <span class="text-danger">*</span></label>
                <input type="password" name="" id="2" class="form-control" placeholder="confirm password" required>

                <input type="hidden" name="id" value="<?php echo $id ?>">
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="login.php" class="text-dark">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
        <script>
        function ck(){
            if($('#1').val() == $('#2').val()){
                return true;
            }
            alert('รหัสผ่านไม่ตรงกัน')ว
            return false;
        }
    </script>
</body>
</html>