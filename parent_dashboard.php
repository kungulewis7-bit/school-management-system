<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'parent')
{
    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Parent Dashboard</title>
<style>
body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:90%;
    margin:auto;
}

.card{
    background:white;
    padding:20px;
    margin:15px 0;
    border-radius:10px;
}
a{
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<h1>Parent Portal</h1>

<div class="card">
<a href="parent_profile.php">My Profile</a>
</div>

<div class="card">
<a href="parent_children.php">My Children</a>
</div>

<div class="card">
<a href="parent_results.php">Academic Results</a>
</div>

<div class="card">
<a href="parent_attendance.php">Attendance</a>
</div>

<div class="card">
<a href="parent_fees.php">Fees</a>
</div>

<div class="card">
<a href="change_parent_password.php">Change Password</a>
</div>

<div class="card">
<a href="logout.php">Logout</a>
</div>

</div>

</body>
</html>