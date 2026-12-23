<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('student');
include('../includes/header.php');

$exam_id = $_GET['exam_id'];
$user_id = $_SESSION['user_id'];

// Fetch questions and the student's saved answers
$query = "SELECT q.*, ua.selected_option
          FROM questions q
          LEFT JOIN user_answers ua ON ua.ua_id = (
              SELECT MAX(ua2.ua_id)
              FROM user_answers ua2
              WHERE ua2.ques_id = q.ques_id
                AND ua2.exam_id = q.exam_id
                AND ua2.user_id = '$user_id'
          )
          WHERE q.exam_id = '$exam_id'
          ORDER BY q.ques_id ASC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Review Your Answers</h2>
        <a href="results.php" class="btn btn-secondary">Back to Results</a>
    </div>

    <div class="alert alert-info shadow-sm">
        <i class="bi bi-info-circle-fill"></i> <strong>Answer Review:</strong> Your wrong answers are shown in red with a <strong>✕</strong>, while the correct answer is shown in green with a <strong>✓</strong>.
    </div>

    <?php $qIndex = 0; while($q = mysqli_fetch_assoc($result)) { $qIndex++; 
        $isCorrect = ($q['selected_option'] == $q['correct_option']);
        $hasAnswer = !empty($q['selected_option']);
    ?>
        <div class="card mb-4 shadow-sm review-card <?php echo $isCorrect ? 'border-success' : ($hasAnswer ? 'border-danger' : 'border-warning'); ?>">
            <div class="card-body">
                <?php
                // The database may already contain Q1., Q2., etc.
                // Remove that stored prefix so the UI shows the question number only once.
                $cleanQuestion = preg_replace('/^\s*(?:Q\s*)+\d+\s*[.:\-]?\s*/i', '', stripcslashes($q['question_text']));
                ?>
                <h5 class="card-title mb-3">
                    <span class="question-number">Q<?php echo $qIndex; ?>.</span>
                    <?php echo nl2br(htmlspecialchars($cleanQuestion)); ?>
                </h5>
                
                <div class="mt-3">
                    <?php 
                    $options = ['a' => $q['option_a'], 'b' => $q['option_b'], 'c' => $q['option_c'], 'd' => $q['option_d']];
                    
                    foreach($options as $key => $value) {
                        $btnClass = "answer-option";
                        $icon = "";
                        $label = "";

                        // Correct answer: ALWAYS green with check icon
                        if ($key == $q['correct_option']) {
                            $btnClass .= " correct-answer";
                            $icon = '<span class="answer-icon correct-icon">✓</span>';
                            $label = ($key == $q['selected_option']) ? ' <span class="answer-label">Your Answer • Correct Answer</span>' : ' <span class="answer-label">Correct Answer</span>';
                        }

                        // Student selected a WRONG answer: red with X icon
                        if ($key == $q['selected_option'] && $key != $q['correct_option']) {
                            $btnClass .= " wrong-answer";
                            $icon = '<span class="answer-icon wrong-icon">✕</span>';
                            $label = ' <span class="answer-label">Your Answer • Wrong</span>';
                        }
                        ?>
                        <div class="p-3 mb-2 border rounded <?php echo $btnClass; ?>">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div><strong><?php echo strtoupper($key); ?>:</strong> <?php echo htmlspecialchars($value); ?><?php echo $label; ?></div>
                                <?php echo $icon; ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<style>
.review-card { border-width: 2px !important; border-radius: 16px; }
.answer-option { background: #fff; transition: all .2s ease; font-size: 16px; }
.answer-option:hover { transform: translateX(3px); }
.correct-answer { background: #d1e7dd !important; border-color: #198754 !important; color: #0f5132; font-weight: 600; }
.wrong-answer { background: #f8d7da !important; border-color: #dc3545 !important; color: #842029; font-weight: 600; }
.answer-icon { width: 30px; height: 30px; min-width: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 19px; font-weight: 800; }
.correct-icon { background: #198754; }
.wrong-icon { background: #dc3545; }
.answer-label { margin-left: 8px; font-size: 13px; font-weight: 700; }
.question-number { color: #0d6efd; font-weight: 800; }
</style>
<?php include('../includes/footer.php'); ?>