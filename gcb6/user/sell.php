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
           
        }

            .main {
        width: 600px;
        border-radius: 1.25rem;
    }
    .aa {
        background-image: linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)), url("../img/aa.jpg");
        background-repeat: no-repeat;
        object-fit: cover;
        background-size: cover;
        background-position: center;
        border-radius: 1.25rem
    }
        .abc {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
        grid-gap: 20px;
    }
    .pp {
        transition: 0.3s ease;
    }
    .pp:hover {
        transform: translatey(-30px);
    }
    .bb {
        height: 100vh;
        background: #31c75750;
    }
    </style>
<?php include("../include/nav.php")?>
    <div class="container-fluid p-5">
        
                <div class="aa d-flex flex-column gap-5 justify-content-center align-items-center" style="height: 84vh;">
                    <h1 class="text-white display-1" style="
                    
  color:#fff;
  text-shadow:1px 1px 10px #00000085;
 
  
                    
                    ">ขายขยะอิเล็กทรอนิกส์</h1>
                   <div class="container-fluid px-5">
                    <div class="abc">
                        <div class="card card-body pp p-3"style="border-left: solid 10px var(--bs-success); border-radius: 1.25rem;background: rgba(0,0,0,0.5); backdrop-filter: blur(10px)"> 
                            <h1 class="text-center text-warning" >ขั้นตอนที่ 1</h1>
                            <h3 class="text-white text-center">เลือกประเภทสินค้า แต่ละชนิดราคาจะไม่เท่ากัน เรารับ3ประเภทดังนี้เครื่องใฃ้ไฟฟ้า อุปกรณ์สื่อสารขนาดเล็ก แบตเตอรี่</h3>
                        </div>
                        <div class="card card-body pp p-3"style="border-left: solid 10px var(--bs-success); border-radius: 1.25rem;background: rgba(0,0,0,0.5); backdrop-filter: blur(10px)"> 
                            <h1 class="text-center text-warning" >ขั้นตอนที่ 2</h1>
                            <h3 class="text-white text-center">ชั่งน้ำหนักสินค้าเรารับเป็นกิโลกรัมโปรดชั่งน้ำหนักขยะและกรอกมาให้เราเพื่อคำนวน</h3>
                        </div>
                        <div class="card card-body pp p-3"style="border-left: solid 10px var(--bs-success); border-radius: 1.25rem;background: rgba(0,0,0,0.5); backdrop-filter: blur(10px)"> 
                            <h1 class="text-center text-warning" >ขั้นตอนที่ 3</h1>
                            <h3 class="text-white text-center">ถ่ายรูปขยะที่ท่านจะนำมาขายให้กับเราเพื่อที่เราจะประเมินสภาพขยะและนำมา +,- ราคาได้</h3>
                        </div>
                    </div>
                   </div>
                   <div class=" w-100 d-flex justify-content-center">
                    
                        <a href="#sell" class="btn btn-outline-light btn-lg w-25">เริ่มเลย !!!</a>
                    
                   </div>
                </div>
                
            </div>
                    <?php
                        include "../conn/conn.php";
                        $id = $_SESSION['id'];
                        $kg = $_GET['kg'] ?? 0;
                        $sum = $_GET['sum'] ?? 0;
                        $bank = $_GET['bank'] ?? null;
                        $sql = "SELECT * FROM `tb_user` WHERE `user_id` ='$id'";
                        $query = $conn->query($sql);
                        $row = $query->fetch_assoc();
                    ?>
            <div class="container-fluid d-flex justify-content-center align-items-center px-0 m-0 bb" id="sell">
                <div class="main p-3 shadow bg-white">
            <h1 class="text-center text-success">ขายขยะอิเล็กทรอนิกส์ ⚙️🛒</h1>
            <h3 class="text-center text-secondary">สามารถตรวจเช็คราคาขยะได้</h3>
            <form action="../conn/ad_e.php" method="post" enctype="multipart/form-data">

                <label for="" class="form-label mt-3">userame <span class="text-danger"></span></label>
                <input type="text" name="" value="<?php echo $row['username']?>" id="" class="form-control bg-white" disabled>

                <label for="" class="form-label mt-3">ที่อยู่ <span class="text-danger"></span></label>
                <input type="text" name="" id="" value="<?php echo $row['address']?>" class="form-control bg-white" disabled>
                
                <div class="row">
                    <div class="col">
                        <label for="" class="form-label mt-3">ธนาคาร <span class="text-danger"></span></label>
                         <select name="name_bank" id="" class="form-select">
                                    <option disabled selected>ชื่อธนาคาร</option>
                                    <option value="ธนาคารกรุงไทย">ธนาคารกรุงไทย</option>
                                    <option value="ธนาคารกสิกร">ธนาคารกสิกร</option>
                                    <option value="ธนาคารไทยพาณิช">ธนาคารไทยพาณิช</option>
                                    <option value="ธนาคารออมสิน">ธนาคารออมสิน</option>
                                    <option value="ธนาคารกรุงเทพ">ธนาคารกรุงเทพ</option>
                                    <option value="ธนาคารกรุงศรี">ธนาคารกรุงศรี</option>
                                </select>
                    </div>
                    <div class="col">
                        <label for="" class="form-label mt-3">เลขที่บัญฃี <span class="text-danger">*</span></label>
                        <input type="text" name="bank" value="<?php echo $bank ?>" oninput="this.value=this.value.replace(/[^0-9]/g, '')" id="" class="form-control" placeholder="number">
                    </div>
                </div>
                
                <label for="" class="form-label mt-3">น้ำหนัก <span class="text-danger">*</span><span class="text-secondary">(KG)</span></label>
                <input type="number" name="kg" value="<?php echo $kg ?>" id="" class="form-control" placeholder="weight" required>
               
                   <div class="d-flex align-items-end justify-content-between ">
                        <div class="">
                            <label for="" class="form-label mt-3">ประเภท <span class="text-danger">*</span></label>
                            <select name="type" id="" class="form-select" >
                                <option disabled selected>-กรุณาเลือกประเภทของขยะ-</option>
                                <option value="เครื่องใช้ไฟฟ้า">เครื่องใช้ไฟฟ้า (40฿/kg)</option>
                                <option value="อุปกรณ์สื่อสารขนาดเล็ก">อุปกรณ์สื่อสารขนาดเล็ก (50฿/kg)</option>
                                <option value="แบตเตอรี่">แบตเตอรี่ (30฿/kg)</option>
                            </select>
                        </div>
                        <div class="">
                            <button type="submit" name="cal" class="btn btn-outline-success">คำนวณ</button>
                        </div>
                        <div class="">
                            <h3>รวม<span class="text-success"> <?php echo $sum ?></span>บาท</h3>
                        </div>
                   </div>
                
                <label for="" class="form-label mt-3">รูปภาพ <span class="text-danger">*</span></label>
                <input type="file" name="img" id="" class="form-control">
                

                <button type="submit" name="con" class="btn btn-outline-success w-100 mt-3"> ยืนยัน</button>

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