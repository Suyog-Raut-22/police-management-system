<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$case_q = mysqli_query($conn, "
    SELECT c.*, u.name AS officer_name, u.surname AS officer_surname, u.email AS officer_email, u.officer_level
    FROM cases c
    LEFT JOIN users u ON c.assigned_to = u.id
    WHERE c.id=$id
");

if (!$case_q || mysqli_num_rows($case_q) == 0) {
    redirect_with_message("view_cases.php", "error", "Case not found.");
}

$case = mysqli_fetch_assoc($case_q);
$page_title = "Case Details";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Case Details #<?php echo e($case['id']); ?></h1>
<p class="page-subtitle">Full information for the selected police case.</p>

<div class="details-grid">
    <div class="card details-card">
        <div class="details-head">
            <div>
                <h3><?php echo e($case['case_title']); ?></h3>
                <p>Crime Type: <?php echo e($case['crime_type']); ?></p>
            </div>
            <div>
                <?php $cls='pending'; if($case['status']=='In Progress') $cls='progress'; if($case['status']=='Completed') $cls='complete'; ?>
                <span class="badge <?php echo $cls; ?>"><?php echo e($case['status']); ?></span>
            </div>
        </div>

        <div class="details-list">
            <div class="detail-item"><span>Case ID</span><strong>#<?php echo e($case['id']); ?></strong></div>
            <div class="detail-item"><span>Complainant Name</span><strong><?php echo e($case['complainant_name']); ?></strong></div>
            <div class="detail-item"><span>Mobile Number</span><strong><?php echo e($case['mobile']); ?></strong></div>
            <div class="detail-item"><span>Incident Location</span><strong><?php echo e($case['incident_location']); ?></strong></div>
            <div class="detail-item"><span>Priority Marks</span><strong><?php echo e($case['priority_marks']); ?></strong></div>
            <div class="detail-item"><span>Created At</span><strong><?php echo e(date('d M Y, h:i A', strtotime($case['created_at']))); ?></strong></div>
            <div class="detail-item full-width"><span>Assigned Officer</span><strong><?php if ($case['officer_name']) { echo e($case['officer_name'] . ' ' . $case['officer_surname'] . ' (' . $case['officer_level'] . ') - ' . $case['officer_email']); } else { echo 'Not Assigned'; } ?></strong></div>
            <div class="detail-item full-width"><span>Case Description</span><div class="detail-description"><?php echo nl2br(e($case['description'])); ?></div></div>
        </div>

        <div class="detail-actions">
            <a class="btn btn-dark" href="view_cases.php"><i class="fa fa-arrow-left"></i>&nbsp; Back to Cases</a>
            <a class="btn btn-primary" href="edit_case.php?id=<?php echo $case['id']; ?>"><i class="fa fa-pencil"></i>&nbsp; Edit Case</a>
            <a class="btn btn-warning" href="assign_case.php?id=<?php echo $case['id']; ?>"><i class="fa fa-user-plus"></i>&nbsp; Assign Case</a>
        </div>
    </div>
</div>
<?php include("../partials/app_footer.php"); ?>
