<?php

include 'role_auth.php';
include 'db.php';

/* =========================
   ADMIN ONLY
========================= */

requireRole(['admin']);

$message = "";

/* =========================
   HANDLE FORM
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $staff_no   = trim($_POST['staff_number']);
    $subject    = trim($_POST['subject_specialization']);

    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $password   = trim($_POST['password']);

    /* VALIDATION */

    if (
        empty($first_name) ||
        empty($last_name) ||
        empty($staff_no) ||
        empty($subject) ||
        empty($username) ||
        empty($email) ||
        empty($password)
    ) {

        $message = "
        <div class='error'>
            All fields are required.
        </div>
        ";

    } else {

        try {

            $pdo->beginTransaction();

            /* =========================
               CHECK USERNAME
            ========================= */

            $check = $pdo->prepare("
                SELECT user_id
                FROM users
                WHERE username = ?
            ");

            $check->execute([$username]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Username already exists."
                );
            }

            /* =========================
               CHECK STAFF NUMBER
            ========================= */

            $check = $pdo->prepare("
                SELECT teacher_id
                FROM teachers
                WHERE staff_number = ?
            ");

            $check->execute([$staff_no]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Staff number already exists."
                );
            }

            /* =========================
               HASH PASSWORD
            ========================= */

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            /* =========================
               INSERT USER ACCOUNT
            ========================= */

            $stmt = $pdo->prepare("
                INSERT INTO users
                (
                    username,
                    email,
                    password_hash,
                    role
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    'teacher'
                )
            ");

            $stmt->execute([
                $username,
                $email,
                $hashedPassword
            ]);

            $user_id = $pdo->lastInsertId();

            /* =========================
               INSERT TEACHER
            ========================= */

            $stmt = $pdo->prepare("
                INSERT INTO teachers
                (
                    user_id,
                    first_name,
                    last_name,
                    staff_number,
                    subject_specialization
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $user_id,
                $first_name,
                $last_name,
                $staff_no,
                $subject
            ]);

            $pdo->commit();

            $message = "
            <div class='success'>
                Teacher account created successfully!
            </div>
            ";

        } catch (Exception $e) {

            $pdo->rollBack();

            $message = "
            <div class='error'>
                Error: " . $e->getMessage() . "
            </div>
            ";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Add Teacher</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Add Teacher</h2>

<?php echo $message; ?>

<form method="POST">

    <div class="form-group">

        <label>First Name</label>

        <input
            type="text"
            name="first_name"
            required
        >

    </div>

    <div class="form-group">

        <label>Last Name</label>

        <input
            type="text"
            name="last_name"
            required
        >

    </div>

    <div class="form-group">

        <label>Staff Number</label>

        <input
            type="text"
            name="staff_number"
            required
        >

    </div>

    <div class="form-group">

        <label>Subject Specialization</label>

        <input
            type="text"
            name="subject_specialization"
            required
        >

    </div>

    <hr><br>

    <div class="form-group">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

    </div>

    <div class="form-group">

        <label>Email</label>

        <input
            type="email"
            name="email"
            required
        >

    </div>

    <div class="form-group">

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

    </div>

    <button type="submit">

        Create Teacher Account

    </button>

</form>

</div>

</body>
</html>