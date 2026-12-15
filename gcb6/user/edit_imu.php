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
        <div class="main bg-white p-3 shadow" style="border-radius: 1.25rem; max-width: 800px; width: 100%;">
            <h1 class="text-center text-success">แก้ไขข้อมูล</h1>
            <h4 class="text-center text-secondary">แก้ไขข้อมูลสวนตัว</h4>
            <div class="d-flex justify-content-center">
                <img src="../imu/<?php echo $row['img']?>" class="rounded-circle" style="width:300px; height: 300px; object-fit: cover; aspect-ratio: 1/1;" alt="">
            </div>
            <form action="../conn/edit_imu.php" method="post" enctype="multipart/form-data">
               
                    <label for="" class="form-label mt-3">อัปโหลดรูปภาพใหม่ <span class="text-danger">*</span></label>
                    <input type="file" name="img" id="" class="form-control" required>

                    <input type="hidden" name="id" value="<?php echo $id ?>">
                    <button type="submit" class="btn btn-outline-success w-100 mt-3">ยืนยัน</button>
            

                <div class="mt-3 w-100 d-flex justify-content-center">
                    <a href="profile.php" class="text-dark text-center ">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>