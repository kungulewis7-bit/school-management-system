<?php
session_start();
include_once 'db.php';
include 'teacher_auth.php';
if(!isset($_SESSION['user_id'])) {

    header("Location: teacher_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Teacher Dashboard</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="card">

<h1>
Welcome
<?php echo $_SESSION['username']; ?>
</h1><br>

<div class="sidebar"><br>

    <h2>👨‍🏫 Teacher</h2>

    <a href="teacher_dashboard.php">
        🏠 Dashboard
    </a>
    <a href="teacher_profile.php">
        👤 My Profile
    </a>
    <a href="teacher_classes.php">
        🏫 My Classes
    </a>

    <a href="teacher_subjects.php">
        📚 My Subjects
    </a>

    <a href="teacher_results.php">
        📝 Enter Results
    </a>

    <a href="teacher_attendance.php">
        📡 Attendance
    </a>
    <a href="teacher_classes_view.php">
    My Classes
    </a>

    <a href="logout.php">
        🚪 Logout
    </a>

</div>

</div>
<button class="theme-toggle" onclick="toggleTheme()">
    🌙 Dark Mode
</button>

<script>

function toggleTheme(){

    document.body.classList.toggle("dark-mode");

    const button =
    document.querySelector(".theme-toggle");

    if(
        document.body.classList.contains("dark-mode")
    ){

        button.innerHTML = "☀️ Light Mode";

    }else{

        button.innerHTML = "🌙 Dark Mode";
    }
}

</script>
</body>
</html>