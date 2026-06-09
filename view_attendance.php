<?php

session_start();
include_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$session_id = $_GET['session_id'] ?? null;

if (!$session_id) {
    die("Invalid session.");
}

// GET SESSION INFO
$stmt = $pdo->prepare("
    SELECT * FROM attendance_sessions
    WHERE session_id = ?
");
$stmt->execute([$session_id]);
$session = $stmt->fetch();

if (!$session) {
    die("Session not found.");
}

// GET ATTENDANCE RECORDS
$stmt = $pdo->prepare("
    SELECT students.first_name, students.last_name, attendance_records.status
    FROM attendance_records
    JOIN students ON attendance_records.student_id = students.student_id
    WHERE attendance_records.session_id = ?
");
$stmt->execute([$session_id]);

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Attendance Details</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="box">

    <h2><?php echo $session['title']; ?></h2>

    <?php foreach ($records as $r) { ?>

        <div class="row">

            <?php echo $r['first_name'] . " " . $r['last_name']; ?>

            -

            <span class="<?php echo $r['status']; ?>">
                <?php echo strtoupper($r['status']); ?>
            </span>

        </div>

    <?php } ?>

</div>

</body>

</html>