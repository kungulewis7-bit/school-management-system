<?php

session_start();
include_once 'db.php';

// 🔐 ONLY ADMIN OR TEACHER
if(
    !isset($_SESSION['user_id']) ||
    !in_array($_SESSION['role'], ['admin', 'teacher'])
){
    header("Location: login.php");
    exit();
}

// FETCH DATA
$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
$subjects = $pdo->query("SELECT * FROM subjects")->fetchAll(PDO::FETCH_ASSOC);
$exams = $pdo->query("SELECT * FROM exams")->fetchAll(PDO::FETCH_ASSOC);

$message = "";

// SAVE RESULT
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $exam_id = $_POST['exam_id'];
    $marks = $_POST['marks'];

    // SIMPLE GRADE LOGIC
    if($marks >= 80) $grade = "A";
    elseif($marks >= 70) $grade = "B";
    elseif($marks >= 60) $grade = "C";
    elseif($marks >= 50) $grade = "D";
    else $grade = "E";

    try{

        $stmt = $pdo->prepare("
            INSERT INTO results
            (student_id, subject_id, exam_id, marks, grade)
            VALUES
            (:s, :sub, :e, :m, :g)
        ");

        $stmt->execute([
            's' => $student_id,
            'sub' => $subject_id,
            'e' => $exam_id,
            'm' => $marks,
            'g' => $grade
        ]);

        $message = "Result saved successfully!";

    } catch(PDOException $e){
        $message = "Error: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Results</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>Add Student Results</h2>

    <?php if($message) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">

        <select name="student_id" required>
            <option>Select Student</option>

            <?php foreach($students as $s){ ?>
                <option value="<?= $s['student_id'] ?>">
                    <?= $s['first_name'] . " " . $s['last_name'] ?>
                </option>
            <?php } ?>

        </select>

        <select name="subject_id" required>
            <option>Select Subject</option>

            <?php foreach($subjects as $s){ ?>
                <option value="<?= $s['subject_id'] ?>">
                    <?= $s['subject_name'] ?>
                </option>
            <?php } ?>

        </select>

        <select name="exam_id" required>
            <option>Select Exam</option>

            <?php foreach($exams as $e){ ?>
                <option value="<?= $e['exam_id'] ?>">
                    <?= $e['exam_name'] ?>
                </option>
            <?php } ?>

        </select>

        <input type="number" name="marks" placeholder="Marks (0-100)" required>

        <button type="submit">Save Result</button>

    </form>

</div>

</body>

</html>