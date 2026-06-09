<?php
include 'auth.php';
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // GET FORM DATA
    $first_name    = trim($_POST['first_name']);
    $last_name     = trim($_POST['last_name']);
    $admission_no  = trim($_POST['admission_no']);
    $dob           = $_POST['date_of_birth'];
    $class_id      = $_POST['class_id'];

    try {

        // INSERT STUDENT
        $stmt = $pdo->prepare("
            INSERT INTO students 
            (first_name, last_name, admission_no, date_of_birth, class_id)
            VALUES 
            (:first_name, :last_name, :admission_no, :dob, :class_id)
        ");

        $stmt->execute([
            'first_name'   => $first_name,
            'last_name'    => $last_name,
            'admission_no' => $admission_no,
            'dob'          => $dob,
            'class_id'     => $class_id
        ]);

        // REDIRECT BACK TO STUDENTS PAGE
        header("Location: student.php");
        exit();

    } catch(PDOException $e) {
        die("Error saving student: " . $e->getMessage());
    }
}
?>