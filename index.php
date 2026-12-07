<?php
$page_title = "Police Station Management System";
include("partials/header_root.php");
?>
<div class="hero hero-index">
    <div class="hero-card">
        <div class="login-brand">
            <img src="assets/img/logo.jpg" class="brand-logo" alt="Logo">
            <div>
                <h2>Jalgaon <span style="color:#c44536">Police</span></h2>
            
            </div>
        </div>
        <h1>Police Station Management System</h1>
        
        <div class="grid-2">
            <div class="login-option admin">
                <h3>Admin Login</h3>
                <br><br>
                <a class="btn btn-dark" href="admin/login.php">Go to Admin Login</a>
            </div>
            <div class="login-option user">
                <h3>User / Officer Login</h3>
                <br><br>
                <a class="btn btn-dark" href="user/login.php">Go to Officer Login</a>
            </div>
        </div>

        <div class="card" style="margin-top:24px">
            <h3>Default Login Details</h3>
            <p><strong>Admin:</strong> admin@police.com / Admin123</p>
            <p><strong>Officer:</strong> officer1@police.com / User123</p>
        </div>
    </div>
</div>
<?php include("partials/footer.php"); ?>
