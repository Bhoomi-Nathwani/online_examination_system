<?php
include('../config/db.php');

// Define your Secret Key here
$SECRET_ADMIN_KEY = "PRO_EXAM_2026"; 

if (isset($_POST['register_admin'])) {
    $entered_key = $_POST['admin_key'];
    
    // 1. Check if Secret Key is correct
    if ($entered_key !== $SECRET_ADMIN_KEY) {
        $error = "Invalid Secret Admin Key! You are not authorized.";
    } else {
        $name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $role = 'admin';

        // 2. Check if email already exists
        $checkEmail = mysqli_prepare($conn, "SELECT email FROM users WHERE email = ?");
        mysqli_stmt_bind_param($checkEmail, "s", $email);
        mysqli_stmt_execute($checkEmail);
        mysqli_stmt_store_result($checkEmail);

        if (mysqli_stmt_num_rows($checkEmail) > 0) {
            $error = "This email is already registered as an admin.";
        } else {
            // 3. Insert new Admin
            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Admin Account Created Successfully!'); window.location='../index.php';</script>";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration | Online Exam</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .btn-admin {
            background-color: #4e73df;
            color: white;
            font-weight: bold;
        }
        .btn-admin:hover {
            background-color: #2e59d9;
            color: white;
        }
    </style>
</head>
<body>

<div class="card register-card bg-white">
    <div class="card-body">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">Admin Registration</h3>
            <p class="text-muted">Create a new staff account</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger p-2 small text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label small fw-bold">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create a strong password" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-danger">Secret Admin Key</label>
                <input type="text" name="admin_key" class="form-control border-danger" placeholder="Required for verification" required>
                <div class="form-text mt-1" style="font-size: 0.75rem;">Only authorized staff can register.</div>
            </div>

            <button type="submit" name="register_admin" class="btn btn-admin w-100 py-2">Create Admin Account</button>
        </form>

        <div class="text-center mt-4">
			<p>Already have an account? <a href="../login.php" class="text-decoration-none">Login here</a></p>
        </div>
    </div>
</div>

</body>
</html>