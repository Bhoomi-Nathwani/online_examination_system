<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('student');
include('../includes/header.php');

$exam_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// 1. Fetch Exam Details
$exam_query = mysqli_query($conn, "SELECT * FROM exams WHERE exam_id = '$exam_id'");
$exam = mysqli_fetch_assoc($exam_query);

// 2. Timer Logic (Session Recovery)
$duration_seconds = $exam['exam_duration'] * 60;
if (!isset($_SESSION['exam_id']) || $_SESSION['exam_id'] != $exam_id) {
    $_SESSION['exam_id'] = $exam_id;
    $_SESSION['end_time'] = time() + $duration_seconds;
}
$remaining_seconds = $_SESSION['end_time'] - time();

if ($remaining_seconds <= 0) {
    header("Location: submit-exam.php?exam_id=$exam_id&timeout=true");
    exit();
}

// 3. Fetch Questions Randomized
$questions = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id = '$exam_id' ORDER BY RAND()");
?>

<!-- Sticky Timer Header -->
<div class="sticky-top bg-white border-bottom shadow-sm mb-4 py-2" style="top: 0; z-index: 1020;">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-primary"><?php echo $exam['exam_title']; ?></h5>
            <small class="text-muted">Don't refresh or switch tabs</small>
        </div>
        <div id="timer" class="timer-3d d-flex align-items-center">
            <i class="fas fa-clock me-2"></i> <span id="time">00:00</span>
        </div>
    </div>
</div>

<form id="examForm" action="submit-exam.php" method="POST">
    <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php 
            $i = 1;
            while($q = mysqli_fetch_assoc($questions)) { ?>
                <div class="card p-4 mb-4 border-0 shadow-sm question-3d neo-glass">
                    <h5 class="fw-bold mb-4">
                        <span class="text-primary me-2">Q<?php echo $i++; ?>.</span> 
                        <?php echo nl2br(preg_replace('/^\s*Q\s*\d+\s*[.):-]?\s*/i', '', stripcslashes($q['question_text']))); ?>
                    </h5>
                    
                    <div class="options-list">
                        <label class="option-container">
                            <?php echo $q['option_a']; ?>
                            <input type="radio" name="answer[<?php echo $q['ques_id']; ?>]" value="a" required>
                            <span class="checkmark"></span>
                        </label>
                        
                        <label class="option-container">
                            <?php echo $q['option_b']; ?>
                            <input type="radio" name="answer[<?php echo $q['ques_id']; ?>]" value="b">
                            <span class="checkmark"></span>
                        </label>

                        <label class="option-container">
                            <?php echo $q['option_c']; ?>
                            <input type="radio" name="answer[<?php echo $q['ques_id']; ?>]" value="c">
                            <span class="checkmark"></span>
                        </label>

                        <label class="option-container">
                            <?php echo $q['option_d']; ?>
                            <input type="radio" name="answer[<?php echo $q['ques_id']; ?>]" value="d">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                </div>
            <?php } ?>

            <div class="text-center mb-5">
                <button type="submit" class="btn btn-success btn-lg px-5 fw-bold shadow">Submit Examination</button>
            </div>
        </div>
    </div>
</form>
<div id="submitConfirmModal" class="submit-modal" aria-hidden="true">
    <div class="submit-modal-backdrop"></div>
    <div class="submit-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="submitModalTitle">
        <div class="submit-modal-icon"><i class="fas fa-paper-plane"></i></div>
        <h3 id="submitModalTitle">Submit Examination?</h3>
        <p>Are you sure you want to submit your exam? You will not be able to change your answers after submission.</p>
        <div class="submit-modal-actions">
            <button type="button" id="cancelSubmit" class="btn btn-light">Continue Exam</button>
            <button type="button" id="confirmSubmit" class="btn btn-success">Yes, Submit Exam</button>
        </div>
    </div>
</div>

<style>
.submit-modal{display:none;position:fixed;inset:0;z-index:2000;align-items:center;justify-content:center;padding:20px}.submit-modal.show{display:flex}.submit-modal-backdrop{position:absolute;inset:0;background:rgba(10,13,30,.62);backdrop-filter:blur(7px)}.submit-modal-dialog{position:relative;width:min(460px,100%);background:#fff;border-radius:26px;padding:30px;text-align:center;box-shadow:0 30px 90px rgba(0,0,0,.28);animation:modalPop .25s ease}.submit-modal-icon{width:62px;height:62px;margin:0 auto 16px;border-radius:19px;display:grid;place-items:center;background:#eef0ff;color:#5b5cf0;font-size:22px}.submit-modal-dialog h3{font:700 1.45rem Space Grotesk;margin-bottom:9px}.submit-modal-dialog p{color:#777e91;font-size:13px;line-height:1.7;margin-bottom:22px}.submit-modal-actions{display:flex;gap:10px;justify-content:center}.submit-modal-actions .btn{border-radius:12px;padding:11px 17px;font-weight:800}.submit-modal-actions .btn-success{background:#16a34a;border-color:#16a34a}@keyframes modalPop{from{opacity:0;transform:translateY(10px) scale(.97)}to{opacity:1;transform:none}}@media(max-width:480px){.submit-modal-actions{flex-direction:column}.submit-modal-actions .btn{width:100%}}
</style>

<script>
    var distance = <?php echo $remaining_seconds; ?>;
    var allowSubmit = false;
    var examForm = document.getElementById('examForm');
    var submitModal = document.getElementById('submitConfirmModal');
    var cancelSubmit = document.getElementById('cancelSubmit');
    var confirmSubmit = document.getElementById('confirmSubmit');

    examForm.addEventListener('submit', function(e) {
        if (allowSubmit) return;
        e.preventDefault();
        submitModal.classList.add('show');
        submitModal.setAttribute('aria-hidden', 'false');
    });
    cancelSubmit.addEventListener('click', function() {
        submitModal.classList.remove('show');
        submitModal.setAttribute('aria-hidden', 'true');
    });
    confirmSubmit.addEventListener('click', function() {
        allowSubmit = true;
        examForm.submit();
    });
    submitModal.querySelector('.submit-modal-backdrop').addEventListener('click', function() {
        cancelSubmit.click();
    });
    var x = setInterval(function() {
        var minutes = Math.floor(distance / 60);
        var seconds = Math.floor(distance % 60);
        document.getElementById("time").innerHTML = (minutes < 10 ? "0"+minutes : minutes) + ":" + (seconds < 10 ? "0"+seconds : seconds);
        distance--;
        if (distance <= 300) document.getElementById("timer").classList.add("timer-danger");
        if (distance < 0) {
            clearInterval(x);
            alert("Time is up!");
            allowSubmit = true;
            document.getElementById("examForm").submit();
        }
    }, 1000);

    // Anti-Cheat: Tab switch detection
    document.addEventListener("visibilitychange", function() {
        if (document.hidden) { alert("Warning: Tab switching detected!"); }
    });
</script>

<?php include('../includes/footer.php'); ?>