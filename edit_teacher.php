<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM teachers WHERE teacher_id = ?");
$stmt->execute([$id]);

$teacher = $stmt->fetch();

if (!$teacher) {
    die("Teacher not found");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $staff_number = trim($_POST['staff_number']);
    
    $subject_specialization = trim($_POST['subject_specialization']);

    $sql = "UPDATE teachers SET
        first_name = ?,
        last_name = ?,
        staff_number = ?,
        
        subject_specialization= ?
        WHERE teacher_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $first_name,
        $last_name,
        $staff_number,
        
        $subject_specialization,
        $id
    ]);

    $message = "Teacher updated successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Edit Teacher</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <input type="text"
           name="first_name"
           value="<?php echo htmlspecialchars($teacher['first_name']); ?>"
           required>

    <input type="text"
           name="last_name"
           value="<?php echo htmlspecialchars($teacher['last_name']); ?>"
           required>

    <input type="text"
           name="staff_number"
           value="<?php echo htmlspecialchars($teacher['staff_number']); ?>"
           required>

    <input type="text"
           name="subject_specialization"
           value="<?php echo htmlspecialchars($teacher['subject_specialization']); ?>">

    <button type="submit">Update Teacher</button>

</form>

</body>
</html>