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
    include "../conn/conn.php";
    $id = $_GET['id'];
    $sql = "SELECT * FROM `tb_user` WHERE `user_id` ='$id'";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();
?>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="main p-3 shadow" style="max-width: 600px; width: 100%;border-radius: 1.25rem">
            <h1 class="text-success text-center">คำถาม</h1>
            <h3 class="text-secondary text-center">กรอกคำถามเพื่อยืนยัน</h3>
            <form action="../conn/c_question.php" method="post">
                <label for="" class="form-label mt-3">คำถาม <span class="text-danger">*</span></label>
                <input type="text" name="" value="<?php echo $row['question']?>" id="" class="form-control" placeholder="username" disabled>

                <label for="" class="form-label mt-3">คำตอบ <span class="text-danger">*</span></label>
                <input type="text" name="answer" id="" class="form-control" placeholder="คำตอบ" required>
                <div class="d-flex justify-content-end w-100 mt-3">
                </div>
                <input type="hidden" name="id" value="<?php echo $id ?>">
                <button type="submit" class="btn btn-outline-success mt-3 w-100">ยืนยัน</button>

                <div class="d-flex justify-content-center w-100 mt-3">
                    <a href="login.php" class="text-dark">ย้อนกลับ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>