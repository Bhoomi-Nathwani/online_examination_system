<?php
include('../config/db.php'); // Ensure this starts the session and has $conn
include('../includes/auth.php');
checkAccess('admin');

// --- 1. DELETE LOGIC (Must be at the top) ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    $stmt = mysqli_prepare($conn, "DELETE FROM subjects WHERE subject_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        // Redirect to refresh the list and remove the ID from URL
        header("Location: manage-subjects.php?msg=deleted");
        exit();
    }
}

// --- 2. ADD TOPIC LOGIC ---
if (isset($_POST['add_subject_btn'])) { // Check this name matches the button below
    $sub_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    
    if (!empty($sub_name)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO subjects (subject_name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $sub_name);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: manage-subjects.php?msg=added");
            exit();
        }
    }
}

// --- 3. FETCH TOPICS FOR THE TABLE ---
$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_id ASC");

include('../includes/header.php'); // Header starts here
?>

<div class="container mt-4">
    <div class="row">
        <!-- Add Subject Form -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h4 class="mb-3">Add New Topic</h4>
                <form method="POST" action="manage-subjects.php">
                    <div class="mb-3">
                        <label class="form-label">Topic Name</label>
                        <input type="text" name="subject_name" class="form-control" placeholder="e.g. Logical Reasoning" required>
                    </div>
                    <!-- IMPORTANT: The 'name' here must match the 'isset' check at the top -->
                    <button type="submit" name="add_subject_btn" class="btn btn-primary w-100">Add Topic</button>
                </form>
            </div>
        </div>

        <!-- Subjects Table -->
        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <h4 class="mb-3">Existing Topics</h4>
                
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'added'): ?>
                    <div class="alert alert-success p-2">Topic added successfully!</div>
                <?php endif; ?>

                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                    <div class="alert alert-danger p-2">Topic deleted successfully!</div>
                <?php endif; ?>

                <table class="table table-hover border">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Topic Name</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($subjects) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($subjects)): ?>
                            <tr>
                                <td><?php echo $row['subject_id']; ?></td>
                                <td><?php echo $row['subject_name']; ?></td>
                                <td class="text-center">
                                    <a href="edit-subject.php?id=<?php echo $row['subject_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    
                                    <!-- DELETE LINK: Check that 'delete_id' matches the PHP at the top -->
                                    <a href="manage-subjects.php?delete_id=<?php echo $row['subject_id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Are you sure? This will delete all exams under this topic.')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center">No topics found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>