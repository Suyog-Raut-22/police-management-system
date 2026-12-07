<?php
session_start();
include("../config/db.php");
include("../config/functions.php");

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    if ($q && mysqli_num_rows($q) == 1) {
        $user = mysqli_fetch_assoc($q);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid user email or password.";
}

$page_title = "User Login";
include("../partials/header.php");
?>
<div class="login-page login-user">
    <div class="login-card">
        <div class="login-brand">
            <img src="../assets/img/logo.jpg" class="brand-logo1" alt="Logo">
            <div>
                <h2>Jalgaon <span style="color:#c44536">Police</span></h2>
                <br>
            </div>
        </div>
        <h3 style="margin:10px 0 16px">Officer Login</h3>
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
            <button type="submit" name="login" class="btn btn-success" style="margin-top:4px">Login</button>
        </form>
        <p class="small" style="margin-top:15px">Default: officer1@police.com / User123</p>
        <div class="login-links">
            <a class="btn btn-dark" href="../index.php">Home</a>
            <a class="btn btn-primary" href="../admin/login.php">Admin Login</a>
        </div>
    </div>
</div>
<?php include("../partials/footer.php"); ?>
