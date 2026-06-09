<?php

include 'role_auth.php';
include 'db.php';

/* =========================
   ALLOW TEACHERS ONLY
========================= */

requireRole(['teacher']);

/* =========================
   GET LOGGED IN TEACHER
========================= */

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM teachers
    WHERE user_id = ?
");

$stmt->execute([$user_id]);

$teacher = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$teacher) {

    die("Teacher profile not found.");
}

$teacher_id = $teacher['teacher_id'];

/* =========================
   FETCH CLASSES
========================= */

$stmt = $pdo->prepare("

SELECT
    teacher_classes.id,
    classes.class_name

FROM teacher_classes

LEFT JOIN classes
ON teacher_classes.class_id = classes.class_id

WHERE teacher_classes.teacher_id = ?

ORDER BY classes.class_name ASC

");

$stmt->execute([$teacher_id]);

$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>My Classes</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>👨‍🏫 Teacher</h2>

    <a href="teacher_dashboard.php">
        🏠 Dashboard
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

    <a href="logout.php">
        🚪 Logout
    </a>

</div>

<!-- MAIN -->

<div class="main">

<div class="card">

    <h2>My Classes</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Class Name</th>

        </tr>

        <?php if($classes): ?>

            <?php foreach($classes as $class): ?>

            <tr>

                <td>
                    <?php echo $class['id']; ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $class['class_name']
                    );
                    ?>
                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="2">

                No classes assigned.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>