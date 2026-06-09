<?php
include 'auth.php';
include 'db.php';


/* FETCH ATTENDANCE RECORDS */

$stmt = $pdo->query("

SELECT
    attendance.*,
    students.first_name,
    students.last_name,
    classes.class_name

FROM attendance

LEFT JOIN students
ON attendance.student_id = students.student_id

LEFT JOIN classes
ON attendance.class_id = classes.class_id

ORDER BY attendance.date DESC

");

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance Report</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Attendance Report</h2>

<table>

<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Class</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php foreach($records as $row): ?>

<tr>

    <td>
        <?php echo $row['id']; ?>
    </td>

    <td>
        <?php
        echo htmlspecialchars(
            $row['first_name'].' '.$row['last_name']
        );
        ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['class_name']); ?>
    </td>

    <td>
        <?php echo $row['date']; ?>
    </td>

    <td class="<?php echo strtolower($row['status']); ?>">
        <?php echo $row['status']; ?>
    </td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>