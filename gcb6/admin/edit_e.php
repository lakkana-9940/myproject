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

            <div class="d-flex justify-content-center">
                <img src="../ime/<?php echo $row['img']?>" class="rounded-circle" style="width:300px; height: 300px; object-fit: cover; aspect-ratio: 1/1;" alt="">
            </div>

            <form action="edit/edit_e.php" method="post">
                <div class="row">
                    
                        <label for="" class="form-label mt-3">ผู้ขาย <span class="text-danger">*</span></label>
                        <input type="text" name="username" value="<?php echo $row['username']?>" id="" class="form-control" disabled>
            
                        <label for="" class="form-label mt-3">ประเภทขยะ <span class="text-danger">*</span></label>
                        <input type="text" name="type" value="<?php echo $row['type']?>" id="" class="form-control" placeholder="firstname" disabled>
                        
                        
                        <label for="" class="form-label mt-3">ที่อยู่ <span class="text-danger">*</span></label>
                        <input type="text" name="address" value="<?php echo $row['address']?>" id="" class="form-control" placeholder="address"  disabled>
                        
                        <label for="" class="form-label mt-3">วันที่ขาย <span class="text-danger">*</span></label>
                        <input type="text" name="sell_at" value="<?php echo $row['sell_at']?>" id="" class="form-control" placeholder="email" disabled>
                        
                        <label for="" class="form-label mt-3">สถาณะ <span class="text-danger">*</span></label>
                        <input type="text" name="status" value="<?php echo $row['status']?>" id="" class="form-control" disabled>
                        
                        <label for="" class="form-label mt-3">แก้ไขสถาณะสินค้า <span class="text-danger">*</span></label>
                            <select name="status" id="" class="form-select" >
                                <option value="รออนุมัติ" selected>รออนุมัติ</option>
                                <option value="อนุมัติสินค้าของคุณแล้ว">อนุมัติสินค้าของคุณแล้ว</option>
                                <option value="ไม่ผ่านอนุมัติ">ไม่ผ่านอนุมัติ</option>
                            </select>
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