<?php
$current = basename($_SERVER['PHP_SELF']);
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'officer';
?>
<div class="app-topbar">
    <div class="brand-wrap">
        <h2 class="u-name">
            <img src="../assets/img/logo.jpg" class="brand-logo" alt="Logo">
            <span class="brand-text">Jalgaon <b>Police</b></span>
            <button type="button" id="navToggle" class="nav-toggle"><i class="fa fa-bars" aria-hidden="true"></i></button>
        </h2>
        
    </div>
    <span class="topbar-title">Officer Panel</span>
</div>
<div class="body">
<nav class="side-bar" id="sidebar">
    <div class="user-p">
        <img src="../assets/img/user.png" alt="Officer">
        <h4>@<?php echo e($user_name); ?></h4>
    </div>
    <ul>
        <li class="<?php echo $current == 'dashboard.php' ? 'active' : ''; ?>"><a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
        <li class="<?php echo in_array($current, ['my_cases.php','edit_case.php','case_details.php']) ? 'active' : ''; ?>"><a href="my_cases.php"><i class="fa fa-briefcase"></i><span>My Cases</span></a></li>
        <li><a href="logout.php"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
    </ul>
</nav>
<div class="section-1">
