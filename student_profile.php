<?php
include 'auth.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT
    students.*,
    classes.class_name,
    classes.room_number

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE students.user_id = :user_id

LIMIT 1
";

$stmt = $pdo->prepare($query);
$stmt->execute([
    ':user_id' => $user_id
]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Profile</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.container{
    max-width:1000px;
    margin:30px auto;
    padding:20px;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.profile-header{
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);

    display:flex;
    align-items:center;
    gap:20px;

    margin-bottom:25px;
}

.avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:#3498db;
    color:white;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:40px;
    font-weight:bold;
}

.student-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #ddd;
}

.section{
    background:#fff;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.section h3{
    margin-bottom:20px;
}

.info{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.card{
    background:#f8f9fa;
    padding:15px;
    border-radius:8px;
}

.label{
    color:#777;
    font-size:13px;
    margin-bottom:5px;
}

.btn{
    text-decoration:none;
    padding:10px 15px;
    border-radius:5px;
    color:white;
}

.back-btn{
    background:#6c757d;
}

.edit-btn{
    background:#007bff;
}

</style>

</head>
<body>

<div class="container">

    <div class="top">

        <h2>Student Profile</h2>

       

    </div>

    <div class="profile-header">

        <?php if(!empty($student['photo'])): ?>

            <img
                src="uploads/students/<?php echo htmlspecialchars($student['photo']); ?>"
                class="student-photo"
                alt="Student Photo"
            >

        <?php else: ?>

            <div class="avatar">

                <?php
                echo strtoupper(
                    substr($student['first_name'],0,1) .
                    substr($student['last_name'],0,1)
                );
                ?>

            </div>

        <?php endif; ?>

        <div>

            <h2>

                <?php
                echo htmlspecialchars(
                    $student['first_name'] . ' ' . $student['last_name']
                );
                ?>

            </h2>

            <p>

                Admission No:
                <strong>
                    <?php echo htmlspecialchars($student['admission_no']); ?>
                </strong>

            </p>

            <p>

                Class:
                <strong>
                    <?php echo htmlspecialchars($student['class_name'] ?? 'Not Assigned'); ?>
                </strong>

            </p>

        </div>

    </div>

    <div class="section">

        <h3>Student Information</h3>

        <div class="info">

            <div class="card">
                <div class="label">Student ID</div>
                <?php echo $student['student_id']; ?>
            </div>

            <div class="card">
                <div class="label">First Name</div>
                <?php echo htmlspecialchars($student['first_name']); ?>
            </div>

            <div class="card">
                <div class="label">Last Name</div>
                <?php echo htmlspecialchars($student['last_name']); ?>
            </div>

            <div class="card">
                <div class="label">Gender</div>
                <?php echo htmlspecialchars($student['gender'] ?? 'N/A'); ?>
            </div>

            <div class="card">
                <div class="label">Admission Number</div>
                <?php echo htmlspecialchars($student['admission_no']); ?>
            </div>

            <div class="card">
                <div class="label">Date of Birth</div>

                <?php
                echo date(
                    'd M Y',
                    strtotime($student['date_of_birth'])
                );
                ?>

            </div>

        </div>

    </div>

    <div class="section">

        <h3>Class Information</h3>

        <div class="info">

            <div class="card">
                <div class="label">Class Name</div>
                <?php echo htmlspecialchars($student['class_name'] ?? 'Not Assigned'); ?>
            </div>

            <div class="card">
                <div class="label">Room Number</div>
                <?php echo htmlspecialchars($student['room_number'] ?? 'N/A'); ?>
            </div>

            <div class="card">
                <div class="label">Class ID</div>
                <?php echo htmlspecialchars($student['class_id'] ?? 'N/A'); ?>
            </div>

        </div>

    </div>

</div>

</body>
</html>