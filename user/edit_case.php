<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_user();

$user_id = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$case_q = mysqli_query($conn, "SELECT * FROM cases WHERE id=$id AND assigned_to=$user_id");
if (!$case_q || mysqli_num_rows($case_q) == 0) {
    redirect_with_message("my_cases.php", "error", "Case not found or not assigned to you.");
}
$case = mysqli_fetch_assoc($case_q);

if (isset($_POST['update_case'])) {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE cases SET description='$description', status='$status' WHERE id=$id AND assigned_to=$user_id");
    redirect_with_message("my_cases.php", "success", "Case updated successfully.");
}

$page_title = "Update Case";
include("../partials/header.php");
include("../partials/user_nav.php");
?>
<h1 class="page-title">Update My Case #<?php echo e($case['id']); ?></h1>
<div class="card" style="max-width:840px">
    <p><strong>Case Title:</strong> <?php echo e($case['case_title']); ?></p>
    <p><strong>Crime Type:</strong> <?php echo e($case['crime_type']); ?></p>
    <p><strong>Location:</strong> <?php echo e($case['incident_location']); ?></p>
    <p><strong>Complainant:</strong> <?php echo e($case['complainant_name']); ?></p>
    <form method="post" style="margin-top:14px">
        <div class="form-group">
            <label>Description / Investigation Update</label>
            <textarea name="description" required><?php echo e($case['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="Pending" <?php if($case['status']=="Pending") echo "selected"; ?>>Pending</option>
                <option value="In Progress" <?php if($case['status']=="In Progress") echo "selected"; ?>>In Progress</option>
                <option value="Completed" <?php if($case['status']=="Completed") echo "selected"; ?>>Completed</option>
            </select>
        </div>
        <button type="submit" name="update_case" class="btn btn-success">Save Update</button>
    </form>
</div>
<?php include("../partials/app_footer.php"); ?>
