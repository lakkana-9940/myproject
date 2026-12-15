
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
            .ab {
        display:grid;
        grid-template-columns: 300px 1fr;
        grid-gap:40px;
    }
    </style>
    <?php include("../include/nav.php")?>
    <?php
    include "../conn/conn.php";
    $id = $_SESSION['id'];
    $sql = "SELECT * FROM `tb_user` WHERE `user_id` = '$id'";
    $query = $conn->query($sql);
    $row = $query->fetch_assoc();
    ?>
    <div class="container p-3">
        <div class="ab">
            <div class="card border-0 card-body d-flex flex-column gap-3">
                <div class="d-flex gap-4 align-items-center">
                    <h2>
                        <a href="../imu/<?php echo $row['img']?>">
                            <img src="../imu/<?php echo $row['img']?>" class="rounded-circle" style="width:80px; height: 80px; object-fit: cover; aspect-ratio: 1/1;" alt="">
                        </a>
                    </h2>

                    <div class="d-flex flex-column ">
                        <div class="d-flex justify-content-end">
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'user'){?>
                            <span class="badge bg-denger">ผู้ใช้งานทั่วไป</span>
                            <?php } ?>
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'gov'){?>
                            <span class="badge bg-warning">ผู้ประกอบการ</span>
                            <?php } ?>
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){?>
                            <span class="badge bg-primary">ผู้ดูแลระบบ</span>
                            <?php } ?>
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'dis'){?>
                            <span class="badge bg-success">ระงับ</span>
                            <?php } ?>
                        </div>
                        <h2><?php echo $_SESSION['name']?></h2>
                    </div>
                </div>
                <div class="">  
                    <a href="../conn/logout.php">
                        <button type="button" class="btn btn-danger  btn-sm">ออกจากระบบ</button>
                    </a>
                </div>
            </div>
            <div class="d-flex flex-column gap-5">
                <div class="card">
                    <div class="d-flex justify-content-between card-header bg-success p-3">
                        <h5 class="text-white">ข้อมูลผู้ใช้งาน</h5>
                        <a href="edit_p.php?id=<?php echo $id ?>" class="text-white">แก้ไข</a>
                        <a href="edit_imu.php?id=<?php echo $id ?>" class="text-white">แก้ไขรูปโปรไฟล์</a>
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex flex-column gap3">
                            <div class="d-flex gap-3">
                                <h3 class="text-secondary">ชื่อผู้ใช้</h3>
                                <h3 class="text-dark"><?php echo $row['username']?></h3>
                            </div>
                            <div class="d-flex gap-3">
                                <h3 class="text-secondary">ชื่อจริง</h3>
                                <h3 class="text-dark"><?php echo $row['fname']?></h3>
                            </div>
                            <div class="d-flex gap-3">
                                <h3 class="text-secondary">นามสกุล</h3>
                                <h3 class="text-dark"><?php echo $row['lname']?></h3>
                            </div>
                            <div class="d-flex gap-3">
                                <h3 class="text-secondary">อีเมลล์</h3>
                                <h3 class="text-dark"><?php echo $row['email']?></h3>
                            </div>
                            <div class="d-flex gap-3">
                                <h3 class="text-secondary">เบอร์โทร</h3>
                                <h3 class="text-dark"><?php echo $row['phone']?></h3>
                            </div>
                            <div class="d-flex gap-3">
                                <h3 class="text-secondary">ที่อยู่</h3>
                                <h3 class="text-dark"><?php echo $row['address']?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="d-flex justify-content-between card-header bg-success p-3">
                        <h5 class="text-white">ข้อมูลการขายขยะ</h5>
                        
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex flex-column gap3">
                           <table class="table table-striped" id="table1">
                    <thead class="bg-dark text-white">
                        <tr>
                            <td>pic</td>
                            <td>slip</td>
                            <td>username</td>
                            <td>type</td>
                            <td>kg</td>
                            <td>status</td>
                            <td>address</td>
                            <td>bank_name</td>
                            <td>bank</td>
                            <td>sell_at</td>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        include "../conn/conn.php";
                        $sql = "SELECT * FROM `tb_elect` WHERE `user_id` ='$id'";
                        $query = $conn->query($sql);
                        if($query->num_rows > 0){
                        while($row = $query->fetch_assoc()){
                    ?>
                        <tr>                         
                            <td>
                                <a href="../ime/<?php echo $row['img']?>">
                                    <img src="../ime/<?php echo $row['img']?>" style="width:60px; height: 60px; object-fit: cover; aspect-ratio: 1/1;" alt="">
                                </a>
                            </td>
                            <td>
                                <a href="../admin/edit/paye/<?php echo $row['slip']?>">
                                    <img src="../admin/edit/paye/<?php echo $row['slip']?>" style="width:60px; height: 60px; object-fit: cover; aspect-ratio: 1/1;" alt="">
                                </a>
                            </td>
                            <td><?php echo $row['username']?></td>
                            <td><?php echo $row['type']?></td>
                            <td><?php echo $row['kg']?></td>
                            <td><?php echo $row['status']?></td>
                            <td><?php echo $row['address']?></td>
                            <td><?php echo $row['bank_name']?></td>
                            <td><?php echo $row['bank']?></td>
                            <td><?php echo $row['sell_at']?></td>
                        </tr>
                    <?php }
                } else {
                    echo '-------------------------------------------------------------------ยังไม่มีข้อมูล-------------------------------------------------------------------';
                } ?>

                    </tbody>
                </table>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="d-flex justify-content-between card-header bg-success p-3">
                        <h5 class="text-white">ข้อมูลการโดเนท</h5>
                        
                    </div>
                    <div class="card-body p-3">
                        <div class="d-flex flex-column gap3">
                           <table class="table table-striped" id="table2">
                    <thead class="bg-dark text-white">
                        <tr>
                            <td>pic</td>
                            <td>username</td>
                            <td>tree_count</td>
                            <td>status</td>
                            <td>donate_at</td>
                            <td>edit</td>
                            <td>dis</td>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        include "../conn/conn.php";
                        $sql = "SELECT * FROM `tb_donate` WHERE `user_id` ='$id'";
                        $query = $conn->query($sql);
                        if($query->num_rows > 0){
                        while($row = $query->fetch_assoc()){
                    ?>
                        <tr>                         
                            <td>
                                <a href="../imd/<?php echo $row['img']?>">
                                    <img src="../imd/<?php echo $row['img']?>" style="width:60px; height: 60px; object-fit: cover; aspect-ratio: 1/1;" alt="">
                                </a>
                            </td>
                            <td><?php echo $row['username']?></td>
                            <td><?php echo $row['tree_count']?></td>
                            <td><?php echo $row['status']?></td>
                            <td><?php echo $row['donate_at']?></td>
                            <td>
                                <a href="edit_d.php?id=<?php echo $row['donate_id']?>">
                                    <button type="button" class="btn btn-success">แก้ไข</button>
                                </a>
                            </td>
                            <td>
                                <a href="delete/del_d.php?id=<?php echo $row['donate_id']?>">
                                    <button type="button" class="btn btn-success">ลบ</button>
                                </a>
                            </td>
                        </tr>
                    <?php }
                } else {
                    echo '-----------------------------------------------------------------ยังไม่มีข้อมูล----------------------------------------------------------------';
                } ?>

                    </tbody>
                </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
        <script>
        $(window).ready(function(){
            $("#table1").DataTable();
            $("#table2").DataTable();
        })
    </script>
</body>
</html>