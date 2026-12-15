<?php
    session_start();
    include "../conn/conn.php";

    $id = $_SESSION['id'] ?? null;
    $sql = "SELECT * FROM `tb_user` WHERE `user_id` = '$id'";
    $query = $conn->query($sql);
    $user = $query->fetch_assoc();
?>
<style>
nav {
   
}
.ac {
    border-bottom: solid 0px white;
}
.ac:hover {
    border-bottom: solid 3px white;
    transition:  ease;
}
.al {
    display: none;
    height: 100vh;
    width: 100vw;
    background: rgba(0,0,0,0.5);
    
}
.nm {
    max-width: 800px;
    width: 100%;
    height: 600px;
    
}
.bb {
    max-width: 800px;
    width: 100%;
    height: 600px;
    overflow: scroll;
}
.bb::-webkit-scrollbar {
    display:none;
}
.mm {
    display:none;
}
@media (max-width:878px){
    .innav {
        display:none !important;
    }
    .mm {
        display:inline !important;
    }
}
aside {
    width: 300px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: -300px;
   background: rgba(0,0,0,0.5);
   backdrop-filter: blur(10px);
   transition: left 0.3s ease;
}
.mac {
    left:0;
}
</style>

<!-- responsive menu -->



<!-- admin -->
<!-- <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){?>
<div class="al fixed-top p-3" id="al">
    <div class="nm position-absolute top-50 start-50 translate-middle">
        <div class="d-flex justify-content-between">
            <h3 class="text-white">การแจ้งเตือน</h3>
            <h3 class="text-white" style="cursor:pointer;" id="cls">ปิด X</h3>
        </div>
        <div class="bg-white p-3 " style="height: 100%;">
            <?php
                include "../conn/conn.php";
                $sql = "SELECT * FROM `tb_user`";
                $query = $conn->query($sql);
                if($query->num_rows > 0){
                while($row = $query->fetch_assoc()){
            ?>
            <span class="badge bg-warning text-dark mb-3">แจ้งเตือนระบบ</span>
            <h5 class="mb-3">สมาชิกใหม่ คุณ <?php echo $row['username']?> สมัครสมาชิกสำเร็จ 🔔</h5>
            <hr>
            <?php }
                } else {
                    echo 'ยังไม่มีแจ้งเตือน';
            } ?>
        </div>
    </div>
</div>
<?php } ?> -->


<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>
<div class="al fixed-top p-3" id="al">
    <div class="nm position-absolute top-50 start-50 translate-middle">
        <div class="d-flex justify-content-between">
            <h3 class="text-white">การแจ้งเตือน</h3>
            <h3 class="text-white" style="cursor:pointer;" id="cls">ปิด X</h3>
        </div>
        <div class="bg-white p-3 bb" style="height: 100%;">
            <?php
            include "../conn/conn.php";
            $found = false;

            // ตารางสมาชิกใหม่
            foreach($conn->query("SELECT username FROM tb_user ORDER BY user_id DESC") as $row){
                $found = true;
                echo '<span class="badge bg-primary text-white mb-3">แจ้งเตือนระบบ</span>';
                echo '<h5 class="mb-3">สมาชิกใหม่ คุณ '.$row['username'].' สมัครสมาชิกสำเร็จ 🔔</h5><hr>';
            }

            // ตารางผู้ขายอิเล็กทรอนิกส์
            foreach($conn->query("SELECT username FROM tb_elect WHERE status='รออนุมัติ' ORDER BY elect_id DESC") as $row){
                $found = true;
                echo '<span class="badge bg-warning text-dark mb-3">แจ้งเตือนการขายขยะ</span>';
                echo '<h5 class="mb-3">ผู้ขาย '.$row['username'].' รอการอนุมัติ 🔔</h5><hr>';
            }

            // ตารางโดเนท
            foreach($conn->query("SELECT username FROM tb_donate WHERE status='รอการตรวจสอบสลิป' ORDER BY donate_id DESC") as $row){
                $found = true;
                echo '<span class="badge bg-success text-white mb-3">แจ้งเตือนการโดเนท</span>';
                echo '<h5 class="mb-3">ผู้ใช้ '.$row['username'].' โดเนทรอการตรวจสอบสลิป 🔔</h5><hr>';
            }

            if(!$found) echo 'ยังไม่มีแจ้งเตือน';
            ?>
        </div>
    </div>
</div>
<?php } ?>


