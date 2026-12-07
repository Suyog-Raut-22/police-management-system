<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

$monthly = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())"))['total'];
$yearly = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE YEAR(created_at)=YEAR(CURDATE())"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Pending'"))['total'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='In Progress'"))['total'];
$complete = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status='Completed'"))['total'];

$page_title = "Reports";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Reports</h1>
<div class="dashboard">
    <div class="dashboard-item"><i class="fa fa-calendar"></i><span class="count"><?php echo e($monthly); ?></span><span class="label">This Month</span></div>
    <div class="dashboard-item"><i class="fa fa-calendar-check-o"></i><span class="count"><?php echo e($yearly); ?></span><span class="label">This Year</span></div>
    <div class="dashboard-item"><i class="fa fa-exclamation-circle"></i><span class="count"><?php echo e($pending); ?></span><span class="label">Pending</span></div>
    <div class="dashboard-item"><i class="fa fa-check-circle"></i><span class="count"><?php echo e($complete); ?></span><span class="label">Completed</span></div>
</div>
<div class="card" style="margin-top:26px;max-width:760px">
    <h3>Printable Report Summary</h3>
    <p><strong>Total monthly cases:</strong> <?php echo e($monthly); ?></p>
    <p><strong>Total yearly cases:</strong> <?php echo e($yearly); ?></p>
    <p><strong>Pending cases:</strong> <?php echo e($pending); ?></p>
    <p><strong>In Progress cases:</strong> <?php echo e($progress); ?></p>
    <p><strong>Completed cases:</strong> <?php echo e($complete); ?></p>
    <button class="btn btn-dark" onclick="window.print()" style="margin-top:14px">Print Report</button>
</div>
<?php include("../partials/app_footer.php"); ?>
