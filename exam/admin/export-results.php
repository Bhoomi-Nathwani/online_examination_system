<?php
include('../config/db.php');
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename=Exam_Results.xlsx');

$output = '
<table border="1">
    <tr>
        <th>Student Name</th>
        <th>Exam</th>
        <th>Score</th>
        <th>Date</th>
    </tr>';

$query = mysqli_query($conn, "SELECT results.*, users.full_name, exams.exam_title FROM results JOIN users ON results.user_id = users.user_id JOIN exams ON results.exam_id = exams.exam_id");

while($row = mysqli_fetch_assoc($query)) {
    $output .= '
    <tr>
        <td>'.$row['full_name'].'</td>
        <td>'.$row['exam_title'].'</td>
        <td>'.$row['marks_obtained'].'%</td>
        <td>'.$row['exam_date'].'</td>
    </tr>';
}
$output .= '</table>';
echo $output;
?>
<a href="export-results.php" class="btn btn-success">Download Excel Report</a>
