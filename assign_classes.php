<?php

session_start();
include_once 'db.php';

// 🔐 ONLY ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// FETCH DATA
$teachers = $pdo->query("SELECT * FROM teachers")->fetchAll();
$classes  = $pdo->query("SELECT * FROM classes")->fetchAll();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teacher_id = $_POST['teacher_id'];
    $class_id   = $_POST['class_id'];

    $stmt = $pdo->prepare("
        INSERT INTO teacher_classes (teacher_id, class_id)
        VALUES (?, ?)
    ");

    $stmt->execute([$teacher_id, $class_id]);

    $message = "Teacher assigned successfully!";
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Assign Class</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

</head>

<body>

<div class="box">

    <h2>Assign Teacher to Class</h2>

    <?php if($message) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">

        <label>Teacher</label>
        <select name="teacher_id">

            <?php foreach($teachers as $t){ ?>
                <option value="<?php echo $t['teacher_id']; ?>">
                    <?php echo $t['first_name'] . " " . $t['last_name']; ?>
                </option>
            <?php } ?>

        </select>

        <label>Class</label>
        <select name="class_id">

            <?php foreach($classes as $c){ ?>
                <option value="<?php echo $c['class_id']; ?>">
                    <?php echo $c['class_name']; ?>
                </option>
            <?php } ?>

        </select>

        <button type="submit">Assign</button>

    </form>

</div>

</body>

</html>