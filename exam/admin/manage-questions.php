<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');

// 1. Get Exam ID from URL
if (!isset($_GET['id'])) {
    header("Location: manage-exams.php");
    exit();
}
$exam_id = $_GET['id'];

// 2. Fetch Exam Title for the Heading
$exam_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT exam_title FROM exams WHERE exam_id = '$exam_id'"));

// 3. Logic: Add New Question
if (isset($_POST['add_ques'])) {
    $question_text = $_POST['question_text']; // Raw text to preserve line breaks
    $opt_a = mysqli_real_escape_string($conn, $_POST['opt_a']);
    $opt_b = mysqli_real_escape_string($conn, $_POST['opt_b']);
    $opt_c = mysqli_real_escape_string($conn, $_POST['opt_c']);
    $opt_d = mysqli_real_escape_string($conn, $_POST['opt_d']);
    $correct = $_POST['correct_option'];

    $stmt = mysqli_prepare($conn, "INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issssss", $exam_id, $question_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage-questions.php?id=$exam_id&msg=added");
        exit();
    }
}

// 4. Logic: Delete Question
if (isset($_GET['delete_id'])) {
    $del_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM questions WHERE ques_id = '$del_id'");
    header("Location: manage-questions.php?id=$exam_id&msg=deleted");
    exit();
}

// 5. Fetch all questions for this exam
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id = '$exam_id' ORDER BY ques_id ASC");

include('../includes/header.php');
?>

<div class="container mt-3">
    <!-- Breadcrumbs for Navigation -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="manage-exams.php">Exams</a></li>
            <li class="breadcrumb-item active">Add Questions</li>
        </ol>
    </nav>

    <h2 class="mb-4 text-dark">Manage Questions for: <span class="text-primary"><?php echo $exam_info['exam_title']; ?></span></h2>

    <div class="row">
        <!-- LEFT COLUMN: Add Question Form -->
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Add New Question</h5>
                    <hr>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Question Text</label>
                            <textarea name="question_text" class="form-control" rows="4" placeholder="Enter Question Text" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <input type="text" name="opt_a" class="form-control" placeholder="Option A" required>
                            </div>
                            <div class="col-6 mb-2">
                                <input type="text" name="opt_b" class="form-control" placeholder="Option B" required>
                            </div>
                            <div class="col-6 mb-2">
                                <input type="text" name="opt_c" class="form-control" placeholder="Option C" required>
                            </div>
                            <div class="col-6 mb-2">
                                <input type="text" name="opt_d" class="form-control" placeholder="Option D" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correct Option</label>
                            <select name="correct_option" class="form-select" required>
                                <option value="a">Option A</option>
                                <option value="b">Option B</option>
                                <option value="c">Option C</option>
                                <option value="d">Option D</option>
                            </select>
                        </div>
                        <button type="submit" name="add_ques" class="btn btn-success w-100 fw-bold">Add to Exam</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Questions List -->
        <div class="col-md-7">
            <h5 class="mb-3">Questions in this Exam</h5>
            
            <?php if(mysqli_num_rows($questions) == 0): ?>
                <div class="alert alert-info text-center">No questions added yet.</div>
            <?php endif; ?>

            <?php while($q = mysqli_fetch_assoc($questions)): ?>
                <div class="card mb-3 shadow-sm border-start border-4 border-primary">
                    <div class="card-body">
                        <p class="mb-2 fw-bold" style="white-space: pre-wrap;"><?php echo nl2br(stripcslashes($q['question_text'])); ?></p>
                        
                        <div class="row g-2 small mb-3">
                            <div class="col-6"><strong>A:</strong> <?php echo $q['option_a']; ?></div>
                            <div class="col-6"><strong>B:</strong> <?php echo $q['option_b']; ?></div>
                            <div class="col-6"><strong>C:</strong> <?php echo $q['option_c']; ?></div>
                            <div class="col-6"><strong>D:</strong> <?php echo $q['option_d']; ?></div>
                        </div>
                        
                        <p class="mb-3 small"><strong>Correct Answer: </strong> <span class="badge bg-success"><?php echo strtoupper($q['correct_option']); ?></span></p>
                        
                        <div class="d-flex gap-2">
                            <a href="edit-questions.php?id=<?php echo $q['ques_id']; ?>&exam_id=<?php echo $exam_id; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="manage-questions.php?id=<?php echo $exam_id; ?>&delete_id=<?php echo $q['ques_id']; ?>" 
                               class="btn btn-outline-danger btn-sm" 
                               onclick="return confirm('Delete this question?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>