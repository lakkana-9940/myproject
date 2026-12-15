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
            <h1 class="text-success text-center">เพิ่มข่าวสาร</h1>
            <h3 class="text-white text-center">.</h3>
            <form action="addata/ad_i.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label mt-3">หัวข้อข่าว <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="" class="form-control" placeholder="title" required>

                        <label for="" class="form-label mt-3">เนื้อหา <span class="text-danger">*</span></label>
                        <input type="text" name="content" id="" class="form-control" placeholder="content" required>

                        <div class="row">
                            <div class="col">
                                <label for="" class="form-label mt-3">วันที่เริ่มโพสต์ <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="pub_at" id="" class="form-control"  required>
                            </div>
                            <div class="col">
                                <label for="" class="form-label mt-3">วันสิ้นสุดการโพสต์ <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="exp_at" id="" class="form-control" required>
                            </div>
                        </div>
                        
                <label for="" class="form-label mt-3">รูปภาพ <span class="text-danger">*</span></label>
                <input type="file" name="img" id="" class="form-control"required>
              
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="admin_u.php" class="text-dark">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>