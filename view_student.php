<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK STUDENT ID
========================= */

if (!isset($_GET['id'])) {
    die("Student ID missing.");
}

$id = $_GET['id'];

/* =========================
   FETCH STUDENT DETAILS
========================= */

$stmt = $pdo->prepare("

SELECT
    students.*,
    classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE students.student_id = ?

");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

/* =========================
   ATTENDANCE SUMMARY
========================= */

$present = 0;
$absent  = 0;
$late    = 0;

$att = $pdo->prepare("
    SELECT status, COUNT(*) as total
    FROM attendance
    WHERE student_id = ?
    GROUP BY status
");

$att->execute([$id]);

$attendanceStats = $att->fetchAll(PDO::FETCH_ASSOC);

foreach ($attendanceStats as $row) {

    if ($row['status'] == 'Present') {
        $present = $row['total'];
    }

    if ($row['status'] == 'Absent') {
        $absent = $row['total'];
    }

    if ($row['status'] == 'Late') {
        $late = $row['total'];
    }
}

/* =========================
   RECENT ATTENDANCE
========================= */

$stmt2 = $pdo->prepare("
    SELECT *
    FROM attendance
    WHERE student_id = ?
    ORDER BY date DESC
    LIMIT 10
");

$stmt2->execute([$id]);

$attendance = $stmt2->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Student Profile</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<a href="students.php" class="back-btn">
    ← Back To Students
</a>

<!-- PROFILE -->

<div class="profile-card">

    <?php if(!empty($student['photo'])): ?>

        <img
            src="uploads/students/<?php echo htmlspecialchars($student['photo']); ?>"
            class="profile-photo"
        >

    <?php else: ?>

        <img
            src="https://via.placeholder.com/140"
            class="profile-photo"
        >

    <?php endif; ?>

    <div class="profile-info">

        <h2>

            <?php
            echo htmlspecialchars(
                $student['first_name'] . ' ' . $student['last_name']
            );
            ?>

        </h2>

        <p>
            <strong>Admission No:</strong>
            <?php echo htmlspecialchars($student['admission_no']); ?>
        </p>

        <p>
            <strong>Gender:</strong>
            <?php echo htmlspecialchars($student['gender']); ?>
        </p>

        <p>
            <strong>Class:</strong>
            <?php echo htmlspecialchars($student['class_name']); ?>
        </p>

        <p>
            <strong>Date of Birth:</strong>
            <?php echo htmlspecialchars($student['date_of_birth']); ?>
        </p>

    </div>

</div>

<!-- ATTENDANCE STATS -->

<div class="stats">

    <div class="card green">

        <h3>Present</h3>

        <p><?php echo $present; ?></p>

    </div>

    <div class="card red">

        <h3>Absent</h3>

        <p><?php echo $absent; ?></p>

    </div>

    <div class="card orange">

        <h3>Late</h3>

        <p><?php echo $late; ?></p>

    </div>

</div>

<!-- ATTENDANCE TABLE -->

<div class="table-container">

<h2>Recent Attendance</h2>

<table>

<tr>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php if($attendance): ?>

    <?php foreach($attendance as $row): ?>

    <tr>

        <td>
            <?php echo $row['date']; ?>
        </td>

        <td class="<?php echo strtolower($row['status']); ?>">

            <?php echo $row['status']; ?>

        </td>

    </tr>

    <?php endforeach; ?>

<?php else: ?>

<tr>

    <td colspan="2">

        No attendance records found.

    </td>

</tr>

<?php endif; ?>

</table>

</div>

</div>

</body>
</html>