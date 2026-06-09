<?php

session_start();

include_once 'db.php';

// CHECK ADMIN ACCESS
if(
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
){
    header("Location: login.php");
    exit();
}

// VALIDATE ID
$id = $_GET['id'] ?? null;

if(!$id || !is_numeric($id)){
    die("Invalid student ID.");
}

// FETCH STUDENT
$stmt = $pdo->prepare(
    "SELECT * FROM students WHERE student_id = ?"
);

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

// STUDENT NOT FOUND
if(!$student){
    die("Student not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Student</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="form-box">

    <h2>Edit Student Record</h2>

    <form action="update_student.php" method="POST">

        <!-- HIDDEN ID -->
        <input
            type="hidden"
            name="student_id"
            value="<?php echo $student['student_id']; ?>"
        >

        <!-- FIRST NAME -->
        <div class="form-group">

            <label>First Name</label>

            <input
                type="text"
                name="first_name"
                value="<?php echo htmlspecialchars($student['first_name']); ?>"
                required
            >

        </div>

        <!-- LAST NAME -->
        <div class="form-group">

            <label>Last Name</label>

            <input
                type="text"
                name="last_name"
                value="<?php echo htmlspecialchars($student['last_name']); ?>"
                required
            >

        </div>

        <!-- ADMISSION -->
        <div class="form-group">

            <label>Admission No</label>

            <input
                type="text"
                name="admission_no"
                value="<?php echo htmlspecialchars($student['admission_no']); ?>"
                required
            >

        </div>

        <button type="submit">

            Update Record

        </button>

    </form>

</div>

</body>
</html>