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
$officers = mysqli_query($conn, "SELECT id, name, surname, officer_level FROM users ORDER BY name ASC");

if (isset($_POST['assign_case'])) {
    $assigned_to = $_POST['assigned_to'] === "" ? "NULL" : (int)$_POST['assigned_to'];
    mysqli_query($conn, "UPDATE cases SET assigned_to=$assigned_to WHERE id=$id");
    redirect_with_message("view_cases.php", "success", "Case assigned successfully.");
}

$page_title = "Assign Case";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Assign Case #<?php echo e($case['id']); ?></h1>
<div class="card" style="max-width:760px">
    <p><strong>Case Title:</strong> <?php echo e($case['case_title']); ?></p>
    <p><strong>Crime Type:</strong> <?php echo e($case['crime_type']); ?></p>
    <p><strong>Location:</strong> <?php echo e($case['incident_location']); ?></p>
    <form method="post" style="margin-top:16px">
        <div class="form-group">
            <label>Select Officer</label>
            <select name="assigned_to">
                <option value="">Not Assigned</option>
                <?php while($officer = mysqli_fetch_assoc($officers)) { ?>
                    <option value="<?php echo $officer['id']; ?>" <?php if($case['assigned_to'] == $officer['id']) echo "selected"; ?>><?php echo e($officer['name'] . " " . $officer['surname'] . " (" . $officer['officer_level'] . ")"); ?></option>
                <?php } ?>
            </select>
        </div>
        <button type="submit" name="assign_case" class="btn btn-primary">Save Assignment</button>
    </form>
</div>
<?php include("../partials/app_footer.php"); ?>
