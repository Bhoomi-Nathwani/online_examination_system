<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('admin');
include('../includes/header.php');

$total_students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='student'"));
$total_exams = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM exams"));
$total_topics = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM subjects"));
?>

<div class="row mb-4">
    <div class="col-md-12"><h2 class="fw-bold">Admin Dashboard</h2></div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3 border-0 shadow-sm border-start stat-3d neo-glass border-primary border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-primary text-white p-3 rounded-3 me-3"><i class="fas fa-users fa-2x"></i></div>
                <div><h6 class="text-muted mb-0">Students</h6><h3 class="fw-bold mb-0"><?php echo $total_students; ?></h3></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-0 shadow-sm border-start stat-3d neo-glass border-success border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-success text-white p-3 rounded-3 me-3"><i class="fas fa-file-alt fa-2x"></i></div>
                <div><h6 class="text-muted mb-0">Exams</h6><h3 class="fw-bold mb-0"><?php echo $total_exams; ?></h3></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-0 shadow-sm border-start stat-3d neo-glass border-warning border-4">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning text-white p-3 rounded-3 me-3"><i class="fas fa-tags fa-2x"></i></div>
                <div><h6 class="text-muted mb-0">Topics</h6><h3 class="fw-bold mb-0"><?php echo $total_topics; ?></h3></div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-4">Management Links</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="manage-subjects.php" class="btn btn-outline-primary"><i class="fas fa-folder me-2"></i>Topics</a>
                    <a href="manage-exams.php" class="btn btn-outline-success"><i class="fas fa-edit me-2"></i>Exams</a>
                    <a href="view-results.php" class="btn btn-outline-dark"><i class="fas fa-chart-line me-2"></i>Results</a>
                    <a href="manage-students.php" class="btn btn-outline-secondary"><i class="fas fa-user-graduate me-2"></i>Students</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>