<?php

session_start();
include_once 'db.php';

/* =========================
   ADMIN ONLY
========================= */

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {

    header("Location: index.php");
    exit();
}

/* =========================
   GET TEACHER ID
========================= */

$teacher_id = $_GET['id'] ?? null;

if (!$teacher_id) {

    die("Teacher ID missing.");
}

/* =========================
   FETCH TEACHER
========================= */

$stmt = $pdo->prepare("

SELECT *

FROM teachers

WHERE teacher_id = :id

LIMIT 1

");

$stmt->execute([
    ':id' => $teacher_id
]);

$teacher = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$teacher) {

    die("Teacher not found.");
}

/* =========================
   UPDATE TEACHER
========================= */

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);

    try {

        $stmt = $pdo->prepare("

        UPDATE teachers

        SET

            first_name = :fname,
            last_name  = :lname,
            email      = :email,
            phone      = :phone

        WHERE teacher_id = :id

        ");

        $stmt->execute([

            ':fname' => $first_name,
            ':lname' => $last_name,
            ':email' => $email,
            ':phone' => $phone,
            ':id'    => $teacher_id

        ]);

        $message = "Teacher updated successfully!";

        /* REFRESH DATA */

        $stmt = $pdo->prepare("

        SELECT *

        FROM teachers

        WHERE teacher_id = :id

        ");

        $stmt->execute([
            ':id' => $teacher_id
        ]);

        $teacher = $stmt->fetch(PDO::FETCH_ASSOC);

    } catch(PDOException $e) {

        $message = "Error: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Update Teacher</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>Update Teacher</h2>

    <?php if($message != ""){ ?>

        <div class="message">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>

    <form method="POST">

        <div class="form-group">

            <label>First Name</label>

            <input
                type="text"
                name="first_name"
                value="<?php echo htmlspecialchars($teacher['first_name']); ?>"
                required
            >

        </div>

        <div class="form-group">

            <label>Last Name</label>

            <input
                type="text"
                name="last_name"
                value="<?php echo htmlspecialchars($teacher['last_name']); ?>"
                required
            >

        </div>

        <div class="form-group">

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($teacher['email']); ?>"
            >

        </div>

        <div class="form-group">

            <label>Phone</label>

            <input
                type="text"
                name="phone"
                value="<?php echo htmlspecialchars($teacher['phone']); ?>"
            >

        </div>

        <button type="submit">

            Update Teacher

        </button>

    </form>

    <a
        href="teachers.php"
        class="back"
    >

        ← Back To Teachers

    </a>

</div>

</body>
</html>