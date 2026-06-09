<?php

include 'auth.php';
include 'db.php';

$message = "";

/* =========================
   ASSIGN SUBJECT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teacher_id = trim($_POST['teacher_id']);
    $subject_id = trim($_POST['subject_id']);

    if (
        empty($teacher_id) ||
        empty($subject_id)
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
                SELECT id
                FROM teacher_subjects
                WHERE teacher_id = ?
                AND subject_id = ?
            ");

            $check->execute([
                $teacher_id,
                $subject_id
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "This teacher already teaches this subject."
                );
            }

            /* ASSIGN SUBJECT */

            $stmt = $pdo->prepare("
                INSERT INTO teacher_subjects
                (
                    teacher_id,
                    subject_id
                )
                VALUES
                (
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $teacher_id,
                $subject_id
            ]);

            $message = "
            <div class='success'>
                Subject assigned successfully!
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
   FETCH TEACHERS
========================= */

$teachers = $pdo->query("
    SELECT *
    FROM teachers
    ORDER BY first_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH SUBJECTS
========================= */

$subjects = $pdo->query("
    SELECT *
    FROM subjects
    ORDER BY subject_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH ASSIGNMENTS
========================= */

$stmt = $pdo->query("

SELECT
    teacher_subjects.*,
    teachers.first_name,
    teachers.last_name,
    subjects.subject_name,
    subjects.subject_code

FROM teacher_subjects

LEFT JOIN teachers
ON teacher_subjects.teacher_id = teachers.teacher_id

LEFT JOIN subjects
ON teacher_subjects.subject_id = subjects.subject_id

ORDER BY teachers.first_name ASC

");

$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Assign Subjects To Teachers</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<!-- ASSIGN FORM -->

<div class="card">

    <h2>Assign Subject To Teacher</h2>

    <?php echo $message; ?>

    <form method="POST">

        <div class="form-group">

            <label>Select Teacher</label>

            <select name="teacher_id" required>

                <option value="">
                    -- Choose Teacher --
                </option>

                <?php foreach($teachers as $teacher): ?>

                    <option
                        value="<?php echo $teacher['teacher_id']; ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $teacher['first_name']
                            . ' ' .
                            $teacher['last_name']
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Select Subject</label>

            <select name="subject_id" required>

                <option value="">
                    -- Choose Subject --
                </option>

                <?php foreach($subjects as $subject): ?>

                    <option
                        value="<?php echo $subject['subject_id']; ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $subject['subject_name']
                            . ' (' .
                            $subject['subject_code'] .
                            ')'
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit">

            Assign Subject

        </button>

    </form>

</div>

<!-- ASSIGNMENT TABLE -->

<div class="card">

    <h2>Teacher Subject Assignments</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Teacher</th>
            <th>Subject</th>
            <th>Code</th>
            <th>Action</th>

        </tr>

        <?php if($assignments): ?>

            <?php foreach($assignments as $row): ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $row['first_name']
                        . ' ' .
                        $row['last_name']
                    );
                    ?>

                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $row['subject_name']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo htmlspecialchars(
                        $row['subject_code']
                    );
                    ?>
                </td>

                <td>

                    <a
                        href="delete_teacher_subject.php?id=<?php echo $row['id']; ?>"
                        class="delete-btn"
                        onclick="return confirm('Remove assignment?')"
                    >
                        Remove
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="5">

                No assignments found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>