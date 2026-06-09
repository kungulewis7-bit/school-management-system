<?php

include 'auth.php';
include 'db.php';

$message = "";

/* =========================
   ADD SUBJECT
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

            /* CHECK DUPLICATE */

            $check = $pdo->prepare("
                SELECT subject_id
                FROM subjects
                WHERE subject_name = ?
                OR subject_code = ?
            ");

            $check->execute([
                $subject_name,
                $subject_code
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    'Subject already exists.'
                );
            }

            /* INSERT SUBJECT */

            $stmt = $pdo->prepare("
                INSERT INTO subjects
                (
                    subject_name,
                    subject_code
                )
                VALUES
                (
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $subject_name,
                $subject_code
            ]);

            $message = "
            <div class='success'>
                Subject added successfully!
            </div>
            ";

        } catch (Exception $e) {

            $message = "
            <div class='error'>
                Error: " . $e->getMessage() . "
            </div>
            ";
        }
    }
}

/* =========================
   FETCH SUBJECTS
========================= */

$stmt = $pdo->query("
    SELECT *
    FROM subjects
    ORDER BY subject_name ASC
");

$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Subjects Module</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<!-- ADD SUBJECT -->

<div class="card">

    <h2>Add Subject</h2>

    <?php echo $message; ?>

    <form method="POST">

        <div class="form-group">

            <label>Subject Name</label>

            <input
                type="text"
                name="subject_name"
                placeholder="Example: Mathematics"
                required
            >

        </div>

        <div class="form-group">

            <label>Subject Code</label>

            <input
                type="text"
                name="subject_code"
                placeholder="Example: MAT101"
                required
            >

        </div>

        <button type="submit">

            Save Subject

        </button>

    </form>

</div>

<!-- SUBJECT LIST -->

<div class="card">

    <h2>All Subjects</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Subject Name</th>
            <th>Subject Code</th>
            <th>Actions</th>

        </tr>

        <?php if($subjects): ?>

            <?php foreach($subjects as $subject): ?>

            <tr>

                <td>
                    <?php echo $subject['subject_id']; ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $subject['subject_name']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $subject['subject_code']
                    );
                    ?>
                </td>

                <td>

                    <a
                        href="edit_subject.php?id=<?php echo $subject['subject_id']; ?>"
                        class="action-btn edit"
                    >
                        Edit
                    </a>

                    <a
                        href="delete_subject.php?id=<?php echo $subject['subject_id']; ?>"
                        class="action-btn delete"
                        onclick="return confirm('Delete this subject?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="4">

                No subjects found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>