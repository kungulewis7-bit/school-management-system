<?php

session_start();
include_once 'db.php';

/* =========================
   LOGIN CHECK
========================= */

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'student'
) {

    header("Location: index.php");
    exit();
}

/* =========================
   GET USER
========================= */

$user_id = $_SESSION['user_id'];

/* =========================
   FETCH STUDENT
========================= */

$stmt = $pdo->prepare("

SELECT
    students.*,
    classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE students.user_id = :uid

LIMIT 1

");

$stmt->execute([
    ':uid' => $user_id
]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {

    die("Student not found.");
}

$student_id = $student['student_id'];

/* =========================
   FETCH ATTENDANCE
========================= */

$stmt = $pdo->prepare("

SELECT
    attendance.date,
    attendance.status,
    classes.class_name

FROM attendance

LEFT JOIN classes
ON attendance.class_id = classes.class_id

WHERE attendance.student_id = :sid

ORDER BY attendance.date DESC

");

$stmt->execute([
    ':sid' => $student_id
]);

$attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   STATISTICS
========================= */

$present = 0;
$absent = 0;

foreach($attendance as $a){

    if($a['status'] == 'Present'){

        $present++;

    } else {

        $absent++;
    }
}

$total = $present + $absent;

$percentage = ($total > 0)
    ? ($present / $total) * 100
    : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Student Attendance</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>My Attendance</h2>

    <!-- STUDENT INFO -->

    <div class="info">

        <p>

            <strong>Name:</strong>

            <?php
            echo htmlspecialchars(
                $student['first_name']
                . ' ' .
                $student['last_name']
            );
            ?>

        </p>

        <p>

            <strong>Class:</strong>

            <?php
            echo htmlspecialchars(
                $student['class_name']
            );
            ?>

        </p>

        <p>

            <strong>Admission No:</strong>

            <?php
            echo htmlspecialchars(
                $student['admission_no']
            );
            ?>

        </p>

    </div>

    <!-- ATTENDANCE TABLE -->

    <table>

        <tr>

            <th>Date</th>
            <th>Class</th>
            <th>Status</th>

        </tr>

        <?php if($attendance): ?>

            <?php foreach($attendance as $a): ?>

            <tr>

                <td>

                    <?php echo $a['date']; ?>

                </td>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $a['class_name']
                    );
                    ?>

                </td>

                <td class="<?php echo strtolower($a['status']); ?>">

                    <?php echo $a['status']; ?>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="3">

                No attendance records found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

    <!-- SUMMARY -->

    <div class="summary">

        <p>

            <strong>Present Days:</strong>

            <?php echo $present; ?>

        </p>

        <p>

            <strong>Absent Days:</strong>

            <?php echo $absent; ?>

        </p>

        <p>

            <strong>Attendance Percentage:</strong>

            <?php echo number_format($percentage,2); ?>%

        </p>

    </div>

    <!-- BACK -->

    <a
        href="student_dashboard.php"
        class="btn"
    >

        Back To Dashboard

    </a>

</div>

</body>
</html>