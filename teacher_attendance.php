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
   SAVE ATTENDANCE
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $class_id = $_POST['class_id'];
    $date = date('Y-m-d');

    try {

        foreach ($_POST['attendance'] as $student_id => $status) {

            /* CHECK DUPLICATE */

            $check = $pdo->prepare("
                SELECT id
                FROM attendance
                WHERE student_id = ?
                AND date = ?
            ");

            $check->execute([
                $student_id,
                $date
            ]);

            if ($check->rowCount() > 0) {
                continue;
            }

            /* INSERT ATTENDANCE */

            $stmt = $pdo->prepare("
                INSERT INTO attendance
                (
                    student_id,
                    class_id,
                    date,
                    status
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
                $class_id,
                $date,
                $status
            ]);
        }

        $message = "
        <div class='success'>
            Attendance saved successfully!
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

<title>Teacher Attendance</title>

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

<h2>Mark Attendance</h2>

<?php echo $message; ?>

<!-- CLASS SELECT -->

<form method="GET">

<label>Select Class</label>

<br><br>

<select
    name="class_id"
    onchange="this.form.submit()"
    required
>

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

<input
    type="hidden"
    name="class_id"
    value="<?php echo $class_id; ?>"
>

<table>

<tr>

    <th>Student Name</th>
    <th>Present</th>
    <th>Absent</th>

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
    type="radio"
    name="attendance[<?php echo $student['student_id']; ?>]"
    value="Present"
    required
>

</td>

<td>

<input
    type="radio"
    name="attendance[<?php echo $student['student_id']; ?>]"
    value="Absent"
>

</td>

</tr>

<?php endforeach; ?>

</table>

<br>

<button type="submit">

    Save Attendance

</button>

</form>

</div>

<?php endif; ?>

</div>

</body>
</html>