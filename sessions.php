<?php

session_start();
include_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$sessions = $pdo->query("
    SELECT * FROM attendance_sessions
    ORDER BY session_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Sessions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<h2>Attendance Sessions</h2>

<?php foreach ($sessions as $s) { ?>

    <div style="padding:10px; background:#fff; margin:10px; border-radius:8px;">

        <p><b><?php echo $s['title']; ?></b></p>

        <p>Status: <?php echo $s['status']; ?></p>

        <a href="mark_attendance.php?session_id=<?php echo $s['session_id']; ?>">
            Mark Attendance
        </a>

    </div>

<?php } ?>

</body>
</html>