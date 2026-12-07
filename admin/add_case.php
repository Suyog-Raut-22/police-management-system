<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

$officers = mysqli_query($conn, "SELECT id, name, surname, officer_level FROM users ORDER BY name ASC");

if (isset($_POST['save_case'])) {
    $case_title = mysqli_real_escape_string($conn, $_POST['case_title']);
    $complainant_name = mysqli_real_escape_string($conn, $_POST['complainant_name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $crime_type = mysqli_real_escape_string($conn, $_POST['crime_type']);
    $incident_location = mysqli_real_escape_string($conn, $_POST['incident_location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $marks = (int)$_POST['priority_marks'];
    $assigned_to = $_POST['assigned_to'] === "" ? "NULL" : (int)$_POST['assigned_to'];

    mysqli_query($conn, "INSERT INTO cases (case_title, complainant_name, mobile, crime_type, incident_location, description, status, priority_marks, assigned_to, created_at) VALUES ('$case_title','$complainant_name','$mobile','$crime_type','$incident_location','$description','$status',$marks,$assigned_to,NOW())");
    redirect_with_message("add_case.php", "success", "Case added successfully.");
}

$page_title = "Add Case";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Add New Case</h1>
<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success"><?php echo e($_GET['success']); ?></div>
<?php } ?>
<div class="card">
    <form method="post">
        <div class="row">
            <div class="form-group">
                <label>Case Title</label>
                <input type="text" name="case_title" required>
            </div>
            <div class="form-group">
                <label>Complainant Name</label>
                <input type="text" name="complainant_name" required>
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Mobile</label>
                <input type="text" name="mobile" required>
            </div>
            <div class="form-group">
                <label>Crime Type</label>
                <input type="text" name="crime_type" required>
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Incident Location</label>
                <input type="text" name="incident_location" required>
            </div>
            <div class="form-group">
                <label>Priority Marks</label>
                <input type="number" name="priority_marks" min="1" max="100" value="10" required>
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required></textarea>
        </div>
        <div class="row">
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <div class="form-group">
                <label>Assign Officer</label>
                <select name="assigned_to">
                    <option value="">Not Assigned</option>
                    <?php mysqli_data_seek($officers, 0); while($officer = mysqli_fetch_assoc($officers)) { ?>
                        <option value="<?php echo $officer['id']; ?>"><?php echo e($officer['name'] . " " . $officer['surname'] . " (" . $officer['officer_level'] . ")"); ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <button type="submit" name="save_case" class="btn btn-primary">Save Case</button>
    </form>
</div>
<?php include("../partials/app_footer.php"); ?>
