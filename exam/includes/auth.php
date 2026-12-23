<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Logic: If user is not logged in OR role doesn't match, send back to login
function checkAccess($role) {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== $role) {
        header("Location: ../index.php");
        exit();
    }
}
?>