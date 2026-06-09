<?php

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'student'
)
{
    header("Location: student_login.php");
    exit();
}
?>