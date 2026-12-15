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

    :root {
        --color1: #20c9965e;
    }
.container {
    height: 80vh;
}
.card-header {
    background-image: linear-gradient(rgba(255, 255, 255, 0),rgba(0, 0, 0, 0.8)), url("../img/aa.jpg");
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    min-height: 300px;
   
   
}
.abc {
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
    grid-gap: 20px;
}

@media (max-width:700px){
    .det {
        display:none !important;
    }

}
.det {
    display:-webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    overflow: hidden;
    x
}
</style>


<?php include("../include/nav.php")?>
<div class="container p-3">
    <div class="abc">
         <?php
                        include "../conn/conn.php";
                        $sql = "SELECT * FROM `tb_product`";
                        $query = $conn->query($sql);
                        if($query->num_rows > 0){
                        while($row = $query->fetch_assoc()){
                    ?>
        <div class="card">
            <div class="card-header p-0 d-flex flex-column  justify-content-end">
                <div class="card-body  w-100 position-absolute botton-0 p-3" style="height:100%;">
                    <div class="d-flex flex-column  justify-content-between" style="height:100%;">
                        <div class="d-flex justify-content-between">
                            <h1 class="text-white"></h1>
                            <h1 class="text-white" style="text-shadow:1px 1px 10px #00000085;">ราคา <span class="text-warning" ><?php echo $row['price']?></span> บาท</h1>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-end p-3 w-100">
                            <div class="w-50">
                                <h1 class="text-white"><?php echo $row['product_name']?></h1>
                                <p class="text-white mb-0 det">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod perspiciatis eum commodi qui reprehenderit eveniet incidunt, vitae quis repellendus sint?</p>
                            </div>
                            <form action="" method="post" class="w-100 d-flex gap-3 justify-content-end">
                                <div class="d-flex gap-3 justify-content-end align-items-end">
                                    <div class="">
                                        
                                        <input type="number" name="" id="" min="1" class="form-control bg-transparent text-white" required>
                                    </div>
                                    <div class="">
                                        <h4 class="text-white">คงเหลือ <span class="text-warning">20</span> ชิ้น</h4>
                                        <button type="submit" class="btn  btn-light w-100">เพิ่มตะกร้า</button>
                                    </div>
                                </div> 
                                </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }
    } else {
        echo 'ยังไม่มีราการสินค้า';
    }?>
        
    </div>
</div>
</body>
</html>