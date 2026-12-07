<?php
session_start();
include("../config/db.php");
include("../config/functions.php");

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email' LIMIT 1");
    if ($q && mysqli_num_rows($q) == 1) {
        $admin = mysqli_fetch_assoc($q);
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid admin email or password.";
}

$page_title = "Admin Login";
include("../partials/header.php");
?>
<div class="login-page login-admin">
    <div class="login-card">
        <div class="login-brand">
            <img src="../assets/img/logo.jpg" class="brand-logo1" alt="Logo">
            <div>
                <h2>Jalgaon <span style="color:#c44536">Police</span></h2>
               <br>
            </div>
        </div>
        <h3 style="margin:10px 0 16px">Admin Login</h3>
        <?php if ($error != "") { ?>
            <div class="alert alert-error"><?php echo e($error); ?></div>
        <?php } ?>
        <form method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="margin-top:4px">Login</button>
        </form>
        <p class="small" style="margin-top:15px">Default: admin@police.com / Admin123</p>
        <div class="login-links">
            <a class="btn btn-dark" href="../index.php">Home</a>
            <a class="btn btn-success" href="../user/login.php">Officer Login</a>
        </div>
    </div>
</div>
<?php include("../partials/footer.php"); ?>
