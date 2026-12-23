<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$dbname = "online_exam";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session here so it's available on all pages that include this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>