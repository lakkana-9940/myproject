<?php

include("../conn/conn.php");

$month = ['a1','a2','a3','a4','a5','a6','a7','a8','a9','a10','a11','a12'];
    for($i=1;$i<=12;$i++) {
        $year = date("Y");
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_user WHERE MONTH(create_at) = $i AND YEAR(create_at) = '$year'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_user[] = $row['count'] ?? 0;

        $monthJson = json_encode($month);
        $userJson = json_encode($count_user);
    };

        $sql = "SELECT COUNT(*) AS 'count' FROM tb_user";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_user = $row['count'] ?? 0;
        
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_user WHERE role = 'user'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $role_user = $row['count'] ?? 0;
        
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_user WHERE role = 'gov'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $role_gov = $row['count'] ?? 0;
        
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_elect";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_elect = $row['count'] ?? 0;
        
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_elect WHERE type = 'เครื่องใช้ไฟฟ้า'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_el = $row['count'] ?? 0;
        
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_elect WHERE type = 'แบตเตอรี่'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_ele = $row['count'] ?? 0;
        
        $sql = "SELECT COUNT(*) AS 'count' FROM tb_elect WHERE type = 'อุปกรณ์สื่อสารขนาดเล็ก'";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_elec = $row['count'] ?? 0;
        
        $typeJson = json_encode([$count_el,$count_ele,$count_elec]);
        $sql = "SELECT SUM(tree_count) AS 'count' FROM tb_donate";
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        $count_tree = $row['count'] ?? 0;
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
       
    }
#userChart {
    height: 80vh !important;
}
#typeChart {
    height: 80vh !important;
}
.abc {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
    grid-gap: 30px;
}
@media print {
    .np {
        display:none !important;
    }
    body {
        margin: 0px !important;
    }

}
@page {
    margin: 0px !important;
}
</style>


<?php include("../include/nav.php")?>
<div class="container p-3">
    <div class="d-flex justify-content-between np">
        <h1 class="text-dark">Dashboard<span class="text-warning"> รายงานผล</span></h1>
        <div class="">
            <a href="print.php">
                <button type="button" class="btn btn-success" >ดาวน์โหลดรายงาน</button>
            </a>
        </div>
    </div>
    <hr>
    <div class="container p-3 d-flex">
    <div class="card card-body shadow border-0">
                    <h1 class="text-center">จำนวนการโดเนท</h1>
            <h1 class="text-center text-warning"><?php echo ($count_tree)?> รายการ</h1>
    </div>
</div>
    <div class="abc">
        <div class="card card-body shadow border-0">
            <h1 class="text-center">ผู้ใช้งานทั้งหมด</h1>
            <h1 class="text-center text-warning"><?php echo ($count_user)?> คน</h1>

        </div>
        <div class="card card-body shadow border-0">
            <h1 class="text-center">ผู้ใช้งานทั่วไป</h1>
            <h1 class="text-center text-warning"><?php echo ($count_user)?> คน</h1>

        </div>
        <div class="card card-body shadow border-0">
            <h1 class="text-center">สถานประกอบการ</h1>
            <h1 class="text-center text-warning"><?php echo ($role_gov)?> คน</h1>

        </div>
    </div>
</div>
<div class="container p-3 d-flex ">
    <div class="container-fluid bg-white shadow d-flex justify-content-center p-3" style="border-radius: 1.25rem">
        <canvas id="userChart"></canvas>
    </div>
</div>
<div class="container p-3 d-flex">
    <div class="card card-body shadow border-0">
                    <h1 class="text-center">จำนวนการรับซื้อขยะ</h1>
            <h1 class="text-center text-warning"><?php echo ($count_elect)?> รายการ</h1>
    </div>
</div>
<div class="container p-3 d-flex ">
    <div class="container-fluid bg-white shadow d-flex justify-content-center p-3" style="border-radius: 1.25rem">
        <canvas id="typeChart"></canvas>
    </div>
</div>



<script>
    const month = <?= $monthJson?>;
    const user = <?= $userJson?>;
    const type = <?= $typeJson?>;

    new Chart($("#userChart"),{
        type:"bar",
        data: {
            labels:month,
            datasets:[{
                data: user,
                backgroundColor: [
                    'green'
                ]
                
            }]
        },
         options: {
            plugins: {
                maintainAspectRatio: false
        }
        }
    })
    new Chart($("#typeChart"),{
        type:'doughnut',
        data: {
            labels:['เครื่องใช้ไฟฟ้า','อุปกรณ์สื่อสารขนาดเล็ก','แบเตอรี่'],
            datasets: [{
                data: type,
                backgroundColor:[
                    '#198754',
                    '#20c997',
                    '#ffc107'
                ]
            }]
        },
        
                 options: {
            plugins: {
                maintainAspectRatio: false
        }
        }
    })
    $("#prt").on("click", function(){
        window.print();
    })
</script>
</body>
</html>