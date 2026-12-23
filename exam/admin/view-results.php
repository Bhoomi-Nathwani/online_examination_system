<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');
include('../includes/header.php');

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$query = "SELECT results.*, users.full_name, exams.exam_title 
          FROM results 
          JOIN users ON results.user_id = users.user_id 
          JOIN exams ON results.exam_id = exams.exam_id 
          WHERE users.full_name LIKE '%$search%' OR exams.exam_title LIKE '%$search%'
          ORDER BY results.exam_date DESC";
$results = mysqli_query($conn, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Student Results</h2>
    <form class="d-flex" method="GET">
        <input type="text" name="search" class="form-control me-2" placeholder="Search student or exam..." value="<?php echo $search; ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted">
                <tr>
                    <th class="ps-4">Student</th>
                    <th>Exam</th>
                    <th class="text-center">Score</th>
                    <th class="text-center">Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($results)) { ?>
                <tr>
                    <td class="ps-4 fw-bold"><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['exam_title']; ?></td>
                    <td class="text-center fw-bold text-primary"><?php echo $row['marks_obtained']; ?>%</td>
                    <td class="text-center">
                        <?php if($row['marks_obtained'] >= 40): ?>
                            <span class="badge bg-success">PASS</span>
                        <?php else: ?>
                            <span class="badge bg-danger">FAIL</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted small"><?php echo date('d M Y, h:i A', strtotime($row['exam_date'])); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>