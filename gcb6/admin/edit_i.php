<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("../include/inc.php")?>
</head>

<style>
    .container-fluid {
        height: 100vh;
    }
</style>
<?php
                        include "conn.php";
                        $id = $_GET['id'];
                        $sql = "SELECT * FROM `tb_information` WHERE `information_id` ='$id'";
                        $query = $conn->query($sql);
                        $row = $query->fetch_assoc()
                    ?>
<body>
    <div class="container-fluid d-flex justify-content-center gap-5 align-items-center">
        <div class="row">
            <div class="col">
                 <div class="main p-3 shadow" style="max-width: 1000px; width: 100%;border-radius: 1.25rem">
                        <a href="../imf/<?php echo $row['img']?>">
                            <img src="../imf/<?php echo $row['img']?>" style="width:970px; height: 500px; object-fit: cover; aspect-ratio: 1/1;" alt="">
                        </a>
                </div>
            </div>
            <div class="col">
<div class="main p-3 shadow" style="max-width: 1000px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">แก้ไขข่าวสาร</h1>
            <h3 class="text-white text-center">.</h3>

            

            <form action="edit/edit_i.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label mt-3">หัวข้อข่าว <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="<?php echo $row['title']?>" id="" class="form-control" placeholder="title" required>

                        <label for="" class="form-label mt-3">เนื้อหา <span class="text-danger">*</span></label>
                        <input type="text" name="content" value="<?php echo $row['content']?>" id="" class="form-control" placeholder="content" required>

                        <div class="row">
                            <div class="col">
                                <label for="" class="form-label mt-3">วันที่เริ่มโพสต์ <span class="text-danger">*</span></label>
                                <input type="datetime-local" value="<?php echo $row['pub_at']?>" name="pub_at" id="" class="form-control"  required>
                            </div>
                            <div class="col">
                                <label for="" class="form-label mt-3">วันสิ้นสุดการโพสต์ <span class="text-danger">*</span></label>
                                <input type="datetime-local" value="<?php echo $row['exp_at']?>" name="exp_at" id="" class="form-control" required>
                            </div>
                        </div>
                        
                        <label for="" class="form-label mt-3">รูปภาพ <span class="text-danger">*</span></label>
                        <input type="file" name="img" id="" class="form-control"required>
              
                        <input type="hidden" name="id" value="<?php echo $id ?>"> 
                        <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                        <div class="d-flex justify-content-center w-100 mt-3">
                            <a href="admin_i.php" class="text-dark">ย้อนกลับ</a>
                        </div>
                </div>
            </form>
        </div>
            </div>
        </div>
        
    </div>
</body>
</html>