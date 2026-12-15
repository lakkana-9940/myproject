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
    body {
        background: var(--color1)
    }
    :root {
        --color1: #20c9965e;
    }
.container {
    height: 80vh;
}
</style>


<?php include("../include/nav.php")?>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="p-3 bg-white shadow" style="width: 600px;border-radius: 1.25rem;">
            <h1 class="text-center text-success">โดเนทเพื่อปลูกต้นไม้ 🌳</h1>
            <h3 class="text-center text-secondary mb-3">เพียงต้นละ 50 บาท 🌳 เพื่อโลกที่สวยงาม</h3>
            <form action="sum_donate.php" method="post">
                <label for="" class="form-label">จำนวน<span class="text-danger mt-5"> *</span></label>
                <input type="number" name="tree" id="" placeholder="จำนวนต้นไม้" required class="form-control">
                <button type="submit" class="btn btn-success w-100 mt-4">ยืนยัน</button>
            </form>
        </div>
    </div>
    <script>
        setTimeout(function(){
            if ("<?php echo ($_GET['success']) && $_GET['success'] == '1'?>");
            alert('ส่งข้อมูลเสร็จสิ้น! กรุณารอเจ้าหน้าที่ตรวจสอบ ♻️');
        }, 300);
    </script>
</body>
</html>