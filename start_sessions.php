<?php

session_start();
include_once 'db.php';

// 🔐 ADMIN / TEACHER ONLY
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'teacher'])) {
    header("Location: index.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("
        INSERT INTO attendance_sessions (title, created_by, status)
        VALUES (:title, :user_id, 'open')
    ");

    $stmt->execute([
        'title' => $title,
        'user_id' => $user_id
    ]);

    $message = "Attendance session started!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Start Attendance</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="box">

    <h2>Start Attendance Session</h2>

    <?php if($message) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">

        <input type="text" name="title" placeholder="e.g Morning Roll Call" required>

        <button type="submit">Start Session</button>

    </form>

</div>

</body>
</html>