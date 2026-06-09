<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM teachers WHERE teacher_id = ?");

$stmt->execute([$id]);

header("Location: teachers.php");
exit;