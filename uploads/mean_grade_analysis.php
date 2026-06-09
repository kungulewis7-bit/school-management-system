<?php
include 'db.php';
include 'grade_functions.php';

/*
====================================
GET ALL STUDENTS
====================================
*/

$query = "
SELECT 
    students.student_id,
    students.first_name,
    students.last_name,
    classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

ORDER BY first_name ASC
";

$stmt = $pdo->prepare($query);
$stmt->execute();

$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mean Grade Analysis</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">

    <div class="topbar">
        <h2>📊 Mean Grade Analysis</h2>
    </div>

    <table>

        <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Total Marks</th>
            <th>Subjects</th>
            <th>Average</th>
            <th>Mean Grade</th>
        </tr>

        <?php foreach($students as $student): ?>

        <?php

        /*
        ============================
        GET STUDENT RESULTS
        ============================
        */

        $resultsQuery = "
        SELECT marks
        FROM results
        WHERE student_id = ?
        ";

        $resultsStmt = $pdo->prepare($resultsQuery);
        $resultsStmt->execute([$student['student_id']]);

        $results = $resultsStmt->fetchAll();

        $totalMarks = 0;
        $subjectCount = count($results);

        foreach($results as $row){

            $totalMarks += $row['marks'];
        }

        $average = 0;

        if($subjectCount > 0){

            $average = $totalMarks / $subjectCount;
        }

        $grade = calculateGrade($average);

        ?>

        <tr>

            <td>
                <?= $student['first_name'] . " " . $student['last_name']; ?>
            </td>

            <td>
                <?= $student['class_name']; ?>
            </td>

            <td>
                <?= $totalMarks; ?>
            </td>

            <td>
                <?= $subjectCount; ?>
            </td>

            <td>
                <?= number_format($average,1); ?>
            </td>

            <td class="grade">
                <?= $grade; ?>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

</body>
</html>