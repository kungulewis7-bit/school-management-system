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
   GET LOGGED-IN STUDENT
========================= */

$user_id = $_SESSION['user_id'];

/* =========================
   FETCH STUDENT INFO
========================= */

$stmt = $pdo->prepare("

SELECT
    students.*,
    users.username,
    classes.class_name

FROM students

LEFT JOIN users
ON students.user_id = users.user_id

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE users.user_id = :uid

LIMIT 1

");

$stmt->execute([
    ':uid' => $user_id
]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {

    die("Student profile not found.");
}

$student_id = $student['student_id'];

/* =========================
   FETCH RESULTS
========================= */

$stmt = $pdo->prepare("

SELECT
    subjects.subject_name,
    exams.exam_name,
    results.marks

FROM results

LEFT JOIN subjects
ON results.subject_id = subjects.subject_id

LEFT JOIN exams
ON results.exam_id = exams.exam_id

WHERE results.student_id = :sid

ORDER BY exams.exam_name ASC

");

$stmt->execute([
    ':sid' => $student_id
]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   CALCULATE TOTALS
========================= */

$total = 0;
$count = 0;

foreach($results as $r){

    $total += $r['marks'];
    $count++;
}

$average = ($count > 0)
    ? $total / $count
    : 0;

/* =========================
   GRADE FUNCTION
========================= */

function calculateGrade($marks){

    if($marks >= 80){

        return "A";

    } elseif($marks >= 70){

        return "B";

    } elseif($marks >= 60){

        return "C";

    } elseif($marks >= 50){

        return "D";

    } else {

        return "E";
    }
}

/* =========================
   REMARKS FUNCTION
========================= */

function getRemarks($marks){

    if($marks >= 80){

        return "Excellent";

    } elseif($marks >= 70){

        return "Very Good";

    } elseif($marks >= 60){

        return "Good";

    } elseif($marks >= 50){

        return "Average";

    } else {

        return "Needs Improvement";
    }
}

$overallGrade = calculateGrade($average);
$remarks = getRemarks($average);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Student Results</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>My Academic Results</h2>

    <!-- STUDENT INFO -->

    <div class="student-info">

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

            <strong>Admission No:</strong>

            <?php
            echo htmlspecialchars(
                $student['admission_no']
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

    </div>

    <!-- RESULTS TABLE -->

    <table>

        <tr>

            <th>Subject</th>
            <th>Exam</th>
            <th>Marks</th>
            <th>Grade</th>

        </tr>

        <?php if($results): ?>

            <?php foreach($results as $r): ?>

            <tr>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $r['subject_name']
                    );
                    ?>

                </td>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $r['exam_name']
                    );
                    ?>

                </td>

                <td>

                    <?php echo $r['marks']; ?>

                </td>

                <td class="grade">

                    <?php
                    echo calculateGrade(
                        $r['marks']
                    );
                    ?>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="4">

                No results available.

            </td>

        </tr>

        <?php endif; ?>

    </table>

    <!-- SUMMARY -->

    <div class="summary">

        <p>

            <strong>Average Score:</strong>

            <?php echo number_format($average,2); ?>%

        </p>

        <p>

            <strong>Overall Grade:</strong>

            <span class="grade">

                <?php echo $overallGrade; ?>

            </span>

        </p>

        <p>

            <strong>Remarks:</strong>

            <?php echo $remarks; ?>

        </p>

    </div>

    <!-- ACTIONS -->

    <a
        href="student_dashboard.php"
        class="btn"
    >

        Back To Dashboard

    </a>

</div>

</body>
</html>