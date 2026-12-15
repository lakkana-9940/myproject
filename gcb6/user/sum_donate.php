<?php
    include("../library/Php qrcode/phpqrcode.php");
    include "../conn/conn.php";

    $tree = $_POST['tree'];
    $sum = $tree*50;
    $tmp = "../imqr/";

    $url = "https://promptpay.io/1102170089176/".$sum;

    $filename = $tmp . "paydo_" . md5($url) . ".png";

    QRcode::png($url,$filename,QR_ECLEVEL_L,5);

?>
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
        --color2: #54f55e5e;
    }
.container {
    height: 80vh;
}
</style>


<?php include("../include/nav.php")?>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="p-3 bg-white shadow" style="width: 600px;border-radius: 1.25rem;">
            <h1 class="text-center text-success">ราคารวม <span class="text-warning"><?php echo $sum ?></span> บาท</h1>
            <h3 class="text-center text-secondary mb-3">กรุณาแสกนคิวอาร์โค้ดด้านล่างเพื่อชำระเงิน</h3>
            <div class="container-fluid p-3 d-flex justify-content-center" style="background:var(--color2)">
                <img src="../imqr/<?php echo $filename ?>">
            </div>
            <form action="../conn/ad_d.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="tree" value="<?php echo $tree ?>">
                <label for="" class="form-label mt-3">จำนวน<span class="text-danger mt-5"> *</span></label>
                <input type="file" name="img" id="" placeholder="จำนวนต้นไม้" required class="form-control">
                <button type="submit" class="btn btn-success w-100 mt-4">ยืนยัน</button>
            </form>
        </div>
    </div>
</body>
</html>