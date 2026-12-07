<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_user();

$user_id = (int)$_SESSION['user_id'];
$cases = mysqli_query($conn, "SELECT * FROM cases WHERE assigned_to=$user_id ORDER BY id DESC");

$page_title = "My Cases";
include("../partials/header.php");
include("../partials/user_nav.php");
?>
<h1 class="page-title">My Assigned Cases</h1>
<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success"><?php echo e($_GET['success']); ?></div>
<?php } ?>
<?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-error"><?php echo e($_GET['error']); ?></div>
<?php } ?>
<div class="card table-card">
    <div class="table-head"><h3>Officer Cases Table</h3></div>
    <div class="table-responsive">
        <table>
            <tr><th>ID</th><th>Case Title</th><th>Complainant</th><th>Location</th><th>Priority</th><th>Status</th><th>Action</th></tr>
            <?php while($row = mysqli_fetch_assoc($cases)) { ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['case_title']); ?></td>
                    <td><?php echo e($row['complainant_name']); ?></td>
                    <td><?php echo e($row['incident_location']); ?></td>
                    <td><?php echo e($row['priority_marks']); ?></td>
                    <td><?php $cls='pending'; if($row['status']=='In Progress') $cls='progress'; if($row['status']=='Completed') $cls='complete'; ?><span class="badge <?php echo $cls; ?>"><?php echo e($row['status']); ?></span></td>
                    <td class="actions"><a class="btn btn-success" href="case_details.php?id=<?php echo $row['id']; ?>">View Full Info</a> <a class="btn btn-primary" href="edit_case.php?id=<?php echo $row['id']; ?>">Edit / Update</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include("../partials/app_footer.php"); ?>
