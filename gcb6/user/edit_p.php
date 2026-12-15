<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("../include/inc.php")?>
</head>
<body>

<style>
    .container {
        height: 100vh;
    }
</style>

<?php
    session_start();
    $id = $_SESSION['id'];
    include "../conn/conn.php";
    $sql = "SELECT * FROM `tb_user` WHERE `user_id` ='$id'";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();
?>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="main bg-white p-3 shadow" style="border-radius: 1.25rem; max-width: 1000px; width: 100%;">
            <h1 class="text-center text-success">แก้ไขข้อมูล</h1>
            <h4 class="text-center text-secondary">แก้ไขข้อมูลสวนตัว</h4>
            <form action="../conn/edit_p.php" method="post">
                <div class="row">
                    <div class="col">
                        <div class="row">
                            <div class="col">
                                
                                <label for="" class="form-label mt-3">ประเภทผู้ใช้<span class="text-danger">*</span></label>
                                <input type="text" name="" value="<?php echo $row['role']?>" id="" class="form-control" disabled>

                        <label for="" class="form-label mt-3">แก้ไขประเภทผู้ใช้ <span class="text-danger">*</span></label>
                                <select name="role" id="" class="form-select">
                                    <option value="user" selected>ผู้ใช้งานทั่วไป</option>
                                    <option value="gov">ผู้ประกอบการ</option>
                                </select>
                    
                                <label for="" class="form-label mt-3">ชื่อจริง <span class="text-danger">*</span></label>
                                <input type="text" name="fname" value="<?php echo $row['fname']?>" id="" class="form-control" required>
                    
                        
                                <label for="" class="form-label mt-3">นามสกุล <span class="text-danger">*</span></label>
                                <input type="text" name="lname" id="" value="<?php echo $row['lname']?>" class="form-control"  placeholder="surname" required>
                        
                                <label for="" class="form-label mt-3">ที่อยู่ <span class="text-danger">*</span></label>
                                <input type="text" name="address" id="" value="<?php echo $row['address']?>" class="form-control"  placeholder="surname" required>
                    
 
                                <label for="" class="form-label mt-3">email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="<?php echo $row['email']?>" id="" class="form-control"  placeholder="example@gmail.com" required>

                                <label for="" class="form-label mt-3">เบอร์มือถือ <span class="text-danger">*</span></label>
                                <input type="tel" value="<?php echo $row['phone']?>" oninput="this.value=this.value.replace(/[^0-9]/g, '')" minlength="10" maxlength="10" name="phone" id="" class="form-control"  placeholder="tell" required>

                                <input type="hidden" name="id" value="<?php echo $id ?>">
                                <button type="submit" class="btn btn-outline-success w-100 mt-3">ยืนยัน</button>
                </div>

                <div class="mt-3 w-100 d-flex justify-content-center">
                    <a href="profile.php" class="text-dark text-center ">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>