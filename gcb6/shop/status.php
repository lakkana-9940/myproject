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
.contt {
    height: 75vh;
    overflow: scroll;

}
.contt::-webkit-scrollbar {
    display:none;
}
</style>


<?php include("../include/nav.php")?>
 <div class="container p-3">
    <div class="contt ">
        <table class="table table-striped">
            <thead class="bg-dark text-white">
                <tr>
                    <td>a</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>a</td>
                </tr>
            </tbody>
        </table>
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