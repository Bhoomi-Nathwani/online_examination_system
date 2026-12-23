<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('student');
include('../includes/header.php');

$user_id = (int)$_SESSION['user_id'];
$query = "SELECT results.*, exams.exam_title FROM results
          JOIN exams ON results.exam_id = exams.exam_id
          WHERE results.user_id = '$user_id' ORDER BY exam_date DESC";
$results = mysqli_query($conn, $query);

$totalAttempts = 0;
$avg_placeholder = 0;
$bestScore = 0;
$totalCorrect = 0;
$totalQuestions = 0;
$passed = 0;

$analytics = mysqli_query($conn, "SELECT COUNT(*) AS attempts, COALESCE(AVG(marks_obtained),0) AS avg_score,
    COALESCE(MAX(marks_obtained),0) AS best_score, COALESCE(SUM(correct_answers),0) AS total_correct,
    COALESCE(SUM(total_questions),0) AS total_questions,
    COALESCE(SUM(CASE WHEN marks_obtained >= 40 THEN 1 ELSE 0 END),0) AS passed
    FROM results WHERE user_id = '$user_id'");
if ($analytics) {
    $a = mysqli_fetch_assoc($analytics);
    $totalAttempts = (int)$a['attempts'];
    $avg_placeholder = round((float)$a['avg_score'], 1);
    $bestScore = round((float)$a['best_score'], 1);
    $totalCorrect = (int)$a['total_correct'];
    $totalQuestions = (int)$a['total_questions'];
    $passed = (int)$a['passed'];
}
$passRate = $totalAttempts > 0 ? round(($passed / $totalAttempts) * 100, 1) : 0;

$subjectLabels = array();
$subjectScores = array();
$subjectQuery = mysqli_query($conn, "SELECT s.subject_name,
    ROUND(AVG(CASE WHEN r.total_questions > 0 THEN (r.marks_obtained / r.total_questions) * 100 ELSE 0 END),1) AS avg_percentage
    FROM results r JOIN exams e ON r.exam_id = e.exam_id JOIN subjects s ON e.subject_id = s.subject_id
    WHERE r.user_id = '$user_id' GROUP BY s.subject_id, s.subject_name ORDER BY s.subject_id ASC");
if ($subjectQuery) {
    while ($sp = mysqli_fetch_assoc($subjectQuery)) {
        $subjectLabels[] = $sp['subject_name'];
        $subjectScores[] = (float)$sp['avg_percentage'];
    }
}

$overallCorrectPct = $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100, 1) : 0;
?>

<style>
.results-page{padding:10px 0 60px}.results-title{font:700 clamp(2rem,4vw,2.8rem)/1.1 'Space Grotesk';letter-spacing:-1px}.results-sub{color:#7b8194}.analytics-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:24px 0}.analytics-card{background:#fff;border:1px solid #e7e9f2;border-radius:22px;padding:20px;box-shadow:0 12px 35px rgba(16,24,40,.05);transition:.25s}.analytics-card:hover{transform:translateY(-4px)}.analytics-icon{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:#eef0ff;color:#5b5cf0;font-size:18px;margin-bottom:14px}.analytics-label{font-size:11px;color:#7b8194;font-weight:800;text-transform:uppercase;letter-spacing:.5px}.analytics-value{font:700 25px 'Space Grotesk';margin-top:3px}.analytics-grid .analytics-card:nth-child(2) .analytics-icon{background:#ecfdf5;color:#16a34a}.analytics-grid .analytics-card:nth-child(3) .analytics-icon{background:#fff7ed;color:#ea580c}.analytics-grid .analytics-card:nth-child(4) .analytics-icon{background:#eff6ff;color:#2563eb}.analytics-panel{background:#fff;border:1px solid #e7e9f2;border-radius:24px;padding:24px;box-shadow:0 12px 35px rgba(16,24,40,.05);margin-bottom:24px}.analytics-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}.analytics-head h3{font:700 1.3rem 'Space Grotesk';margin:0}.analytics-head p{font-size:12px;color:#7b8194;margin:4px 0 0}.chart-wrap{height:330px;position:relative}.insight-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:18px}.insight{border:1px solid #edf0f5;border-radius:17px;padding:16px}.insight strong{font-size:12px}.insight span{display:block;font-size:12px;color:#7b8194;margin-top:5px}.table-card{background:#fff;border:1px solid #e7e9f2;border-radius:24px;overflow:hidden;box-shadow:0 12px 35px rgba(16,24,40,.05)}.table-card .table{margin:0}.empty-results{text-align:center;padding:50px 20px;color:#8a90a2}.empty-results i{font-size:36px;margin-bottom:12px;color:#b2b6c5}.empty-results strong{display:block;color:#343849;margin-bottom:4px}@media(max-width:900px){.analytics-grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:600px){.analytics-grid{grid-template-columns:1fr}.analytics-panel{padding:18px}.chart-wrap{height:290px}.insight-row{grid-template-columns:1fr}.table-card{overflow-x:auto}.table-card .table{min-width:650px}}
</style>

<div class="results-page">
    <div class="mb-4">
        <h1 class="results-title">My Performance</h1>
        <p class="results-sub mb-0">Track your scores, understand your strengths and review completed exams.</p>
    </div>

    <section class="analytics-grid">
        <div class="analytics-card"><div class="analytics-icon"><i class="fas fa-clipboard-check"></i></div><div class="analytics-label">Total Attempts</div><div class="analytics-value"><?php echo $totalAttempts; ?></div></div>
        <div class="analytics-card"><div class="analytics-icon"><i class="fas fa-chart-line"></i></div><div class="analytics-label">Average Score</div><div class="analytics-value"><?php echo $avg_placeholder; ?>%</div></div>
        <div class="analytics-card"><div class="analytics-icon"><i class="fas fa-trophy"></i></div><div class="analytics-label">Best Score</div><div class="analytics-value"><?php echo $bestScore; ?>%</div></div>
        <div class="analytics-card"><div class="analytics-icon"><i class="fas fa-bullseye"></i></div><div class="analytics-label">Pass Rate</div><div class="analytics-value"><?php echo $passRate; ?>%</div></div>
    </section>

    <section class="analytics-panel">
        <div class="analytics-head"><div><h3>Result Analytics</h3><p>Subject-wise average performance based on your completed exams.</p></div><span class="badge rounded-pill text-bg-light px-3 py-2"><?php echo $totalCorrect; ?>/<?php echo $totalQuestions; ?> Correct</span></div>
        <?php if (count($subjectLabels) > 0) { ?>
            <div class="chart-wrap"><canvas id="resultAnalyticsChart"></canvas></div>
            <div class="insight-row">
                <div class="insight"><strong><i class="fas fa-check-circle text-success me-1"></i> Overall Correctness</strong><span><?php echo $overallCorrectPct; ?>% of all attempted answers were correct.</span></div>
                <div class="insight"><strong><i class="fas fa-award text-warning me-1"></i> Exams Passed</strong><span><?php echo $passed; ?> of <?php echo $totalAttempts; ?> completed exams reached 40% or above.</span></div>
            </div>
        <?php } else { ?>
            <div class="empty-results"><i class="fas fa-chart-column"></i><strong>No analytics available yet</strong>Complete your first exam to generate performance analytics.</div>
        <?php } ?>
    </section>

    <div class="d-flex align-items-end justify-content-between gap-3 mb-3"><div><h3 class="fw-bold mb-1">Exam History</h3><p class="text-muted small mb-0">Review each completed examination.</p></div></div>
    <div class="table-card">
        <?php if ($results && mysqli_num_rows($results) > 0) { ?>
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th class="ps-4">Exam Title</th><th class="text-center">Questions</th><th class="text-center">Correct</th><th class="text-center">Percentage</th><th class="text-center">Review</th></tr></thead>
            <tbody>
            <?php while($res = mysqli_fetch_assoc($results)) { ?>
                <tr><td class="ps-4 fw-bold"><?php echo htmlspecialchars($res['exam_title'], ENT_QUOTES, 'UTF-8'); ?></td><td class="text-center"><?php echo (int)$res['total_questions']; ?></td><td class="text-center text-success fw-bold"><?php echo (int)$res['correct_answers']; ?></td><td class="text-center"><div class="fw-bold"><?php echo htmlspecialchars($res['marks_obtained'], ENT_QUOTES, 'UTF-8'); ?>%</div><?php if($res['marks_obtained'] >= 40): ?><span class="text-success small fw-bold">Passed</span><?php else: ?><span class="text-danger small fw-bold">Failed</span><?php endif; ?></td><td class="text-center"><a href="view-answers.php?exam_id=<?php echo (int)$res['exam_id']; ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-search me-1"></i> Review</a></td></tr>
            <?php } ?>
            </tbody>
        </table>
        <?php } else { ?><div class="empty-results"><i class="fas fa-file-circle-xmark"></i><strong>No exam history yet</strong>Your completed exams will appear here.</div><?php } ?>
    </div>
</div>

<?php if (count($subjectLabels) > 0) { ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function(){
    var canvas = document.getElementById('resultAnalyticsChart');
    if (!canvas) return;
    new Chart(canvas, {type:'line',data:{labels:<?php echo json_encode($subjectLabels); ?>,datasets:[{label:'Average Score %',data:<?php echo json_encode($subjectScores); ?>,tension:.35,fill:true,pointRadius:5,pointHoverRadius:7,borderWidth:3}]},options:{responsive:true,maintainAspectRatio:false,scales:{y:{beginAtZero:true,max:100,ticks:{callback:function(v){return v+'%';}}}},plugins:{legend:{display:true,position:'top'},tooltip:{callbacks:{label:function(c){return ' Average: '+c.raw+'%';}}}}}});
})();
</script>
<?php } ?>

<?php include('../includes/footer.php'); ?>
