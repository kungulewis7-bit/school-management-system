<?php

session_start();
include_once 'db.php';

// 🔐 LOGIN CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// GET ALL SESSIONS
$sessions = $pdo->query(
    "SELECT * FROM attendance_sessions
    ORDER BY session_id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Attendance Sessions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="box">

    <h2>📋 Attendance Sessions</h2>

    <?php foreach ($sessions as $s) { ?>

        <div class="card">

            <h3><?php echo $s['title']; ?></h3>

            <p>Status: <?php echo $s['status']; ?></p>

            <a href="view_attendance.php?session_id=<?php echo $s['session_id']; ?>">
                View Attendance
            </a>

        </div>

    <?php } ?>

</div>

</body>

</html>