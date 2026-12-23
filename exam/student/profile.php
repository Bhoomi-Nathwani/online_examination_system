<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('student');
include('../includes/header.php');

$user_id = $_SESSION['user_id'];

// Fetch current user data
$user_stmt = mysqli_prepare($conn, "SELECT full_name, email FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($user_stmt));

if(isset($_POST['update_profile'])){
    $new_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $new_pass = $_POST['new_password'];

    if(!empty($new_pass)){
        // If password is provided, hash it and update both
        $hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);
        $update_query = "UPDATE users SET full_name = ?, password = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "ssi", $new_name, $hashed_pass, $user_id);
    } else {
        // Only update name
        $update_query = "UPDATE users SET full_name = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "si", $new_name, $user_id);
    }

    if(mysqli_stmt_execute($stmt)){
        $_SESSION['user_name'] = $new_name; // Update display name in session
        echo "<script>alert('Profile updated successfully!'); window.location='profile.php';</script>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow p-4">
            <h3 class="text-center">My Profile</h3>
            <hr>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address (Login ID)</label>
                    <input type="text" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                    <small class="text-muted">Email cannot be changed.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current">
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary w-100">Update Profile</button>
            </form>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>