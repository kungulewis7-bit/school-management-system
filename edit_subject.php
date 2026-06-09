<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK SUBJECT ID
========================= */

if (!isset($_GET['id'])) {
    die("Subject ID missing.");
}

$id = $_GET['id'];

/* =========================
   FETCH SUBJECT
========================= */

$stmt = $pdo->prepare("
    SELECT *
    FROM subjects
    WHERE subject_id = ?
");

$stmt->execute([$id]);

$subject = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$subject) {
    die("Subject not found.");
}

$message = "";

/* =========================
   UPDATE SUBJECT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $subject_name = trim($_POST['subject_name']);
    $subject_code = trim($_POST['subject_code']);

    if (
        empty($subject_name) ||
        empty($subject_code)
    ) {

        $message = "
        <div class='error'>
            All fields are required.
        </div>
        ";

    } else {

        try {

            /* CHECK DUPLICATES */

            $check = $pdo->prepare("
                SELECT subject_id
                FROM subjects
                WHERE
                    (
                        subject_name = ?
                        OR subject_code = ?
                    )
                AND subject_id != ?
            ");

            $check->execute([
                $subject_name,
                $subject_code,
                $id
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Another subject already uses this name or code."
                );
            }

            /* UPDATE SUBJECT */

            $update = $pdo->prepare("
                UPDATE subjects
                SET
                    subject_name = ?,
                    subject_code = ?
                WHERE subject_id = ?
            ");

            $update->execute([
                $subject_name,
                $subject_code,
                $id
            ]);

            $message = "
            <div class='success'>
                Subject updated successfully!
            </div>
            ";

            /* REFRESH SUBJECT */

            $stmt = $pdo->prepare("
                SELECT *
                FROM subjects
                WHERE subject_id = ?
            ");

            $stmt->execute([$id]);

            $subject = $stmt->fetch(PDO::FETCH_ASSOC);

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

<title>Edit Subject</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<a href="subjects.php" class="back-btn">
    ← Back To Subjects
</a>

<h2>Edit Subject</h2>

<?php echo $message; ?>

<form method="POST">

    <div class="form-group">

        <label>Subject Name</label>

        <input
            type="text"
            name="subject_name"
            value="<?php echo htmlspecialchars($subject['subject_name']); ?>"
            required
        >

    </div>

    <div class="form-group">

        <label>Subject Code</label>

        <input
            type="text"
            name="subject_code"
            value="<?php echo htmlspecialchars($subject['subject_code']); ?>"
            required
        >

    </div>

    <button type="submit">

        Update Subject

    </button>

</form>

</div>

</body>
</html>