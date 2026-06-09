<?php

session_start();
include_once 'db.php';

/* =========================
   LOGIN CHECK
========================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

/* =========================
   GET STUDENT & EXAM
========================= */

$exam_id = $_GET['exam_id'] ?? 1;

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT student_id
    FROM students
    WHERE user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    ':user_id' => $user_id
]);

$student_row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student_row) {
    die("Student account not found.");
}

$student_id = $student_row['student_id'];
/* =========================
   FETCH STUDENT INFO
========================= */

$stmt = $pdo->prepare("

SELECT
    students.*,
    classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE students.student_id = :id

");

$stmt->execute([
    ':id' => $student_id
]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {

    die("Student not found.");
}

/* =========================
   FETCH RESULTS
========================= */

$stmt = $pdo->prepare("

SELECT
    subjects.subject_name,
    results.marks

FROM results

LEFT JOIN subjects
ON results.subject_id = subjects.subject_id

WHERE results.student_id = :sid
AND results.exam_id = :eid

ORDER BY subjects.subject_name ASC

");

$stmt->execute([
    ':sid' => $student_id,
    ':eid' => $exam_id
]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   CALCULATE AVERAGE
========================= */

$total = 0;
$count = 0;

foreach ($results as $r) {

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

/* =========================
   OVERALL PERFORMANCE
========================= */

$overallGrade = calculateGrade($average);
$remarks = getRemarks($average);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Student Report Card</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="card">

    <h2>Student Report Card</h2>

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

            <strong>Admission Number:</strong>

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

            <td colspan="3">

                No results found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

    <!-- SUMMARY -->

    <div class="summary">

        <p>

            <strong>Average Score:</strong>

            <?php echo number_format($average, 2); ?>%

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

    <!-- PRINT BUTTON -->

    <a
        href="#"
        onclick="window.print()"
        class="print-btn"
    >

        Print Report

    </a>
    
<a href="report_card_pdf.php?student_id=<?php echo $student_id; ?>"
class="btn btn-primary"
target="_blank">

Download PDF

</a>


</div>

</body>
</html>