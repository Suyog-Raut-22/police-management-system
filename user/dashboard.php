<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_user();

$user_id = (int)$_SESSION['user_id'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE assigned_to=$user_id"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE assigned_to=$user_id AND status='Pending'"))['total'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE assigned_to=$user_id AND status='In Progress'"))['total'];
$complete = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE assigned_to=$user_id AND status='Completed'"))['total'];
$cases = mysqli_query($conn, "SELECT * FROM cases WHERE assigned_to=$user_id ORDER BY id DESC");

$page_title = "Officer Dashboard";
include("../partials/header.php");
include("../partials/user_nav.php");
?>
<h1 class="page-title">Officer Dashboard</h1>
<br>
<div class="dashboard">
    <a class="dashboard-item" href="my_cases.php"><i class="fa fa-briefcase"></i><span class="count"><?php echo e($total); ?></span><span class="label">My Cases</span></a>
    <a class="dashboard-item" href="my_cases.php"><i class="fa fa-exclamation-triangle"></i><span class="count"><?php echo e($pending); ?></span><span class="label">Pending</span></a>
    <a class="dashboard-item" href="my_cases.php"><i class="fa fa-spinner"></i><span class="count"><?php echo e($progress); ?></span><span class="label">In Progress</span></a>
    <a class="dashboard-item" href="my_cases.php"><i class="fa fa-check-square-o"></i><span class="count"><?php echo e($complete); ?></span><span class="label">Completed</span></a>
</div>
<div class="card" style="margin-top:26px">
    <h3>Recently Assigned Cases</h3>
    <div class="table-responsive">
        <table>
            <tr><th>ID</th><th>Case Title</th><th>Crime Type</th><th>Status</th><th>Action</th></tr>
            <?php while($row = mysqli_fetch_assoc($cases)) { ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['case_title']); ?></td>
                    <td><?php echo e($row['crime_type']); ?></td>
                    <td><?php $cls='pending'; if($row['status']=='In Progress') $cls='progress'; if($row['status']=='Completed') $cls='complete'; ?><span class="badge <?php echo $cls; ?>"><?php echo e($row['status']); ?></span></td>
                    <td class="actions"><a class="btn btn-success" href="case_details.php?id=<?php echo $row['id']; ?>">View Full Info</a> <a class="btn btn-primary" href="edit_case.php?id=<?php echo $row['id']; ?>">Update</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include("../partials/app_footer.php"); ?>
