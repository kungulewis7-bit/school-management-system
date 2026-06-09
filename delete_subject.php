<?php

include 'auth.php';
include 'db.php';

/* =========================
   CHECK SUBJECT ID
========================= */

if (!isset($_GET['id'])) {
    die("Subject ID missing.");
}

$id = $_GET['id'];

try {

    /* =========================
       CHECK IF SUBJECT USED
    ========================= */

    $check = $pdo->prepare("
        SELECT COUNT(*)
        FROM teacher_subjects
        WHERE subject_id = ?
    ");

    $check->execute([$id]);

    $used = $check->fetchColumn();

    if ($used > 0) {

        die("
            Cannot delete subject.<br><br>
            This subject is already assigned to teachers.
        ");
    }

    /* =========================
       DELETE SUBJECT
    ========================= */

    $stmt = $pdo->prepare("
        DELETE FROM subjects
        WHERE subject_id = ?
    ");

    $stmt->execute([$id]);

    header("Location: subjects.php");
    exit();

} catch (PDOException $e) {

    die("Error: " . $e->getMessage());
}

?>