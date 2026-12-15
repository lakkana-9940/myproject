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
        <div class="main p-3 shadow" style="max-width: 1000px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">สมัครสมาชิก</h1>
            <h3 class="text-secondary text-center">กรูณาสมัครสมาชิกเพื่อเข้าสู่ระบบ</h3>
            <form action="../conn/register.php" method="post" enctype="multipart/form-data" onsubmit="return ck()">
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label mt-3">ชื่อผู้ใช้งาน <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="" class="form-control" placeholder="username" required>
                        <div class="row">
                            <div class="col">
                                <label for="" class="form-label mt-3">รหัสผ่าน <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="1" class="form-control" placeholder="password" required>
                            </div>
                            <div class="col">
                                <label for="" class="form-label mt-3">ยืนยันรหัสผ่าน <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="2" class="form-control" placeholder="confirm password" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label for="" class="form-label mt-3">คำถาม <span class="text-danger">*</span><span class="text-secondary"> (สำหรับกู้คืนรหัสผาน)</span></label>
                                <select name="question" id="" class="form-select" >
                                    <option disabled selected>-โปรดเลือกคำถาม-</option>
                                    <option value="ชื่อสัตว์เลี้ยงตัวแรกของคุณ">ชื่อสัตว์เลี้ยงตัวแรกของคุณ</option>
                                    <option value="ชื่อเพลงที่คุณชอบ">ชื่อเพลงที่คุณชอบ</option>
                                    <option value="ชื่อโรงเรียนมัธยมของคุณ">ชื่อโรงเรียนมัธยมของคุณ</option>
                                </select>
                            </div>
                            <div class="col">
                                <label for="" class="form-label mt-3">คำตอบ <span class="text-danger">*</span></label>
                                <input type="text" name="answer" id=""  class="form-control" placeholder="answer" required>
                            </div>
                        </div>
                         <label for="" class="form-label mt-3">ประเภท <span class="text-danger">*</span></label>
                                <select name="role" id="" class="form-select" >
                                    <option value="user" selected>ผู้ใช้งานทั่วไป</option>
                                    <option value="gov">gov</option>
                                </select>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                <label for="" class="form-label mt-3">ชื่อจริง <span class="text-danger">*</span></label>
                                <input type="text" name="fname" id="" class="form-control" placeholder="firstname" required>
                            </div>
                            <div class="col">
                                <label for="" class="form-label mt-3">นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" name="lname" id="" class="form-control" placeholder="surname" required>
                            </div>
                        </div>
                        <label for="" class="form-label mt-3">ที่อยู่ <span class="text-danger">*</span></label>
                        <input type="text" name="address" id="" class="form-control" placeholder="address"  required>
                        <div class="row">
                            <div class="col">
                                <label for="" class="form-label mt-3">อีเมล <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="" class="form-control" placeholder="email" required>
                            </div>
                            <div class="col">
                                <label for="" class="form-label mt-3">เบอร์มือถือ <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" id="" oninput="this.value=this.value.replace(/[^0-9]/g, '')" class="form-control" minlength="10"  maxlength="10" placeholder="phone number" required>
                            </div>
                            <label for="" class="form-label mt-3">รูปภาพ <span class="text-danger">*</span></label>
                            <input type="file" name="img" id="" class="form-control"required>
                        </div>
                    </div>
                </div>
              
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>
                <a href="login.php">
                    <button type="button" class="btn btn-success mt-3 w-100">เข้าสู่ระบบ</button>
                </a>
                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="../user/index.php" class="text-dark">ย้อนกลับ</a>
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