<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$case_q = mysqli_query($conn, "SELECT * FROM cases WHERE id=$id");
if (!$case_q || mysqli_num_rows($case_q) == 0) {
    redirect_with_message("view_cases.php", "error", "Case not found.");
}
$case = mysqli_fetch_assoc($case_q);

if (isset($_POST['update_case'])) {
    $case_title = mysqli_real_escape_string($conn, $_POST['case_title']);
    $complainant_name = mysqli_real_escape_string($conn, $_POST['complainant_name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $crime_type = mysqli_real_escape_string($conn, $_POST['crime_type']);
    $incident_location = mysqli_real_escape_string($conn, $_POST['incident_location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $marks = (int)$_POST['priority_marks'];

    mysqli_query($conn, "UPDATE cases SET case_title='$case_title', complainant_name='$complainant_name', mobile='$mobile', crime_type='$crime_type', incident_location='$incident_location', description='$description', status='$status', priority_marks=$marks WHERE id=$id");
    redirect_with_message("view_cases.php", "success", "Case updated successfully.");
}

$page_title = "Edit Case";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Edit Case #<?php echo e($case['id']); ?></h1>
<div class="card">
    <form method="post">
        <div class="row">
            <div class="form-group"><label>Case Title</label><input type="text" name="case_title" value="<?php echo e($case['case_title']); ?>" required></div>
            <div class="form-group"><label>Complainant Name</label><input type="text" name="complainant_name" value="<?php echo e($case['complainant_name']); ?>" required></div>
        </div>
        <div class="row">
            <div class="form-group"><label>Mobile</label><input type="text" name="mobile" value="<?php echo e($case['mobile']); ?>" required></div>
            <div class="form-group"><label>Crime Type</label><input type="text" name="crime_type" value="<?php echo e($case['crime_type']); ?>" required></div>
        </div>
        <div class="row">
            <div class="form-group"><label>Incident Location</label><input type="text" name="incident_location" value="<?php echo e($case['incident_location']); ?>" required></div>
            <div class="form-group"><label>Priority Marks</label><input type="number" name="priority_marks" value="<?php echo e($case['priority_marks']); ?>" min="1" max="100" required></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" required><?php echo e($case['description']); ?></textarea></div>
        <div class="form-group"><label>Status</label>
            <select name="status" required>
                <option value="Pending" <?php if($case['status']=="Pending") echo "selected"; ?>>Pending</option>
                <option value="In Progress" <?php if($case['status']=="In Progress") echo "selected"; ?>>In Progress</option>
                <option value="Completed" <?php if($case['status']=="Completed") echo "selected"; ?>>Completed</option>
            </select>
        </div>
        <button type="submit" name="update_case" class="btn btn-primary">Update Case</button>
    </form>
</div>
<?php include("../partials/app_footer.php"); ?>
