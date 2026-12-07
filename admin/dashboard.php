<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

$total_cases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases"))['total'];
$pending_cases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Pending'"))['total'];
$progress_cases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='In Progress'"))['total'];
$complete_cases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Completed'"))['total'];

$page_title = "Admin Dashboard";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Admin Dashboard</h1>
<br>
<div class="dashboard">
    <a class="dashboard-item" href="view_cases.php"><i class="fa fa-folder-open"></i><span class="count"><?php echo e($total_cases); ?></span><span class="label">All Cases</span></a>
    <a class="dashboard-item" href="view_cases.php"><i class="fa fa-exclamation-triangle"></i><span class="count"><?php echo e($pending_cases); ?></span><span class="label">Pending</span></a>
    <a class="dashboard-item" href="view_cases.php"><i class="fa fa-spinner"></i><span class="count"><?php echo e($progress_cases); ?></span><span class="label">In Progress</span></a>
    <a class="dashboard-item" href="view_cases.php"><i class="fa fa-check-square-o"></i><span class="count"><?php echo e($complete_cases); ?></span><span class="label">Completed</span></a>
</div>

<div class="content-grid">
    <div class="card">
        <h3>Quick Links</h3>
        <div class="quick-links">
            <a class="btn btn-primary" href="add_case.php">Add Case</a>
            <a class="btn btn-success" href="view_cases.php">View Cases</a>
            <a class="btn btn-dark" href="view_cases.php">Open Full Case View</a>
            <a class="btn btn-warning" href="manage_staff.php">Manage Staff</a>
            <a class="btn btn-secondary" href="reports.php">Open Reports</a>
        </div>
    </div>
    
</div>
<?php include("../partials/app_footer.php"); ?>
