<?php
include 'auth.php';
include 'db.php';

/* ================================
   SAVE ATTENDANCE
================================ */

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $class_id = $_POST['class_id'];
    $date = date('Y-m-d');

    foreach ($_POST['attendance'] as $student_id => $status) {

        /* CHECK DUPLICATE */

        $check = $pdo->prepare("
            SELECT id FROM attendance
            WHERE student_id = ?
            AND date = ?
        ");

        $check->execute([
            $student_id,
            $date
        ]);

        /* SKIP IF ALREADY EXISTS */

        if ($check->rowCount() > 0) {
            continue;
        }

        /* INSERT ATTENDANCE */

        $stmt = $pdo->prepare("
            INSERT INTO attendance
            (student_id, class_id, date, status)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $student_id,
            $class_id,
            $date,
            $status
        ]);
    }

    $message = "Attendance saved successfully!";
}

/* ================================
   LOAD CLASSES
================================ */

$classes = $pdo->query("
    SELECT * FROM classes
    ORDER BY class_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* ================================
   LOAD STUDENTS BY CLASS
================================ */

$class_id = isset($_GET['class_id'])
    ? $_GET['class_id']
    : null;

$students = [];

if ($class_id) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM students
        WHERE class_id = :cid
        ORDER BY first_name ASC
    ");

    $stmt->execute([
        ':cid' => $class_id
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Mark Attendance</title>

<link rel="stylesheet"
      href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Mark Attendance</h2>

<?php if(!empty($message)): ?>
    <div class="success">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- =========================
     CLASS SELECTION
========================= -->

<form method="GET">

    <label>Select Class:</label>

    <select name="class_id"
            onchange="this.form.submit()"
            required>

        <option value="">
            -- Choose Class --
        </option>

        <?php foreach($classes as $c): ?>

            <option value="<?php echo $c['class_id']; ?>"

                <?php
                if($class_id == $c['class_id'])
                    echo "selected";
                ?>>

                <?php echo htmlspecialchars($c['class_name']); ?>

            </option>

        <?php endforeach; ?>

    </select>

</form>

<!-- =========================
     ATTENDANCE FORM
========================= -->

<?php if($students): ?>

<form method="POST">

<input type="hidden"
       name="class_id"
       value="<?php echo $class_id; ?>">

<table>

<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Present</th>
    <th>Absent</th>
    <th>Late</th>
</tr>

<?php foreach($students as $s): ?>

<tr>

    <td>
        <?php echo $s['student_id']; ?>
    </td>

    <td>
        <?php
        echo htmlspecialchars(
            $s['first_name'] . ' ' . $s['last_name']
        );
        ?>
    </td>

    <td>
        <input type="radio"
               name="attendance[<?php echo $s['student_id']; ?>]"
               value="Present"
               required>
    </td>

    <td>
        <input type="radio"
               name="attendance[<?php echo $s['student_id']; ?>]"
               value="Absent">
    </td>

    <td>
        <input type="radio"
               name="attendance[<?php echo $s['student_id']; ?>]"
               value="Late">
    </td>

</tr>

<?php endforeach; ?>

</table>

<button type="submit">
    Save Attendance
</button>

</form>

<?php elseif($class_id): ?>

<p>No students found in this class.</p>

<?php endif; ?>

</div>

</body>
</html>