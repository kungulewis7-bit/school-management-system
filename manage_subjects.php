<?php

session_start();
include_once 'db.php';

// 🔐 ADMIN ONLY
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

$message = "";

/* =========================
   ADD SUBJECT
========================= */
if (isset($_POST['add_subject'])) {

    $subject_name = trim($_POST['subject_name']);

    try {

        $stmt = $pdo->prepare("
            INSERT INTO subjects (subject_name)
            VALUES (:name)
        ");

        $stmt->execute([
            'name' => $subject_name
        ]);

        $message = "Subject added successfully!";

    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

/* =========================
   DELETE SUBJECT
========================= */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    try {

        $stmt = $pdo->prepare("
            DELETE FROM subjects
            WHERE subject_id = :id
        ");

        $stmt->execute(['id' => $id]);

        header("Location: manage_subjects.php?msg=deleted");
        exit();

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

/* =========================
   FETCH SUBJECTS
========================= */
$subjects = $pdo->query("
    SELECT * FROM subjects
    ORDER BY subject_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Subjects</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>Manage Subjects</h2>

    <?php if($message) echo "<p class='msg'>$message</p>"; ?>

    <!-- ADD SUBJECT -->
    <form method="POST">

        <input
            type="text"
            name="subject_name"
            placeholder="Enter subject name"
            required
        >

        <button type="submit" name="add_subject">
            Add Subject
        </button>

    </form>

    <!-- SUBJECT LIST -->
    <table>

        <tr>
            <th>ID</th>
            <th>Subject</th>
            <th>Action</th>
        </tr>

        <?php foreach ($subjects as $s) { ?>

            <tr>

                <td>
                    <?php echo $s['subject_id']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($s['subject_name']); ?>
                </td>

                <td>

                    <a
                        class="delete"
                        href="?delete=<?php echo $s['subject_id']; ?>"
                        onclick="return confirm('Delete this subject?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

</div>

</body>

</html>