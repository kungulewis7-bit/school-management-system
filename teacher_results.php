<?php

include 'role_auth.php';
include 'db.php';

/* =========================
   ALLOW TEACHERS ONLY
========================= */

requireRole(['teacher']);

$message = "";

/* =========================
   GET LOGGED TEACHER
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
   FETCH ASSIGNED SUBJECTS
========================= */

$stmt = $pdo->prepare("

SELECT
    subjects.subject_id,
    subjects.subject_name

FROM teacher_subjects

LEFT JOIN subjects
ON teacher_subjects.subject_id = subjects.subject_id

WHERE teacher_subjects.teacher_id = ?

ORDER BY subjects.subject_name ASC

");

$stmt->execute([$teacher_id]);

$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH ASSIGNED CLASSES
========================= */

$stmt = $pdo->prepare("

SELECT
    classes.class_id,
    classes.class_name

FROM teacher_classes

LEFT JOIN classes
ON teacher_classes.class_id = classes.class_id

WHERE teacher_classes.teacher_id = ?

ORDER BY classes.class_name ASC

");

$stmt->execute([$teacher_id]);

$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH EXAMS
========================= */

$exams = $pdo->query("
    SELECT *
    FROM exams
    ORDER BY exam_date
     DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   LOAD STUDENTS
========================= */

$students = [];

if (isset($_GET['class_id'])) {

    $class_id = $_GET['class_id'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM students
        WHERE class_id = ?
        ORDER BY first_name ASC
    ");

    $stmt->execute([$class_id]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* =========================
   SAVE RESULTS
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $subject_id = $_POST['subject_id'];
    $exam_id    = $_POST['exam_id'];
    $marks      = $_POST['marks'];

    try {

        foreach ($marks as $student_id => $score) {

            if ($score === '') {
                continue;
            }

            /* CHECK DUPLICATE */

            $check = $pdo->prepare("
                SELECT result_id
                FROM results
                WHERE student_id = ?
                AND subject_id = ?
                AND exam_id = ?
            ");

            $check->execute([
                $student_id,
                $subject_id,
                $exam_id
            ]);

            if ($check->rowCount() > 0) {
                continue;
            }

            /* INSERT RESULT */

            $stmt = $pdo->prepare("
                INSERT INTO results
                (
                    student_id,
                    subject_id,
                    exam_id,
                    marks
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $student_id,
                $subject_id,
                $exam_id,
                $score
            ]);
        }

        $message = "
        <div class='success'>
            Results saved successfully!
        </div>
        ";

    } catch (PDOException $e) {

        $message = "
        <div class='error'>
            Error: " . $e->getMessage() . "
        </div>
        ";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Teacher Results</title>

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

<h2>Enter Student Results</h2>

<?php echo $message; ?>

<!-- CLASS FILTER -->

<form method="GET">

<label>Select Class</label>

<select name="class_id" onchange="this.form.submit()" required>

    <option value="">
        -- Choose Class --
    </option>

    <?php foreach($classes as $class): ?>

        <option
            value="<?php echo $class['class_id']; ?>"
            <?php
            if(
                isset($_GET['class_id']) &&
                $_GET['class_id'] == $class['class_id']
            ){
                echo "selected";
            }
            ?>
        >

            <?php
            echo htmlspecialchars(
                $class['class_name']
            );
            ?>

        </option>

    <?php endforeach; ?>

</select>

</form>

</div>

<?php if($students): ?>

<div class="card">

<form method="POST">

<label>Select Subject</label>

<select name="subject_id" required>

    <option value="">
        -- Choose Subject --
    </option>

    <?php foreach($subjects as $subject): ?>

        <option
            value="<?php echo $subject['subject_id']; ?>"
        >

            <?php
            echo htmlspecialchars(
                $subject['subject_name']
            );
            ?>

        </option>

    <?php endforeach; ?>

</select>

<label>Select Exam</label>

<select name="exam_id" required>

    <option value="">
        -- Choose Exam --
    </option>

    <?php foreach($exams as $exam): ?>

        <option
            value="<?php echo $exam['exam_id']; ?>"
        >

            <?php
            echo htmlspecialchars(
                $exam['exam_name']
            );
            ?>

        </option>

    <?php endforeach; ?>

</select>

<table>

<tr>

    <th>Student</th>
    <th>Marks</th>

</tr>

<?php foreach($students as $student): ?>

<tr>

    <td>

        <?php
        echo htmlspecialchars(
            $student['first_name']
            . ' ' .
            $student['last_name']
        );
        ?>

    </td>

    <td>

        <input
            type="number"
            name="marks[<?php echo $student['student_id']; ?>]"
            min="0"
            max="100"
        >

    </td>

</tr>

<?php endforeach; ?>

</table>

<br>

<button type="submit">

    Save Results

</button>

</form>

</div>

<?php endif; ?>

</div>

</body>
</html>