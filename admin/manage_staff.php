<?php
session_start();
include("../config/db.php");
include("../config/auth.php");
include("../config/functions.php");
require_admin();

if (isset($_POST['add_staff'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $surname = mysqli_real_escape_string($conn, $_POST['surname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = mysqli_real_escape_string($conn, $_POST['officer_level']);

    mysqli_query($conn, "INSERT INTO users (name, surname, email, password, officer_level) VALUES ('$name','$surname','$email','$password','$level')");
    redirect_with_message("manage_staff.php", "success", "Officer added successfully.");
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    redirect_with_message("manage_staff.php", "success", "Officer deleted successfully.");
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

$page_title = "Manage Staff";
include("../partials/header.php");
include("../partials/admin_nav.php");
?>
<h1 class="page-title">Manage Staff</h1>
<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success"><?php echo e($_GET['success']); ?></div>
<?php } ?>
<div class="content-grid">
    <div class="card">
        <h3>Add Officer / User</h3>
        <form method="post">
            <div class="row">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Surname</label>
                    <input type="text" name="surname" required>
                </div>
            </div>
            <div class="row">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" required>
                </div>
            </div>
            <div class="form-group">
                <label>Officer Level</label>
                <select name="officer_level" required>
                    <option value="">Select Level</option>
                    <option>Constable</option>
                    <option>Sub Inspector</option>
                    <option>Inspector</option>
                    <option>Senior Inspector</option>
                </select>
            </div>
            <button type="submit" name="add_staff" class="btn btn-primary">Add Officer</button>
        </form>
    </div>
    
</div>

<div class="card table-card">
    <div class="table-head"><h3>Staff List</h3></div>
    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Email</th>
                <th>Officer Level</th>
                <th>Action</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($users)) { ?>
                <tr>
                    <td><?php echo e($row['id']); ?></td>
                    <td><?php echo e($row['name']); ?></td>
                    <td><?php echo e($row['surname']); ?></td>
                    <td><?php echo e($row['email']); ?></td>
                    <td><?php echo e($row['officer_level']); ?></td>
                    <td class="actions"><a class="btn btn-danger" href="manage_staff.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this officer?')">Delete</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include("../partials/app_footer.php"); ?>
