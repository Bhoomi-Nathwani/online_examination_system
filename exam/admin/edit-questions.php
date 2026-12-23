<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');
include('../includes/header.php');

// 1. Get IDs from URL
// 'id' is the unique question ID, 'exam_id' is used to redirect back to the correct exam list
if (!isset($_GET['id']) || !isset($_GET['exam_id'])) {
    header("Location: manage-exams.php");
    exit();
}

$ques_id = $_GET['id'];
$exam_id = $_GET['exam_id'];

// 2. Fetch current question details
$stmt = mysqli_prepare($conn, "SELECT * FROM questions WHERE ques_id = ?");
mysqli_stmt_bind_param($stmt, "i", $ques_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$q = mysqli_fetch_assoc($result);

if (!$q) {
    die("Question not found!");
}

// 3. Logic: Update Question
if (isset($_POST['update_ques'])) {
    $text = $_POST['question_text']; // Raw text to preserve formatting
    $a = mysqli_real_escape_string($conn, $_POST['opt_a']);
    $b = mysqli_real_escape_string($conn, $_POST['opt_b']);
    $c = mysqli_real_escape_string($conn, $_POST['opt_c']);
    $d = mysqli_real_escape_string($conn, $_POST['opt_d']);
    $correct = $_POST['correct_option'];

    $update_stmt = mysqli_prepare($conn, "UPDATE questions SET question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=? WHERE ques_id=?");
    mysqli_stmt_bind_param($update_stmt, "ssssssi", $text, $a, $b, $c, $d, $correct, $ques_id);

    if (mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Question Updated Successfully!'); window.location='manage-questions.php?id=$exam_id';</script>";
    } else {
        echo "<script>alert('Error updating question!');</script>";
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Question</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Question Text</label>
                            <!-- We use stripcslashes so the admin doesn't see extra backslashes in the editor -->
                            <textarea name="question_text" class="form-control" rows="5" required><?php echo stripcslashes($q['question_text']); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Option A</label>
                                <input type="text" name="opt_a" class="form-control" value="<?php echo $q['option_a']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Option B</label>
                                <input type="text" name="opt_b" class="form-control" value="<?php echo $q['option_b']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Option C</label>
                                <input type="text" name="opt_c" class="form-control" value="<?php echo $q['option_c']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Option D</label>
                                <input type="text" name="opt_d" class="form-control" value="<?php echo $q['option_d']; ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Correct Option</label>
                            <select name="correct_option" class="form-select w-50">
                                <option value="a" <?php if($q['correct_option'] == 'a') echo 'selected'; ?>>Option A</option>
                                <option value="b" <?php if($q['correct_option'] == 'b') echo 'selected'; ?>>Option B</option>
                                <option value="c" <?php if($q['correct_option'] == 'c') echo 'selected'; ?>>Option C</option>
                                <option value="d" <?php if($q['correct_option'] == 'd') echo 'selected'; ?>>Option D</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="update_ques" class="btn btn-success px-4">Update Question</button>
                            <a href="manage-questions.php?id=<?php echo $exam_id; ?>" class="btn btn-secondary px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>