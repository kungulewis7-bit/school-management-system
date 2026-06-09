<?php

session_start();
include_once 'db.php';

// 🔐 ADMIN ONLY
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

$message = "";

/* =========================
   ASSIGN PARENT
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = $_POST['student_id'];
    $parent_id  = $_POST['parent_id'];

    try {

        $stmt = $pdo->prepare("
            UPDATE students
            SET parent_user_id = :parent
            WHERE student_id = :student
        ");

        $stmt->execute([
            'parent'  => $parent_id,
            'student' => $student_id
        ]);

        $message = "Parent assigned successfully!";

    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

/* =========================
   FETCH STUDENTS
========================= */
$students = $pdo->query("
    SELECT student_id, first_name, last_name, admission_no
    FROM students
    ORDER BY first_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH PARENTS
========================= */
$parents = $pdo->query("
    SELECT user_id, username
    FROM users
    WHERE role = 'parent'
    ORDER BY username ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Assign Parent</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>Assign Parent to Student</h2>

    <?php if($message) echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">

        <!-- STUDENT -->

        <select name="student_id" required>

            <option value="">
                Select Student
            </option>

            <?php foreach($students as $s){ ?>

                <option value="<?php echo $s['student_id']; ?>">

                    <?php
                    echo $s['first_name']
                        . " "
                        . $s['last_name']
                        . " ("
                        . $s['admission_no']
                        . ")";
                    ?>

                </option>

            <?php } ?>

        </select>

        <!-- PARENT -->

        <select name="parent_id" required>

            <option value="">
                Select Parent
            </option>

            <?php foreach($parents as $p){ ?>

                <option value="<?php echo $p['user_id']; ?>">

                    <?php echo $p['username']; ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit">

            Assign Parent

        </button>

    </form>

</div>

</body>

</html>