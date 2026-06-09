<?php

include 'auth.php';
include 'db.php';

$message = "";

/* =========================
   FETCH CLASSES
========================= */

$classes = $pdo->query("
    SELECT * FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   SAVE STUDENT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CLEAN INPUTS
    $fname    = trim($_POST['first_name']);
    $lname    = trim($_POST['last_name']);
    $adm      = trim($_POST['admission_no']);
    $class_id = trim($_POST['class_id']);
    $dob      = trim($_POST['date_of_birth']);
    $gender   = trim($_POST['gender']);
    $user     = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $photoName = null;

    /* VALIDATION */

    if (
        empty($fname) ||
        empty($lname) ||
        empty($adm) ||
        empty($class_id) ||
        empty($dob) ||
        empty($gender) ||
        empty($user) ||
        empty($email) ||
        empty($password)
    ) {

        $message = "<div class='error'>All fields are required!</div>";

    } else {

        try {

            $pdo->beginTransaction();

            /* =========================
               CHECK USERNAME
            ========================= */

            $checkUser = $pdo->prepare("
                SELECT user_id
                FROM users
                WHERE username = :u
            ");

            $checkUser->execute([
                ':u' => $user
            ]);

            if ($checkUser->rowCount() > 0) {
                throw new Exception("Username already exists!");
            }

            /* =========================
               CHECK ADMISSION NUMBER
            ========================= */

            $checkAdm = $pdo->prepare("
                SELECT student_id
                FROM students
                WHERE admission_no = :adm
            ");

            $checkAdm->execute([
                ':adm' => $adm
            ]);

            if ($checkAdm->rowCount() > 0) {
                throw new Exception("Admission number already exists!");
            }

            /* =========================
               PHOTO UPLOAD
            ========================= */

            if (
                isset($_FILES['photo']) &&
                $_FILES['photo']['error'] == 0
            ) {

                $allowed = ['jpg', 'jpeg', 'png'];

                $fileName = $_FILES['photo']['name'];
                $tmpName  = $_FILES['photo']['tmp_name'];

                $ext = strtolower(
                    pathinfo($fileName, PATHINFO_EXTENSION)
                );

                if (!in_array($ext, $allowed)) {
                    throw new Exception(
                        "Only JPG, JPEG, PNG files allowed."
                    );
                }

                // CREATE FOLDER IF NOT EXISTS
                if (!is_dir('uploads/students')) {
                    mkdir('uploads/students', 0777, true);
                }

                $photoName =
                    time() . '_' . uniqid() . '.' . $ext;

                $uploadPath =
                    "uploads/students/" . $photoName;

                if (
                    !move_uploaded_file(
                        $tmpName,
                        $uploadPath
                    )
                ) {
                    throw new Exception(
                        "Failed to upload photo."
                    );
                }
            }

            /* =========================
               HASH PASSWORD
            ========================= */

            $pass = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            /* =========================
               INSERT USER
            ========================= */

            $stmt1 = $pdo->prepare("
                INSERT INTO users
                (
                    username,
                    email,
                    password_hash,
                    role
                )
                VALUES
                (
                    :u,
                    :e,
                    :p,
                    'student'
                )
            ");

            $stmt1->execute([

                ':u' => $user,
                ':e' => $email,
                ':p' => $pass

            ]);

            $new_user_id = $pdo->lastInsertId();

            /* =========================
               INSERT STUDENT
            ========================= */

            $stmt2 = $pdo->prepare("
                INSERT INTO students
                (
                    user_id,
                    class_id,
                    first_name,
                    last_name,
                    admission_no,
                    date_of_birth,
                    gender,
                    photo
                )
                VALUES
                (
                    :uid,
                    :cid,
                    :fn,
                    :ln,
                    :adm,
                    :dob,
                    :gender,
                    :photo
                )
            ");

            $stmt2->execute([

                ':uid'    => $new_user_id,
                ':cid'    => $class_id,
                ':fn'     => $fname,
                ':ln'     => $lname,
                ':adm'    => $adm,
                ':dob'    => $dob,
                ':gender' => $gender,
                ':photo'  => $photoName

            ]);

            $pdo->commit();

            $message = "
            <div class='success'>
                Student created successfully!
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
<title>Add Student</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Add Student</h2>

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <label>First Name</label>
        <input type="text" name="first_name" required>
    </div>

    <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="last_name" required>
    </div>

    <div class="form-group">
        <label>Admission Number</label>
        <input type="text" name="admission_no" required>
    </div>

    <div class="form-group">
        <label>Gender</label>

        <select name="gender" required>

            <option value="">
                Select Gender
            </option>

            <option value="Male">
                Male
            </option>

            <option value="Female">
                Female
            </option>

        </select>
    </div>

    <div class="form-group">
        <label>Class</label>

        <select name="class_id" required>

            <option value="">
                Select Class
            </option>

            <?php foreach($classes as $class): ?>

                <option value="<?php echo $class['class_id']; ?>">

                    <?php
                    echo htmlspecialchars(
                        $class['class_name']
                    );
                    ?>

                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="form-group">
        <label>Date of Birth</label>
        <input type="date"
               name="date_of_birth"
               required>
    </div>

    <div class="form-group">
        <label>Student Photo</label>
        <input type="file" name="photo">
    </div>

    <div class="form-group">
        <label>Username</label>
        <input type="text"
               name="username"
               required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email"
               name="email"
               required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password"
               name="password"
               required>
    </div>

    <button type="submit">
        Save Student
    </button>

</form>

</div>

</body>
</html>