<?php
// Start the session to track who is performing the action
session_start();
include_once 'db.php';

// Security check: Only Admins or Teachers should be able to process grades
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'teacher')) {
    die("Unauthorized access. Please log in as a staff member.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from the form
    $adm_no = trim($_POST['student_id']); // This is the alphanumeric Admission No
    $subject_id = $_POST['subject_id'];
    $ca_score = (int)$_POST['ca_score'];
    $exam_score = (int)$_POST['exam_score'];

    // 1. Calculate Total and Determine Grade Letter
    $total_score = $ca_score + $exam_score;

    if ($total_score >= 70) { $grade_letter = 'A'; }
    elseif ($total_score >= 60) { $grade_letter = 'B'; }
    elseif ($total_score >= 50) { $grade_letter = 'C'; }
    elseif ($total_score >= 40) { $grade_letter = 'D'; }
    else { $grade_letter = 'F'; }

    try {
        // 2. Lookup the student_id based on the Admission Number provided
        $stmt_find = $pdo->prepare("SELECT student_id FROM students WHERE admission_no = ?");
        $stmt_find->execute([$adm_no]);
        $student = $stmt_find->fetch();

        if (!$student) {
            die("<div style='color:red;'>Error: No student found with Admission Number: <b>" . htmlspecialchars($adm_no) . "</b>. Please verify the number in the Student List.</div><br><a href='add_grade.php'>Try Again</a>");
        }

        $internal_student_id = $student['student_id'];

        // 3. Insert the grade into the 'grades' table
        $sql = "INSERT INTO grades (student_id, subject_id, ca_score, exam_score, total_score, grade_letter) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt_insert = $pdo->prepare($sql);
        $stmt_insert->execute([
            $internal_student_id, 
            $subject_id, 
            $ca_score, 
            $exam_score, 
            $total_score, 
            $grade_letter
        ]);

        echo "<h2>Success!</h2>";
        echo "Marks for Student <b>$adm_no</b> have been saved.<br>";
        echo "Total: $total_score | Grade: <b>$grade_letter</b><br><br>";
        echo "<a href='add_grade.php'>Enter Another Grade</a> | <a href='dashboard.php'>Return to Dashboard</a>";

    } catch (PDOException $e) {
        // Catch errors, such as the table not existing or database connection issues
        die("Critical Error: " . $e->getMessage());
    }
} else {
    // Redirect if someone tries to access this file directly without submitting the form
    header("Location: add_grade.php");
    exit();
}
?>