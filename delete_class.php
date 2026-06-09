<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK CLASS ID
========================= */

if (!isset($_GET['id'])) {
    die("Class ID missing.");
}

$id = $_GET['id'];

try {

    /* =========================
       CHECK IF CLASS HAS STUDENTS
    ========================= */

    $checkStudents = $pdo->prepare("
        SELECT COUNT(*) 
        FROM students
        WHERE class_id = ?
    ");

    $checkStudents->execute([$id]);

    $totalStudents = $checkStudents->fetchColumn();

    if ($totalStudents > 0) {

        die("
            Cannot delete class.<br><br>
            This class still has students assigned to it.
        ");
    }

    /* =========================
       DELETE CLASS
    ========================= */

    $stmt = $pdo->prepare("
        DELETE FROM classes
        WHERE class_id = ?
    ");

    $stmt->execute([$id]);

    header("Location: classes.php");
    exit();

} catch (PDOException $e) {

    die("Error: " . $e->getMessage());
}
?>