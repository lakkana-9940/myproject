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
        
    }
</style>
<?php
                        include "conn.php";
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM `tb_user` WHERE `user_id` ='$id'";
                        $query = $conn->query($sql);
                        $row = $query->fetch_assoc()
                    ?>
<body>
    <div class="container mt-5 mb-5 d-flex  justify-content-center align-items-center">
        <div class="main p-3 shadow" style="max-width: 1000px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">แก้ไขข้อมูลผู้ใช้</h1>
            <h3 class="text-white text-center">.</h3>
            <div class="d-flex justify-content-center">
                <img src="../imu/<?php echo $row['img']?>" class="rounded-circle" style="width:300px; height: 300px; object-fit: cover; aspect-ratio: 1/1;" alt="">
            </div>
            <form action="edit/edit_u.php" method="post">
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label mt-3">ชื่อผู้ใช้งาน <span class="text-danger">*</span></label>
                        <input type="text" name="username" value="<?php echo $row['username']?>" id="" class="form-control" disabled>
            
                        <label for="" class="form-label mt-3">ชื่อจริง <span class="text-danger">*</span></label>
                        <input type="text" name="fname" value="<?php echo $row['fname']?>" id="" class="form-control" placeholder="firstname" disabled>
                        
                        <label for="" class="form-label mt-3">นามสกุล <span class="text-danger">*</span></label>
                        <input type="text" name="lname" value="<?php echo $row['lname']?>" id="" class="form-control" placeholder="surname" disabled>
                        
                        <label for="" class="form-label mt-3">ที่อยู่ <span class="text-danger">*</span></label>
                        <input type="text" name="address" value="<?php echo $row['address']?>" id="" class="form-control" placeholder="address"  disabled>
                    </div>
                    <div class="col">
                        <label for="" class="form-label mt-3">อีเมล <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="<?php echo $row['email']?>" id="" class="form-control" placeholder="email" disabled>
                            
                        <label for="" class="form-label mt-3">เบอร์มือถือ <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" value="<?php echo $row['phone']?>" id="" oninput="this.value=this.value.replace(/[^0-9]/g, '')" class="form-control" placeholder="phone number" disabled>
                            
                        <label for="" class="form-label mt-3">ประเภทผู้ใช้ <span class="text-danger">*</span></label>
                        <input type="text" name="role" value="<?php echo $row['role']?>" id="" class="form-control" placeholder="firstname" disabled>
    
                        <label for="" class="form-label mt-3">แก้ไขประเภทผู้ใช้ <span class="text-danger">*</span></label>
                            <select name="role" id="" class="form-select" >
                                <option value="user" selected>ผู้ใช้งานทั่วไป</option>
                                <option value="gov">ผู้ประกอบการ</option>
                                <option value="admin">แอดมิน</option>
                            </select>
                    </div>
                            
                </div>
                <input type="hidden" name="id" value="<?php echo $id ?>"> 
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="admin_u.php" class="text-dark">ย้อนกลับ</a>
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