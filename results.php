<?php

include 'auth.php';
include 'db.php';

$message = "";

/* =========================
   SAVE RESULTS
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = trim($_POST['student_id']);
    $subject_id = trim($_POST['subject_id']);
    $exam_id    = trim($_POST['exam_id']);
    $marks      = trim($_POST['marks']);

    if (
        empty($student_id) ||
        empty($subject_id) ||
        empty($exam_id) ||
        $marks === ''
    ) {

        $message = "
        <div class='error'>
            All fields are required.
        </div>
        ";

    } else {

        try {

            /* CHECK DUPLICATE RESULT */

            $check = $pdo->prepare("
                SELECT result_id
                FROM results
                WHERE student_id = ?
                AND subject_id = ?
                AND exam_id = ?
            ");

            $check->execute([
                $student_id,
                $subject_id,
                $exam_id
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Results already entered for this student."
                );
            }

            /* INSERT RESULT */

            $stmt = $pdo->prepare("
                INSERT INTO results
                (
                    student_id,
                    subject_id,
                    exam_id,
                    marks
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $student_id,
                $subject_id,
                $exam_id,
                $marks
            ]);

            $message = "
            <div class='success'>
                Results saved successfully!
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
   FETCH STUDENTS
========================= */

$students = $pdo->query("
    SELECT *
    FROM students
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
   FETCH EXAMS
========================= */

$exams = $pdo->query("
    SELECT *
    FROM exams
    ORDER BY exam_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH RESULTS
========================= */

$stmt = $pdo->query("

SELECT
    results.*,
    students.first_name,
    students.last_name,
    subjects.subject_name,
    exams.exam_name

FROM results

LEFT JOIN students
ON results.student_id = students.student_id

LEFT JOIN subjects
ON results.subject_id = subjects.subject_id

LEFT JOIN exams
ON results.exam_id = exams.exam_id

ORDER BY result_id DESC

");

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Results Module</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<!-- RESULT FORM -->

<div class="card">

    <h2>Enter Student Results</h2>

    <?php echo $message; ?>

    <form method="POST">

        <div class="form-group">

            <label>Select Student</label>

            <select name="student_id" required>

                <option value="">
                    -- Choose Student --
                </option>

                <?php foreach($students as $student): ?>

                    <option
                        value="<?php echo $student['student_id']; ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $student['first_name']
                            . ' ' .
                            $student['last_name']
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
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Select Exam</label>

            <select name="exam_id" required>

                <option value="">
                    -- Choose Exam --
                </option>

                <?php foreach($exams as $exam): ?>

                    <option
                        value="<?php echo $exam['exam_id']; ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $exam['exam_name']
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Marks</label>

            <input
                type="number"
                name="marks"
                min="0"
                max="100"
                required
            >

        </div>

        <button type="submit">

            Save Result

        </button>

    </form>

</div>

<!-- RESULTS TABLE -->

<div class="card">

    <h2>Student Results</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Student</th>
            <th>Subject</th>
            <th>Exam</th>
            <th>Marks</th>
            <th>Action</th>

        </tr>

        <?php if($results): ?>

            <?php foreach($results as $row): ?>

            <tr>

                <td>
                    <?php echo $row['result_id']; ?>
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
                        $row['exam_name']
                    );
                    ?>
                </td>

                <td>
                    <?php echo $row['marks']; ?>
                </td>

                <td>

                    <a
                        href="delete_result.php?id=<?php echo $row['result_id']; ?>"
                        class="delete-btn"
                        onclick="return confirm('Delete result?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="6">

                No results found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>