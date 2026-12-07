<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM cases WHERE id=$id");
    redirect_with_message("view_cases.php", "success", "Case deleted successfully.");
}

$cases = mysqli_query($conn, "
    SELECT c.*, u.name AS officer_name, u.surname AS officer_surname, u.officer_level
    FROM cases c
    LEFT JOIN users u ON c.assigned_to = u.id
    ORDER BY c.id DESC
");

$page_title = "View Cases";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">All Cases</h1>
<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success"><?php echo e($_GET['success']); ?></div>
<?php } ?>
<?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-error"><?php echo e($_GET['error']); ?></div>
<?php } ?>
<div class="card table-card">
    <div class="table-head"><h3>Case Management Table</h3></div>
    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th><th>Case Title</th><th>Complainant</th><th>Crime Type</th><th>Location</th><th>Priority</th><th>Status</th><th>Assigned Officer</th><th>Action</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($cases)) { ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['case_title']); ?></td>
                    <td><?php echo e($row['complainant_name']); ?><br><span class="small"><?php echo e($row['mobile']); ?></span></td>
                    <td><?php echo e($row['crime_type']); ?></td>
                    <td><?php echo e($row['incident_location']); ?></td>
                    <td><?php echo e($row['priority_marks']); ?></td>
                    <td><?php $cls='pending'; if($row['status']=='In Progress') $cls='progress'; if($row['status']=='Completed') $cls='complete'; ?><span class="badge <?php echo $cls; ?>"><?php echo e($row['status']); ?></span></td>
                    <td><?php if ($row['officer_name']) { echo e($row['officer_name'] . ' ' . $row['officer_surname'] . ' (' . $row['officer_level'] . ')'); } else { echo 'Not Assigned'; } ?></td>
                    <td class="actions">
                        <a class="btn btn-success" href="case_details.php?id=<?php echo $row['id']; ?>">View Details</a>
                        <a class="btn btn-primary" href="edit_case.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a class="btn btn-warning" href="assign_case.php?id=<?php echo $row['id']; ?>">Assign</a>
                        <a class="btn btn-danger" href="view_cases.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this case?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include("../partials/app_footer.php"); ?>
