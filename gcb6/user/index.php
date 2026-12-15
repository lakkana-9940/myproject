



<!-- --------------เนื้อหา--------------- -->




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
    .abc {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        grid-gap: 20px;
    }
    .card-header > img {
            width: 100%;
            object-fit: cover; 
            max-height: 400px;
        }
        .card-body > p {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp:2;
            overflow: hidden;
        }
</style>


<?php include("../include/nav.php")?>
<div class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="../img/aa.jpg" style="max-height: 600px; width: 100vw;object-fit:cover;" alt="" class="d-block">
        </div>
        <div class="carousel-item ">
            <img src="../img/aa.jpg" style="max-height: 600px; width: 100vw;object-fit:cover;" alt="" class="d-block">
        </div>
        <div class="carousel-item ">
            <img src="../img/aa.jpg" style="max-height: 600px; width: 100vw;object-fit:cover;" alt="" class="d-block">
        </div>
    </div>
</div>
<div class="container mt-5 mb-5">
    <div class="abc">
        <?php

    function show($status){
        
        if($status == 'ฉบับร่าง'){
            return false;
        } else if ($status == 'โพสต์แล้ว'){
            return true;
        } else if ($status == 'เลิกโพสต์แล้ว'){
            return false;
        }
    }

    function check($conn,$row){
        $now = new DateTime();
        $pub_at = new DateTime($row['pub_at']);
        $exp_at = new DateTime($row['exp_at']);
        $status = $row['status'];
        $id = $row['information_id'];
        $newsta = $status;

        if($now >= $exp_at){
            $newsta = 'เลิกโพสต์แล้ว';
        } else if ($now >= $pub_at){
            $newsta = 'โพสต์แล้ว';
        } else {
            $newsta = 'ฉบับร่าง';
        }
        
        if($newsta !== $status){
            $sql = "UPDATE `tb_information` SET `status` ='$newsta' WHERE `information_id` ='$id'";
            $query = $conn->query($sql);
        }
        return $newsta;
    }

    include "../conn/conn.php";
    $sql = "SELECT * FROM `tb_information` WHERE `information_id`
    ";
    $query = $conn->query($sql);
    if($query->num_rows > 0){
    while($row = $query->fetch_assoc()){
        $newstatus = check($conn,$row);

    if(!show($newstatus)) continue;
?>
        <div class="card shadow">
            <div class="card-header p-0">
                <img src="../img/aa.jpg" alt="">
            </div>
            <div class="card-body p-3">
                <h3 class="text-dark"><?php echo $row['title']?></h3>
                <p><?php echo $row['content']?></p>
            </div>
        </div>
<?php }
    } else {
        echo 'ยังไม่มีข่าว';
    }
?>
    </div>
</div>
</body>
</html>