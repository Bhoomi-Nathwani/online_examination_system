<?php
include('config/db.php');
if(isset($_POST['register_student'])){
 $name=mysqli_real_escape_string($conn,$_POST['full_name']); $email=mysqli_real_escape_string($conn,$_POST['email']); $pass=password_hash($_POST['password'],PASSWORD_BCRYPT); $role='student';
 $checkEmail=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
 if(mysqli_num_rows($checkEmail)>0){$error='Email already registered!';} else { $stmt=mysqli_prepare($conn,"INSERT INTO users (full_name,email,password,role) VALUES (?,?,?,?)"); mysqli_stmt_bind_param($stmt,"ssss",$name,$email,$pass,$role); if(mysqli_stmt_execute($stmt)){echo "<script>alert('Registration Successful!'); window.location='login.php';</script>"; exit();} }
}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | ExamPro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css"></head>
<body class="auth-page">
<div class="auth-shell">
<div class="auth-orb auth-orb-a"></div>
<div class="auth-orb auth-orb-b"></div>
<section class="auth-visual register-visual">
<div class="auth-brand">
<i class="fas fa-graduation-cap"></i> EXAM PORTAL</div>
<div class="auth-copy">
<span class="auth-badge">START YOUR JOURNEY</span>
<h1>Build your<br><strong>exam profile.</strong></h1>
<p>Create your student account and unlock all available practice exams.</p>
<div class="auth-mini-cards">
<div><i class="fas fa-book-open"></i><span>5 Subjects</span></div>
<div><i class="fas fa-trophy"></i><span>Track Results</span></div>
</div></div>
<div class="auth-3d-object"><div class="auth-ring"></div>
<div class="auth-cap"><i class="fas fa-user-plus"></i></div>
<div class="auth-card-float f1">Student</div>
<div class="auth-card-float f2">Let's Go!</div></div></section>
<section class="auth-panel"><div class="auth-form-card register-card">
<div class="auth-icon"><i class="fas fa-user-plus"></i></div>
<div class="auth-heading"><h2>Create account</h2><p>Join the Exam Portal as a student</p></div>
<?php if(isset($error)): ?>
<div class="auth-error"><i class="fas fa-circle-exclamation"></i>
<?php echo $error; ?></div>
<?php endif; ?>
<form method="POST">
<div class="auth-field"><label>Full Name</label>
<div class="auth-input"><i class="fas fa-user"></i><input type="text" name="full_name" placeholder="Enter your full name" required></div></div>
<div class="auth-field"><label>Email Address</label><div class="auth-input"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="you@example.com" required></div></div>
<div class="auth-field"><label>Password</label><div class="auth-input"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Create a strong password" required></div></div>
<button type="submit" name="register_student" class="auth-submit">Create Account <i class="fas fa-arrow-right"></i></button></form>
<div class="auth-divider"><span>OR</span></div><p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
<a href="index.php" class="auth-back"><i class="fas fa-arrow-left"></i> Back to homepage</a>
</div>
</section>
</div>
</body>
</html>