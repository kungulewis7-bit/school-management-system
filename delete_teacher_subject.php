<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK ASSIGNMENT ID
========================= */

if (!isset($_GET['id'])) {
    die("Assignment ID missing.");
}

$id = $_GET['id'];

try {

    /* =========================
       DELETE ASSIGNMENT
    ========================= */

    $stmt = $pdo->prepare("
        DELETE FROM teacher_subjects
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: assign_teacher_subjects.php");
    exit();

} catch (PDOException $e) {

    die("Error: " . $e->getMessage());
}

?>