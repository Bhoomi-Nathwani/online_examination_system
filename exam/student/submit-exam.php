<?php
include('../config/db.php');
include('../includes/auth.php');
checkAccess('student');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exam_id = $_POST['exam_id'];
    $user_id = $_SESSION['user_id'];
    $answers = $_POST['answer']; // This is an array of [ques_id => selected_option]

    $score = 0;
    $total_questions = count($answers);

    // ... existing code inside submit-exam.php ...

	foreach ($answers as $ques_id => $user_choice) {
    // 1. Fetch the correct answer
    $query = mysqli_query($conn, "SELECT correct_option FROM questions WHERE ques_id = '$ques_id'");
    $row = mysqli_fetch_assoc($query);
    
    if ($row['correct_option'] == $user_choice) {
        $score++;
    }

    // 2. Save this specific answer to the user_answers table
    $save_ans = mysqli_prepare($conn, "INSERT INTO user_answers (user_id, exam_id, ques_id, selected_option) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($save_ans, "iiis", $user_id, $exam_id, $ques_id, $user_choice);
    mysqli_stmt_execute($save_ans);
}



    // Calculate marks percentage (optional)
    $percentage = ($score / $total_questions) * 100;

    // Save result to database
    $stmt = mysqli_prepare($conn, "INSERT INTO results (user_id, exam_id, total_questions, correct_answers, marks_obtained) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiiid", $user_id, $exam_id, $total_questions, $score, $percentage);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Exam Submitted Successfully! You scored: $score / $total_questions'); window.location='results.php';</script>";
		
		unset($_SESSION['exam_id']);
		unset($_SESSION['end_time']);	
    }
}


?>