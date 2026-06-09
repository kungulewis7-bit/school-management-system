<?php

include 'role_auth.php';
include 'db.php';

require
$message = "";

/* =========================
   ADD EXAM
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $exam_name = trim($_POST['exam_name']);
    $term      = trim($_POST['term']);
    $exam_date = trim($_POST['exam_date']);

    if (
        empty($exam_name) ||
        empty($term) ||
        empty($exam_date)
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
                SELECT exam_id
                FROM exams
                WHERE exam_name = ?
                AND term = ?
            ");

            $check->execute([
                $exam_name,
                $term
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    'Exam already exists for this term.'
                );
            }

            /* INSERT EXAM */

            $stmt = $pdo->prepare("
                INSERT INTO exams
                (
                    exam_name,
                    term,
                    exam_date
                )
                VALUES
                (
                    ?,
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $exam_name,
                $term,
                $exam_date
            ]);

            $message = "
            <div class='success'>
                Exam added successfully!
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
   FETCH EXAMS
========================= */

$stmt = $pdo->query("
    SELECT *
    FROM exams
    ORDER BY exam_date
     DESC
");

$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Exams Module</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<!-- ADD EXAM -->

<div class="card">

    <h2>Add Exam</h2>

    <?php echo $message; ?>

    <form method="POST">

        <div class="form-group">

            <label>Exam Name</label>

            <input
                type="text"
                name="exam_name"
                placeholder="Example: Mid Term"
                required
            >

        </div>

        <div class="form-group">

            <label>Term</label>

            <select name="term" required>

                <option value="">
                    -- Select Term --
                </option>

                <option value="Term 1">
                    Term 1
                </option>

                <option value="Term 2">
                    Term 2
                </option>

                <option value="Term 3">
                    Term 3
                </option>

            </select>

        </div>

        <div class="form-group">

            <label>Exam Date</label>

            <input
                type="date"
                name="exam_date"
                required
            >

        </div>

        <button type="submit">

            Save Exam

        </button>

    </form>

</div>

<!-- EXAMS TABLE -->

<div class="card">

    <h2>All Exams</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Exam Name</th>
            <th>Term</th>
            <th>Date</th>
            <th>Actions</th>

        </tr>

        <?php if($exams): ?>

            <?php foreach($exams as $exam): ?>

            <tr>

                <td>
                    <?php echo $exam['exam_id']; ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $exam['exam_name']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $exam['term']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $exam['exam_date']
                    );
                    ?>
                </td>

                <td>

                    <a
                        href="edit_exam.php?id=<?php echo $exam['exam_id']; ?>"
                        class="action-btn edit"
                    >
                        Edit
                    </a>

                    <a
                        href="delete_exam.php?id=<?php echo $exam['exam_id']; ?>"
                        class="action-btn delete"
                        onclick="return confirm('Delete this exam?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="5">

                No exams found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>