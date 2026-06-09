<?php

include 'includes/sidebar.php';
include 'db.php';

/* ======================
   PRELOAD ALL DATA
====================== */
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$totalClasses  = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
/* TOTAL FEES */

$totalFees = $pdo
->query("
    SELECT SUM(amount_paid)
    FROM student_fees
")
->fetchColumn();

if(!$totalFees){

    $totalFees = 0;
}
/* Gender stats */
$male = $pdo->query("SELECT COUNT(*) FROM students WHERE gender='Male'")->fetchColumn();
$female = $pdo->query("SELECT COUNT(*) FROM students WHERE gender='Female'")->fetchColumn();

/* Attendance today */
$today = date('Y-m-d');

$attendanceToday = $pdo->prepare("
    SELECT COUNT(*) FROM attendance WHERE date = :date
");
$attendanceToday->execute([':date' => $today]);
$attendanceToday = $attendanceToday->fetchColumn();
$today = date('Y-m-d');

/* PRESENT TODAY */
$presentToday = $pdo->prepare("
    SELECT COUNT(*) FROM attendance
    WHERE date = ?
    AND status = 'Present'
");

$presentToday->execute([$today]);

$presentToday = $presentToday->fetchColumn();

/* ABSENT TODAY */
$absentToday = $pdo->prepare("
    SELECT COUNT(*) FROM attendance
    WHERE date = ?
    AND status = 'Absent'
");

$absentToday->execute([$today]);

$absentToday = $absentToday->fetchColumn();

/* LATE TODAY */
$lateToday = $pdo->prepare("
    SELECT COUNT(*) FROM attendance
    WHERE date = ?
    AND status = 'Late'
");

$lateToday->execute([$today]);

$lateToday = $lateToday->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EduManage | Admin Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<!-- MAIN -->
<div class="main">

<div class="topbar">
    <h3>Admin Dashboard</h3>
    <p>Welcome back, Admin 👋</p>
</div>

<!-- DASHBOARD GRID -->
<div class="grid">

    <div class="card blue">
        <h3>Total Students</h3>
        <p><?php echo $totalStudents; ?></p>
    </div>

    <div class="card green">
        <h3>Total Teachers</h3>
        <p><?php echo $totalTeachers; ?></p>
    </div>

    <div class="card dark">
        <h3>Total Classes</h3>
        <p><?php echo $totalClasses; ?></p>
    </div>

    <div class="card purple">
        <h3>Attendance Today</h3>
        <p><?php echo $attendanceToday; ?></p>
    </div>

    <div class="card blue">
        <h3>Male Students</h3>
        <p><?php echo $male; ?></p>
    </div>

    <div class="card red">
        <h3>Female Students</h3>
        <p><?php echo $female; ?></p>
    </div>

    <div class="card green">
        <h3>Present Today</h3>
        <p><?php echo $presentToday; ?></p>
    </div>

    <div class="card red">
        <h3>Absent Today</h3>
        <p><?php echo $absentToday; ?></p>
    </div>

    <div class="card orange">
        <h3>Late Today</h3>
        <p><?php echo $lateToday; ?></p>
    </div>

    <div class="card purple">

        <h3>Fees Collected</h3>

        <p>

            KES
            <?php echo number_format($totalFees); ?>

        </p>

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