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
                <h1 class="text-dark">จัดการโดเนท</h1>
                <div class="">
                </div>
            </div>
            <div class="cont">
                <table class="table table-striped" id="table">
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
                        include "conn.php";
                        $sql = "SELECT * FROM `tb_donate`";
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