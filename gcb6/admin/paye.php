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
                        include "conn.php";
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM `tb_elect` WHERE `elect_id` ='$id'";
                        $query = $conn->query($sql);
                        $row = $query->fetch_assoc()
                    ?>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="main p-3 shadow" style="max-width: 1000px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">แก้ไขข้อมูลรับซื้อขยะ</h1>
            <h3 class="text-white text-center">.</h3>

            <a href="../ime/<?php echo $row['img']?>">
                <img src="../ime/<?php echo $row['img']?>" style="width:500px; height: 200px;  object-fit: cover; aspect-ratio: 1/1;" alt="">
            </a>

            <form action="edit/paye.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    
                        <label for="" class="form-label mt-3">ผู้ขาย <span class="text-danger">*</span></label>
                        <input type="text" name="username" value="<?php echo $row['username']?>" id="" class="form-control" disabled>              
                        
                        <label for="" class="form-label mt-3">ชื่อธนาคาร <span class="text-danger">*</span></label>
                        <input type="text" name="bank_name" value="<?php echo $row['bank_name']?>" id="" class="form-control" placeholder="address"  disabled>
                        
                        <label for="" class="form-label mt-3">หมายเลข <span class="text-danger">*</span></label>
                        <input type="text" name="bank" value="<?php echo $row['bank']?>" id="" class="form-control" placeholder="email" disabled>
                        
                        <label for="" class="form-label mt-3">อัปโหลดสลิป <span class="text-danger">*</span></label>
                        <input type="file" name="img" id="" class="form-control">
                        
                </div>
                <input type="hidden" name="id" value="<?php echo $id ?>"> 
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="admin_e.php" class="text-dark">ย้อนกลับ</a>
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