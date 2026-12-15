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
        grid:20;
    }
    aside {
        height: 100vh;
    }
    .cont {
        height: 90vh;
        overflow: scroll;
    }
</style>

    <div class="ab">
        <?php include("../include/adnav.php")?>
        <div class="p-3">
            <div class="d-flex justify-content-between align-items-center w-100">
                <h1 class="text-dark">จัดการสมาชิก</h1>
                <div class="">
                    <a href="ad_u.php">
                        <button class="btn btn-outline-success">เพิ่มสมาชิก</button>
                    </a>
                </div>
            </div>
            <div class="cont">
                <table class="table table-striped" id="table">
                    <thead class="bg-dark text-white">
                        <tr>
                            <td>pic</td>
                            <td>username</td>
                            <td>role</td>
                            <td>fname</td>
                            <td>lname</td>
                            <td>address</td>
                            <td>phone</td>
                            <td>create_at</td>
                            <td>edit</td>
                            <td>dis</td>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        include "conn.php";
                        $sql = "SELECT * FROM `tb_user`";
                        $query = $conn->query($sql);
                        if($query->num_rows > 0){
                        while($row = $query->fetch_assoc()){
                    ?>
                        <tr>                         
                            <td>
                                <a href="../imu/<?php echo $row['img']?>">
                                    <img src="../imu/<?php echo $row['img']?>" style="width:60px; height: 60px; object-fit: cover; aspect-ratio: 1/1;" alt="">
                                </a>
                            </td>
                            <td><?php echo $row['username']?></td>
                            <td><?php echo $row['role']?></td>
                            <td><?php echo $row['fname']?></td>
                            <td><?php echo $row['lname']?></td>
                            <td><?php echo $row['address']?></td>
                            <td><?php echo $row['phone']?></td>
                            <td><?php echo $row['create_at']?></td>
                            <td>
                                <a href="edit_u.php?id=<?php echo $row['user_id']?>">
                                    <button type="button" class="btn btn-success">แก้ไข</button>
                                </a>
                            </td>
                            <td>
                                <a href="delete/dis_u.php?id=<?php echo $row['user_id']?>">
                                    <button type="button" class="btn btn-success">ระงับ</button>
                                </a>
                            </td>
                        </tr>
                    <?php }
                } else {
                    echo 'ยังไม่มีข้อมูล';
                } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(window).ready(function(){
            $("#table").DataTable();
        })
    </script>
</body>
</html>