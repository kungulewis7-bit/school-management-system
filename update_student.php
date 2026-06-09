<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK ID
========================= */
if (!isset($_GET['id'])) {
    die("Student ID missing.");
}

$id = intval($_GET['id']);

/* =========================
   FETCH STUDENT
========================= */
$stmt = $pdo->prepare("
    SELECT *
    FROM students
    WHERE student_id = ?
");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

/* =========================
   CHECK STUDENT
========================= */
if (!$student) {
    die("Student not found.");
}

/* =========================
   UPDATE STUDENT
========================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name   = trim($_POST['first_name']);
    $last_name    = trim($_POST['last_name']);
    $admission_no = trim($_POST['admission_no']);
    $class_id     = $_POST['class_id'];

    $update = $pdo->prepare("
        UPDATE students
        SET
            first_name = ?,
            last_name = ?,
            admission_no = ?,
            class_id = ?
        WHERE student_id = ?
    ");

    $update->execute([
        $first_name,
        $last_name,
        $admission_no,
        $class_id,
        $id
    ]);

    header("Location: students.php");
    exit;
}

/* =========================
   FETCH CLASSES
========================= */
$classes = $pdo->query("
    SELECT *
    FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<div class="container">

<h2>Update Student</h2>

<form method="POST">

    <label>First Name</label>
    <input
        type="text"
        name="first_name"
        value="<?php echo htmlspecialchars($student['first_name']); ?>"
        required
    >

    <label>Last Name</label>
    <input
        type="text"
        name="last_name"
        value="<?php echo htmlspecialchars($student['last_name']); ?>"
        required
    >

    <label>Admission Number</label>
    <input
        type="text"
        name="admission_no"
        value="<?php echo htmlspecialchars($student['admission_no']); ?>"
        required
    >

    <label>Class</label>

    <select name="class_id" required>

        <?php foreach($classes as $class): ?>

            <option
                value="<?php echo $class['class_id']; ?>"

                <?php
                if ($student['class_id'] == $class['class_id']) {
                    echo "selected";
                }
                ?>
            >
                <?php echo htmlspecialchars($class['class_name']); ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">
        Update Student
    </button>

</form>

</div>

</body>
</html>