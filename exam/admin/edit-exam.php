<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');
include('../includes/header.php');

// 1. Get Exam ID from URL and fetch current data
if(isset($_GET['id'])) {
    $exam_id = $_GET['id'];
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM exams WHERE exam_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $exam_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $exam = mysqli_fetch_assoc($result);

    if(!$exam) {
        die("Exam not found!");
    }
}

// 2. Logic to Update the Exam
if(isset($_POST['update_exam'])) {
    $new_title = mysqli_real_escape_string($conn, $_POST['exam_title']);
    $new_sub_id = $_POST['subject_id'];
    $new_duration = $_POST['duration'];
    $id_to_update = $_POST['exam_id'];

    $update_stmt = mysqli_prepare($conn, "UPDATE exams SET subject_id = ?, exam_title = ?, exam_duration = ? WHERE exam_id = ?");
    mysqli_stmt_bind_param($update_stmt, "isii", $new_sub_id, $new_title, $new_duration, $id_to_update);

    if(mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Exam updated successfully!'); window.location='manage-exams.php';</script>";
    } else {
        echo "<script>alert('Error updating exam!');</script>";
    }
}

// 3. Fetch all subjects to populate the dropdown
$subjects = mysqli_query($conn, "SELECT * FROM subjects");
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h3 class="text-primary">Edit Exam Details</h3>
            <hr>
            <form method="POST">
                <!-- Hidden Exam ID -->
                <input type="hidden" name="exam_id" value="<?php echo $exam['exam_id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Exam Title</label>
                    <input type="text" name="exam_title" class="form-control" 
                           value="<?php echo $exam['exam_title']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Exam Topic (Subject)</label>
                    <select name="subject_id" class="form-select" required>
                        <?php while($s = mysqli_fetch_assoc($subjects)) { ?>
                            <option value="<?php echo $s['subject_id']; ?>" 
                                <?php if($s['subject_id'] == $subject_id['subject_id']) echo 'selected'; ?>>
                                <?php echo $s['subject_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Duration (Minutes)</label>
                    <input type="number" name="duration" class="form-control" 
                           value="<?php echo $exam['exam_duration']; ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="update_exam" class="btn btn-success">Update Exam</button>
                    <a href="manage-exams.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>