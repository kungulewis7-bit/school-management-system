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
   FETCH SUBJECTS
========================= */

$stmt = $pdo->prepare("

SELECT
    teacher_subject.id,
    subjects.subject_name,
    

FROM teacher_subject

LEFT JOIN subjects
ON teacher_subject.subject_id = subjects.subject_id

WHERE teacher_subject.teacher_id = ?

ORDER BY subjects.subject_name ASC

");

$stmt->execute([$teacher_id]);

$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>My Subject</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>



<!-- MAIN -->

<div class="main">

<div class="card">

    <h2>My Subject</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Subject Name</th>

        </tr>

        <?php if($subjects): ?>

            <?php foreach($subjects as $subject): ?>

            <tr>

                <td>
                    <?php echo $subject['id']; ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $subject['subject_name']
                    );
                    ?>
                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="2">

                No subjects assigned.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>