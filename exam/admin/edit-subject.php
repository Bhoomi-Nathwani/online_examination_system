<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');
include('../includes/header.php');

// 1. Get the ID from the URL
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch current details
    $stmt = mysqli_prepare($conn, "SELECT * FROM subjects WHERE subject_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $subject = mysqli_fetch_assoc($result);

    if(!$subject) {
        die("Subject not found!");
    }
}

// 2. Logic to Update the Subject
if(isset($_POST['update_subject'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $sub_id = $_POST['subject_id'];

    $update_stmt = mysqli_prepare($conn, "UPDATE subjects SET subject_name = ? WHERE subject_id = ?");
    mysqli_stmt_bind_param($update_stmt, "si", $new_name, $sub_id);

    if(mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Topic updated successfully!'); window.location='manage-subjects.php';</script>";
    } else {
        echo "<script>alert('Error updating topic!');</script>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h3>Edit Topic</h3>
            <hr>
            <form method="POST">
                <!-- Hidden input to keep track of which ID we are editing -->
                <input type="hidden" name="subject_id" value="<?php echo $subject['subject_id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label">Topic Name</label>
                    <input type="text" name="subject_name" class="form-control" 
                           value="<?php echo $subject['subject_name']; ?>" required>
                </div>
                
                <button type="submit" name="update_subject" class="btn btn-success">Update Topic</button>
                <a href="manage-subjects.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>