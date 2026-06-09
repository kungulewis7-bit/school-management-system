<?php

include 'role_auth.php';
include 'db.php';

/* =========================
   ADMIN ONLY
========================= */

requireRole(['admin']);

/* =========================
   FETCH RESULTS
========================= */

$stmt = $pdo->query("

SELECT

    results.result_id,
    students.first_name,
    students.last_name,
    subjects.subject_name,
    exams.exam_name,
    results.marks

FROM results

LEFT JOIN students
ON results.student_id = students.student_id

LEFT JOIN subjects
ON results.subject_id = subjects.subject_id

LEFT JOIN exams
ON results.exam_id = exams.exam_id

ORDER BY results.result_id DESC

");

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FUNCTION: CALCULATE GRADE
========================= */

function getGrade($marks){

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
   FUNCTION: REMARKS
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

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Grading System</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Automatic Grading System</h2>

<table>

<tr>

    <th>ID</th>
    <th>Student</th>
    <th>Subject</th>
    <th>Exam</th>
    <th>Marks</th>
    <th>Grade</th>
    <th>Remarks</th>

</tr>

<?php if($results): ?>

    <?php foreach($results as $row): ?>

    <?php

        $grade = getGrade($row['marks']);
        $remarks = getRemarks($row['marks']);

        $class = "";

        if($grade == "A"){

            $class = "grade-a";

        } elseif($grade == "B"){

            $class = "grade-b";

        } elseif($grade == "C"){

            $class = "grade-c";

        } elseif($grade == "D"){

            $class = "grade-d";

        } else {

            $class = "grade-e";
        }

    ?>

    <tr>

        <td>
            <?php echo $row['result_id']; ?>
        </td>

        <td>

            <?php
            echo htmlspecialchars(
                $row['first_name']
                . ' ' .
                $row['last_name']
            );
            ?>

        </td>

        <td>

            <?php
            echo htmlspecialchars(
                $row['subject_name']
            );
            ?>

        </td>

        <td>

            <?php
            echo htmlspecialchars(
                $row['exam_name']
            );
            ?>

        </td>

        <td>

            <?php echo $row['marks']; ?>

        </td>

        <td class="<?php echo $class; ?>">

            <?php echo $grade; ?>

        </td>

        <td>

            <?php echo $remarks; ?>

        </td>

    </tr>

    <?php endforeach; ?>

<?php else: ?>

<tr>

    <td colspan="7">

        No results found.

    </td>

</tr>

<?php endif; ?>

</table>

</div>

</body>
</html>