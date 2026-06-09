<?php

session_start();
include_once 'db.php';
include 'student_auth.php';

// 🔐 CHECK LOGIN
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student'){
    header("Location: index.php");
    exit();
}

// GET LOGGED IN USER ID
$user_id = $_SESSION['user_id'];

try {

    // GET STUDENT INFO
    $stmt = $pdo->prepare("
        SELECT students.*, users.username, users.email
        FROM students
        JOIN users ON students.user_id = users.user_id
        WHERE users.user_id = :id
        LIMIT 1
    ");

    $stmt->execute(['id' => $user_id]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$student){
        die("Student profile not found.");
    }

} catch(PDOException $e){
    die("Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="header">

    <h1>Student Portal</h1>

</div>

<div class="container">

    <div class="card">

        <h2>Welcome, <?php echo htmlspecialchars($student['first_name']); ?></h2>

        <p class="info">
            <span class="label">Username:</span>
            <?php echo htmlspecialchars($student['username']); ?>
        </p>

        <p class="info">
            <span class="label">Email:</span>
            <?php echo htmlspecialchars($student['email']); ?>
        </p>

        <p class="info">
            <span class="label">Full Name:</span>
            <?php echo htmlspecialchars($student['first_name'] . " " . $student['last_name']); ?>
        </p>

        <p class="info">
            <span class="label">Admission No:</span>
            <?php echo htmlspecialchars($student['admission_no']); ?>
        </p>

        <p class="info">
            <span class="label">Date of Birth:</span>
            <?php echo $student['date_of_birth']; ?>
        </p>

    </div>

    <div class="card">

        <h2>Quick Actions</h2>

        <p>More features will be added here:</p>

        <div class="actions">

    <a href="student_results.php" class="action-btn">
        📊 My Results
    </a>

    <a href="student_fees.php" class="action-btn">
        💰 Fees Balance
    </a>

    <a href="report_card.php?id=<?php echo $student['student_id']; ?>" class="action-btn">
        🖨 Download Report Card
    </a>
    <a href="student_attendance.php" class="action-btn">
        📅 Attendance
    </a>
    <a href="student_profile.php" class="action-btn">
    👤 My Profile
    </a>
    <a href="student_results.php">
    My Results
    </a><br>
    <a href="logout.php" class="logout">Logout</a>

</div>

<button class="theme-toggle" onclick="toggleTheme()">
    🌙 Dark Mode
</button>

<script>

function toggleTheme(){

    document.body.classList.toggle("dark-mode");

    const button =
    document.querySelector(".theme-toggle");

    if(
        document.body.classList.contains("dark-mode")
    ){

        button.innerHTML = "☀️ Light Mode";

    }else{

        button.innerHTML = "🌙 Dark Mode";
    }
}

</script>
</body>

</html>