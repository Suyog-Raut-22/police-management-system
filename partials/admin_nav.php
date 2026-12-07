<?php
$current = basename($_SERVER['PHP_SELF']);
$admin_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'admin';
?>
<div class="app-topbar">
    <div class="brand-wrap">
        <h2 class="u-name">
            <img src="../assets/img/logo.jpg" class="brand-logo" alt="Logo">
            <span class="brand-text">Jalgaon <b>Police</b></span>
            <button type="button" id="navToggle" class="nav-toggle"><i class="fa fa-bars" aria-hidden="true"></i></button>
        </h2>
       
    </div>
    <span class="topbar-title">Admin Panel</span>
</div>
<div class="body">
<nav class="side-bar" id="sidebar">
    <div class="user-p">
        <img src="../assets/img/user.png" alt="Admin">
        <h4>@<?php echo e($admin_name); ?></h4>
    </div>
    <ul>
        <li class="<?php echo $current == 'dashboard.php' ? 'active' : ''; ?>"><a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
        <li class="<?php echo $current == 'manage_staff.php' ? 'active' : ''; ?>"><a href="manage_staff.php"><i class="fa fa-users"></i><span>Manage Staff</span></a></li>
        <li class="<?php echo $current == 'add_case.php' ? 'active' : ''; ?>"><a href="add_case.php"><i class="fa fa-plus"></i><span>Add Case</span></a></li>
        <li class="<?php echo in_array($current, ['view_cases.php','edit_case.php','assign_case.php','case_details.php']) ? 'active' : ''; ?>"><a href="view_cases.php"><i class="fa fa-folder-open"></i><span>View Cases</span></a></li>
        <li class="<?php echo $current == 'reports.php' ? 'active' : ''; ?>"><a href="reports.php"><i class="fa fa-bar-chart"></i><span>Reports</span></a></li>
        <li><a href="logout.php"><i class="fa fa-sign-out"></i><span>Logout</span></a></li>
    </ul>
</nav>
<div class="section-1">
