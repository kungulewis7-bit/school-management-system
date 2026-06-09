<?php
session_start();
include_once 'db.php';

// Check if user is logged in and is staff (Admin or Teacher)
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'teacher')) {
    header("Location: login.php");
    exit();
}

// Fetch subjects for the dropdown menu
$subject_query = $pdo->query("SELECT * FROM subjects");
$subjects = $subject_query->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter Student Marks - EduManage</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="form-container">
    <h2>Enter Examination Marks</h2>
    <p class="info-text">Use the full Admission Number to identify the student.</p>
    
    <form action="process_grade.php" method="POST">
        <label for="student_id">Admission Number</label>
        <input type="text" id="student_id" name="student_id" placeholder="e.g. cct/00055/023" required>

        <label for="subject_id">Subject</label>
        <select id="subject_id" name="subject_id" required>
            <option value="">-- Select Subject --</option>
            <?php foreach ($subjects as $subject): ?>
                <option value="<?= $subject['subject_id'] ?>">
                    <?= htmlspecialchars($subject['subject_name']) ?> (<?= $subject['subject_code'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <div style="display: flex; gap: 15px;">
            <div style="flex: 1;">
                <label for="ca_score">C.A. (Max 30)</label>
                <input type="number" id="ca_score" name="ca_score" min="0" max="30" placeholder="0-30" required>
            </div>
            <div style="flex: 1;">
                <label for="exam_score">Exam (Max 70)</label>
                <input type="number" id="exam_score" name="exam_score" min="0" max="70" placeholder="0-70" required>
            </div>
        </div>

        <button type="submit" class="btn-submit">Save Marks & Calculate Grade</button>
    </form>
    
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</div>

</body>
</html>