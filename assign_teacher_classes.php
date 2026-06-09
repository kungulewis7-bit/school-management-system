<?php

include 'auth.php';
include 'db.php';

$message = "";

/* =========================
   ASSIGN TEACHER TO CLASS
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teacher_id = trim($_POST['teacher_id']);
    $class_id   = trim($_POST['class_id']);

    if (
        empty($teacher_id) ||
        empty($class_id)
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
                FROM teacher_classes
                WHERE teacher_id = ?
                AND class_id = ?
            ");

            $check->execute([
                $teacher_id,
                $class_id
            ]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Teacher already assigned to this class."
                );
            }

            /* INSERT */

            $stmt = $pdo->prepare("
                INSERT INTO teacher_classes
                (
                    teacher_id,
                    class_id
                )
                VALUES
                (
                    ?,
                    ?
                )
            ");

            $stmt->execute([
                $teacher_id,
                $class_id
            ]);

            $message = "
            <div class='success'>
                Teacher assigned successfully!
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
   FETCH CLASSES
========================= */

$classes = $pdo->query("
    SELECT *
    FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   FETCH ASSIGNMENTS
========================= */

$stmt = $pdo->query("

SELECT
    teacher_classes.*,
    teachers.first_name,
    teachers.last_name,
    classes.class_name

FROM teacher_classes

LEFT JOIN teachers
ON teacher_classes.teacher_id = teachers.teacher_id

LEFT JOIN classes
ON teacher_classes.class_id = classes.class_id

ORDER BY classes.class_name ASC

");

$assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Assign Teachers To Classes</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<!-- ASSIGN FORM -->

<div class="card">

    <h2>Assign Teacher To Class</h2>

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

            <label>Select Class</label>

            <select name="class_id" required>

                <option value="">
                    -- Choose Class --
                </option>

                <?php foreach($classes as $class): ?>

                    <option
                        value="<?php echo $class['class_id']; ?>"
                    >

                        <?php
                        echo htmlspecialchars(
                            $class['class_name']
                        );
                        ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button type="submit">

            Assign Teacher

        </button>

    </form>

</div>

<!-- ASSIGNMENT TABLE -->

<div class="card">

    <h2>Teacher Class Assignments</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Teacher</th>
            <th>Class</th>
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
                        $row['class_name']
                    );
                    ?>
                </td>

                <td>

                    <a
                        href="delete_teacher_class.php?id=<?php echo $row['id']; ?>"
                        class="remove-btn"
                        onclick="return confirm('Remove assignment?')"
                    >
                        Remove
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="4">

                No assignments found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>