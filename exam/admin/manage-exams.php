<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');

// 1. Logic to Delete an Exam
if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    // Prepared statement for safety
    $del_stmt = mysqli_prepare($conn, "DELETE FROM exams WHERE exam_id = ?");
    mysqli_stmt_bind_param($del_stmt, "i", $id);
    if(mysqli_stmt_execute($del_stmt)){
        echo "<script>alert('Exam deleted successfully!'); window.location='manage-exams.php';</script>";
    }
}

// 2. Logic to Add a New Exam
if(isset($_POST['add_exam'])){
    $title = mysqli_real_escape_string($conn, $_POST['exam_title']);
    $sub_id = $_POST['subject_id'];
    $duration = $_POST['duration'];

    $stmt = mysqli_prepare($conn, "INSERT INTO exams (subject_id, exam_title, exam_duration) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isi", $sub_id, $title, $duration);
    
    if(mysqli_stmt_execute($stmt)){
        echo "<script>alert('Exam created successfully!');</script>";
    }
}

// 3. Fetch Topics for the dropdown
$topics = mysqli_query($conn, "SELECT * FROM subjects");

// 4. Fetch all Exams (joining with subjects table to get the name)
$exams_query = "SELECT exams.*, subjects.subject_name 
                FROM exams 
                JOIN subjects ON exams.subject_id = subjects.subject_id 
                ORDER BY exams.exam_id ASC";
$exams = mysqli_query($conn, $exams_query);

include('../includes/header.php');
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold"><i class="fas fa-file-alt me-2 text-primary"></i>Manage Competitive Exams</h2>
        <p class="text-muted">Create exams and link them to topics like Logical Reasoning or General Awareness.</p>
    </div>
</div>

<div class="row">
    <!-- Left Column: Add Exam Form -->
    <div class="col-md-4">
        <div class="card p-4 shadow-sm mb-4">
            <h4 class="fw-bold mb-3">Create New Test</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Exam Title</label>
                    <input type="text" name="exam_title" class="form-control" placeholder="e.g. Reasoning Mock Tier 1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Select Topic</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">-- Choose Topic --</option>
                        <?php while($t = mysqli_fetch_assoc($topics)) { ?>
                            <option value="<?php echo $t['subject_id']; ?>"><?php echo $t['subject_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Duration (Minutes)</label>
                    <div class="input-group">
                        <input type="number" name="duration" class="form-control" placeholder="e.g. 60" required>
                        <span class="input-group-text">mins</span>
                    </div>
                </div>

                <button type="submit" name="add_exam" class="btn btn-primary w-100 fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>Create Exam
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Exam List Table -->
    <div class="col-md-8">
        <div class="card p-4 shadow-sm">
            <h4 class="fw-bold mb-3">Existing Exams</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Exam Title</th>
                            <th>Topic</th>
                            <th>Time</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($exams) > 0) { 
                            while($e = mysqli_fetch_assoc($exams)) { ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark"><?php echo $e['exam_title']; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark"><?php echo $e['subject_name']; ?></span>
                                </td>
                                <td><?php echo $e['exam_duration']; ?> mins</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="manage-questions.php?id=<?php echo $e['exam_id']; ?>" class="btn btn-sm btn-primary" title="Add Questions">
                                            <i class="fas fa-question-circle me-1"></i> Questions
                                        </a>
                                        <a href="edit-exam.php?id=<?php echo $e['exam_id']; ?>" class="btn btn-sm btn-warning" title="Edit Exam">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="manage-exams.php?delete_id=<?php echo $e['exam_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Deleting this exam will also delete all questions inside it. Continue?')" title="Delete Exam">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } 
                        } else { ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No exams created yet.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>