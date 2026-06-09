<?php
session_start();

if(!isset($_SESSION['user_id'])
    || $_SESSION['role'] !== 'teacher'
) {

    header("Location: teacher_login.php");
    exit();
}
include 'teacher_auth.php';
include 'db.php';

$message = "";

/*
FETCH STUDENTS
*/
$students = $pdo->query("
    SELECT * FROM students
")->fetchAll();

/*
FETCH EXAMS
*/
$exams = $pdo->query("
    SELECT * FROM exams
")->fetchAll();

/*
FETCH SUBJECTS
*/
$subjects = $pdo->query("
    SELECT * FROM subjects
")->fetchAll();

/*
SAVE MARKS
*/
if(isset($_POST['save'])) {

    $student_id = $_POST['student_id'];
    $exam_id    = $_POST['exam_id'];
    $subject_id = $_POST['subject_id'];
    $marks      = $_POST['marks'];

    $sql = "
        INSERT INTO results(
            student_id,
            exam_id,
            subject_id,
            marks
        )
        VALUES(?,?,?,?)
    ";

    $stmt = $pdo->prepare($sql);

    if($stmt->execute([
        $student_id,
        $exam_id,
        $subject_id,
        $marks
    ])) {

        $message = "Marks saved successfully!";

    } else {

        $message = "Failed to save marks!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Enter Marks</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Enter Student Marks</h2>

<?php

if($message != ""){

    echo "<p class='message'>$message</p>";
}

?>

<form method="POST">

<select name="student_id" required>

<option value="">
Select Student
</option>

<?php foreach($students as $student): ?>

<option value="<?php echo $student['student_id']; ?>">

<?php
echo $student['first_name'] . " " .
     $student['last_name'];
?>

</option>

<?php endforeach; ?>

</select>

<select name="exam_id" required>

<option value="">
Select Exam
</option>

<?php foreach($exams as $exam): ?>

<option value="<?php echo $exam['exam_id']; ?>">

<?php echo $exam['exam_name']; ?>

</option>

<?php endforeach; ?>

</select>

<select name="subject_id" required>

<option value="">
Select Subject
</option>

<?php foreach($subjects as $subject): ?>

<option value="<?php echo $subject['subject_id']; ?>">

<?php echo $subject['subject_name']; ?>

</option>

<?php endforeach; ?>

</select>

<input type="number"
       name="marks"
       placeholder="Enter Marks"
       required>

<button type="submit" name="save">
Save Marks
</button>

</form>

</div>

</body>
</html>