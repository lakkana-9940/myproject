<style>
    .list-group-item {
        background: transparent;
        border: solid 1px transparent;
        color: white;
    }
    .list-group-item:hover {
        background: transparent;
        border: solid 1px white;
        color: white;
    }
    .acc {
        background: white;
        border: solid 1px white;
        color: var(--bs-dark);
    }
</style>
<aside class="p-3 bg-dark d-flex justify-content-between gap-3 flex-column">
            <div class="d-flex flex-column gap-3">
                <h3 class="text-white">Admin<span class="text-warning"> Manage 🔧</span></h3>
                <div class="list-group">
                    <a href="../admin/admin_u.php" class="list-group-item adu">จัดการสมาชิก</a>
                </div>
                <div class="list-group">
                    <a href="../admin/admin_i.php" class="list-group-item adi">จัดการข่าวสาร</a>
                </div>
                <div class="list-group">
                    <a href="../admin/admin_d.php" class="list-group-item add">จัดการการโดเนท</a>
                </div>
                <div class="list-group">
                    <a href="../admin/admin_e.php" class="list-group-item ade">จัดการการรับซื้อ</a>
                </div>
            </div>
            <div class="d-flex flex-column gap-3">
                <div class="">
                    <a href="../user/index.php">
                        <button class="btn btn-outline-light w-100">หน้าหลัก</button>
                    </a>
                </div>
                <div class="">
                    <a href="../conn/logout.php">
                        <button class="btn btn-danger w-100">ออกจากระบบ</button>
                    </a>
                </div>
            </div>
        </aside>


<script>
    $(function(){
        if(location.pathname.endsWith("admin_u.php")) $(".adu").addClass("acc");
        if(location.pathname.endsWith("admin_i.php")) $(".adi").addClass("acc");
        if(location.pathname.endsWith("admin_d.php")) $(".add").addClass("acc");
        if(location.pathname.endsWith("admin_e.php")) $(".ade").addClass("acc");
        
    })
</script>