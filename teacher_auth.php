<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'teacher'
)
{
    header("Location: teacher_login.php");
    exit();
}
?>