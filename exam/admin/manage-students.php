<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');
include('../includes/header.php');

// Delete Logic
if(isset($_GET['delete_user'])){
    $u_id = $_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM users WHERE user_id = '$u_id' AND role = 'student'");
    header("Location: manage-students.php");
}

$students = mysqli_query($conn, "SELECT * FROM users WHERE role = 'student' ORDER BY created_at ASC");
?>

<h3>Registered Students</h3>
<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Registered On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($s = mysqli_fetch_assoc($students)) { ?>
        <tr>
            <td><?php echo $s['full_name']; ?></td>
            <td><?php echo $s['email']; ?></td>
            <td><?php echo $s['created_at']; ?></td>
            <td>
                <a href="manage-students.php?delete_user=<?php echo $s['user_id']; ?>" 
                   class="btn btn-danger btn-sm" onclick="return confirm('Remove this student?')">Delete Account</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include('../includes/footer.php'); ?>