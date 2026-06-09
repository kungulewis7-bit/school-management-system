<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK ID
========================= */
if (!isset($_GET['id'])) {
    die("Student ID missing.");
}

$id = intval($_GET['id']);

try {

    /* =========================
       START TRANSACTION
    ========================== */
    $pdo->beginTransaction();

    /* =========================
       DELETE FEES RECORDS
    ========================== */
    $deleteFees = $pdo->prepare("
        DELETE FROM fees
        WHERE student_id = ?
    ");

    $deleteFees->execute([$id]);

    /* =========================
       DELETE RESULTS (OPTIONAL)
    ========================== */
    $deleteResults = $pdo->prepare("
        DELETE FROM results
        WHERE student_id = ?
    ");

    $deleteResults->execute([$id]);

    /* =========================
       DELETE ATTENDANCE (OPTIONAL)
    ========================== */
    $deleteAttendance = $pdo->prepare("
        DELETE FROM attendance_records
        WHERE student_id = ?
    ");

    $deleteAttendance->execute([$id]);

    /* =========================
       DELETE STUDENT
    ========================== */
    $deleteStudent = $pdo->prepare("
        DELETE FROM students
        WHERE student_id = ?
    ");

    $deleteStudent->execute([$id]);

    /* =========================
       COMMIT
    ========================== */
    $pdo->commit();

    header("Location: students.php");
    exit;

} catch(PDOException $e) {

    $pdo->rollBack();

    die("Error deleting record: " . $e->getMessage());
}
?>