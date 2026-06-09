<?php
session_start();

if(!isset($_SESSION['teacher_id'])) {

    header("Location: results.php");
    exit();
}

include 'db.php';

/*
FETCH RESULTS
*/
$sql = "

SELECT

results.result_id,
students.first_name,
students.last_name,
subjects.subject_name,
exams.exam_name,
results.marks

FROM results

INNER JOIN students
ON results.student_id = students.student_id

INNER JOIN subjects
ON results.subject_id = subjects.subject_id

INNER JOIN exams
ON results.exam_id = exams.exam_id

ORDER BY results.result_id DESC

";

$stmt = $pdo->query($sql);

$results = $stmt->fetchAll();

/*
GRADE FUNCTION
*/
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
?>

<!DOCTYPE html>
<html>
<head>

<title>View Results</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Student Results</h2>

<table>

<tr>

<th>ID</th>
<th>Student</th>
<th>Subject</th>
<th>Exam</th>
<th>Marks</th>
<th>Grade</th>

</tr>

<?php foreach($results as $row): ?>

<tr>

<td>
<?php echo $row['result_id']; ?>
</td>

<td>
<?php
echo $row['first_name'] . " " .
     $row['last_name'];
?>
</td>

<td>
<?php echo $row['subject_name']; ?>
</td>

<td>
<?php echo $row['exam_name']; ?>
</td>

<td>
<?php echo $row['marks']; ?>
</td>

<td>
<?php echo getGrade($row['marks']); ?>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>