<!-- --------user---------- -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] !== 'admin'){ ?>
<div class="al fixed-top p-3" id="al">
    <div class="nm position-absolute top-50 start-50 translate-middle">
        <div class="d-flex justify-content-between">
            <h3 class="text-white">การแจ้งเตือน</h3>
            <h3 class="text-white" style="cursor:pointer;" id="cls">ปิด X</h3>
        </div>

        <div class="bg-white p-3" style="height: 100%;">
        <?php
            $uid = $_SESSION['id'];
            $found = false;

            // ---- ดึงจาก tb_donate ----
            $sql1 = "SELECT * FROM tb_donate WHERE user_id = '$uid'";
            $query1 = $conn->query($sql1);

            while($row = $query1->fetch_assoc()){
                if(trim($row['status']) === 'ตรวจสอบสสำเร็จ อนุมัติแล้ว'){
                    $found = true;
        ?>
                    <span class="badge bg-success text-white mb-3">แจ้งเตือนระบบ</span>
                    <h5 class="mb-3"><?php echo $row['status']; ?></h5>
                    <hr>
        <?php   
                }
            }

            // ---- ดึงจาก tb_elect ----
            $sql2 = "SELECT * FROM tb_elect WHERE user_id = '$uid'";
            $query2 = $conn->query($sql2);

            while($row = $query2->fetch_assoc()){
                if(trim($row['status']) === 'อนุมัติสินค้าของคุณแล้ว'){
                    $found = true;
        ?>
                    <span class="badge bg-primary text-dark mb-3">แจ้งเตือนระบบ</span>
                    <h5 class="mb-3"><?php echo $row['username']; ?> หมายเลขการขาย <?php echo $row['elect_id']; ?> <?php echo $row['status']; ?></h5>
                    <hr>
        <?php
                }
            }

            if(!$found){
                echo "ยังไม่มีแจ้งเตือน";
            }
        ?>
        </div>
    </div>
</div>
<?php } ?>


<!-- narmal menu -->
    <nav class="bg-success shadow p-3 d-flex align-items-center sticky-top np justify-content-between text-white">
        <h3>Green Cycle Biz</h3>
        <div class="d-flex gap-3 align-items-center text-white innav">
            <a href="../user/index.php" class="text-decoration-none text-white ac">หน้าแรก</a>

            <?php if(isset($_SESSION['login'])){?>
            <div class="nav-item dropdown"> 
                <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> กิจกรรม </a>
	            <div class="dropdown-menu" aria-labelledby="navbarDropdown1"> 
				    <a class="dropdown-item" href="../user/donate.php ">โดเนทปลุปต้นไม้</a> 
				    <a class="dropdown-item" href="../user/sell.php">ขายขยะอิเล็กทรอนิกส์</a>
                </div>
            </div>
            <!--  -->
            <!--  -->
            <div class="nav-item dropdown"> 
                <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> ร้านค้า </a>
	            <div class="dropdown-menu" aria-labelledby="navbarDropdown1"> 
				    <a class="dropdown-item" href="../shop/shop.php">สินค้า</a> 
				    <a class="dropdown-item" href="../shop/cart.php">ตะกร้าสินค้า</a>
				    <a class="dropdown-item" href="../shop/status.php">สถานะ</a>
                </div>
            </div>
            <?php } ?>
            <?php if(isset($_SESSION['login'])){?>
            <a style="cursor:pointer;" id="alt" class="text-decoration-none text-white">แจ้งเตือน</a>
            <?php } ?>
            <a href="../user/dash.php" class="text-decoration-none text-white">แดชบอร์ด</a>
             <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){?>
            <a href="../admin/admin_u.php" class="text-decoration-none text-white">จัดการแอมิน</a>
            <?php } ?>
        </div>
        <div class="d-flex gap-3 align-items-center innav">
            <!-- if -->
            <!-- 
 -->
            <!-- if -->
             
             <div class="d-flex   gap-3">
                <div class="d-flex justify-content-end flex-column">
                    <?php if(isset($_SESSION['login'])){?>
                    <p class="mb-0 text-end">สวัสดี:</p>
                    <a href="../user/profile.php" class="text-white">
                        <h3><?php echo $_SESSION['name']?></h3>
                    </a>
                    <?php } ?>
                    <?php if(!isset($_SESSION['login'])){?>
                        <h3>ยังไม่ได้เข้าสู่ระบบ</h3>
                    <?php } ?>
                </div>
                <?php if(isset($_SESSION['login'])){?>
                <img src="../imu/<?php echo $user['img'] ?>" class="rounded-circle border border-light shadow" style="width: 60px; height: 60px; aspect-ratio:1/1; object-fit: cover;" alt="">
                <?php } ?>
                <?php if(!isset($_SESSION['login'])){?>
                    <div class="">
                <a href="../login/login.php">
                    <button type="button" class="btn btn-light">เข้าสู่ระบบ</button>
                </a>
            </div>
                            <div class="">
                <a href="../login/register.php">
                    <button type="button" class="btn btn-outline-light">สมัครสมาชิก</button>
                </a>
            </div>
                <?php } ?>

             </div>
        </div>
        <button type="button" class="btn btn-outline-light mm" id="mm">menu</button>
    </nav>

<aside class="p-3  ">
    <div class="" style="margin-top: 40%;">
        <h3 class="text-white" id="menu">menu</h3>
        <div class=" d-flex flex-column gap-4">
            <a href="" class="text-white text-decoration-none">a</a>
        </div>
    </div>
</aside>

    <script>
        $("#cls").on("click", function(){
            $("#al").fadeOut();
        })
        $("#alt").on("click", function(){
            $("#al").fadeIn();
        })
        $("#mm").on("click", function(){
            $("aside").toggleClass("mac");
        })

    </script>