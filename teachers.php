<?php
include 'auth.php';
include 'db.php';

$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM teachers
WHERE first_name LIKE ?
OR last_name LIKE ?
OR staff_number LIKE ?
ORDER BY teacher_id DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    "%$search%",
    "%$search%",
    "%$search%"
]);

$teachers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teachers</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Teachers List</h2>
    
<form method="GET">
    <input type="text" name="search" placeholder="Search teacher..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<br>

<a href="add_teacher.php">+ Add Teacher</a>

<br><br>

<table>

<tr>
    <th>ID</th>
    <th>Staff Number</th>
<th>Name</th>
<th>Subject Specialization</th>
    <th>Actions</th>
</tr>

<?php foreach ($teachers as $teacher): ?>
<tr>
    <td><?php echo $teacher['teacher_id']; ?></td>

    <td><?php echo htmlspecialchars($teacher['staff_number']); ?></td>

<td>
    <?php
    echo htmlspecialchars(
        $teacher['first_name'] . ' ' . $teacher['last_name']
    );
    ?>
</td>

<td>
    <?php echo htmlspecialchars($teacher['subject_specialization']); ?>
</td>
    <td>
        <a class="btn edit" href="edit_teacher.php?id=<?php echo $teacher['teacher_id']; ?>">
            Edit
        </a>

        <a class="btn delete"
           href="delete_teacher.php?id=<?php echo $teacher['teacher_id']; ?>"
           onclick="return confirm('Delete this teacher?')">
            Delete
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>