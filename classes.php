<?php

include 'auth.php';
include 'db.php';

/* =========================
   ADD CLASS
========================= */

$message = "";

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
            ");

            $check->execute([$class_name]);

            if ($check->rowCount() > 0) {

                throw new Exception(
                    "Class already exists."
                );
            }

            /* INSERT CLASS */

            $stmt = $pdo->prepare("
                INSERT INTO classes (class_name)
                VALUES (?)
            ");

            $stmt->execute([$class_name]);

            $message = "
            <div class='success'>
                Class added successfully!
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
   FETCH CLASSES
========================= */

$stmt = $pdo->query("
    SELECT *
    FROM classes
    ORDER BY class_name ASC
");

$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Classes Module</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<!-- ADD CLASS -->

<div class="card">

    <h2>Add Class</h2>

    <?php echo $message; ?>

    <form method="POST">

        <div class="form-group">

            <label>Class Name</label>

            <input type="text"
                   name="class_name"
                   placeholder="Example: Form 1 East"
                   required>

        </div>

        <button type="submit">

            Save Class

        </button>

    </form>

</div>

<!-- CLASS LIST -->

<div class="card">

    <h2>All Classes</h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Class Name</th>
            <th>Actions</th>

        </tr>

        <?php if($classes): ?>

            <?php foreach($classes as $class): ?>

            <tr>

                <td>
                    <?php echo $class['class_id']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($class['class_name']); ?>
                </td>

                <td>

                    <a
                        href="edit_class.php?id=<?php echo $class['class_id']; ?>"
                        class="action-btn edit"
                    >
                        Edit
                    </a>

                    <a
                        href="delete_class.php?id=<?php echo $class['class_id']; ?>"
                        class="action-btn delete"
                        onclick="return confirm('Delete this class?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="3">

                No classes found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>