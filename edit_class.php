<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK ID
========================= */

if (!isset($_GET['id'])) {
    die("Class ID missing.");
}

$id = $_GET['id'];

/* =========================
   FETCH CLASS
========================= */

$stmt = $pdo->prepare("
    SELECT *
    FROM classes
    WHERE class_id = ?
");

$stmt->execute([$id]);

$class = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$class) {
    die("Class not found.");
}

$message = "";

/* =========================
   UPDATE CLASS
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $class_name = trim($_POST['class_name']);

    if (empty($class_name)) {

        $message = "
        <div class='error'>
            Class name is required.
        </div>
        ";

    } else {

        try {

            /* CHECK DUPLICATE */

            $check = $pdo->prepare("
                SELECT class_id
                FROM classes
                WHERE class_name = ?
                AND class_id != ?
            ");

            $check->execute([
                $class_name,
                $id
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Another class with this name already exists."
                );
            }

            /* UPDATE */

            $update = $pdo->prepare("
                UPDATE classes
                SET class_name = ?
                WHERE class_id = ?
            ");

            $update->execute([
                $class_name,
                $id
            ]);

            $message = "
            <div class='success'>
                Class updated successfully!
            </div>
            ";

            /* REFRESH DATA */

            $stmt = $pdo->prepare("
                SELECT *
                FROM classes
                WHERE class_id = ?
            ");

            $stmt->execute([$id]);

            $class = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {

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

<title>Edit Class</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<a href="classes.php" class="back-btn">
    ← Back To Classes
</a>

<h2>Edit Class</h2>

<?php echo $message; ?>

<form method="POST">

    <div class="form-group">

        <label>Class Name</label>

        <input
            type="text"
            name="class_name"
            value="<?php echo htmlspecialchars($class['class_name']); ?>"
            required
        >

    </div>

    <button type="submit">

        Update Class

    </button>

</form>

</div>

</body>
</html>