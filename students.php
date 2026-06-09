<?php

include 'auth.php';
include 'db.php';

/* =========================
   SEARCH STUDENTS
========================= */

$search = '';

$query = "
SELECT
    students.*,
    classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id
";

$params = [];

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {

    $search = trim($_GET['search']);

    $query .= "
    WHERE
        students.first_name LIKE ?
        OR students.last_name LIKE ?
        OR students.admission_no LIKE ?
    ";

    $keyword = "%" . $search . "%";

    $params = [
        $keyword,
        $keyword,
        $keyword
    ];
}

$query .= "
ORDER BY students.student_id DESC
";

$stmt = $pdo->prepare($query);

$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Students List</title>
    <link rel="stylesheet" href="assets/css/style.css">
<meta charset="UTF-8">

</head>

<body>

<div class="container">

    <div class="top-bar">

        <h2>Students List</h2>

        <!-- SEARCH -->
        <form method="GET" class="search-form">

            <input type="text"
                   name="search"
                   placeholder="Search student..."
                   value="<?php echo htmlspecialchars($search); ?>">

            <button type="submit">
                Search
            </button>

        </form>

        <!-- ADD BUTTON -->
        <a href="add_student.php" class="add-btn">
            + Add Student
        </a>

    </div>

    <!-- STUDENTS TABLE -->

    <table>

        <tr>

            <th>ID</th>
            <th>Photo</th>
            <th>Admission No</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Class</th>
            <th>Date of Birth</th>
            <th>Actions</th>

        </tr>

        <?php if($students): ?>

            <?php foreach($students as $student): ?>

            <tr>

                <!-- ID -->
                <td>
                    <?php echo $student['student_id']; ?>
                </td>

                <!-- PHOTO -->
                <td>

                    <?php if(!empty($student['photo'])): ?>

                        <img
                            src="uploads/students/<?php echo htmlspecialchars($student['photo']); ?>"
                            class="student-photo"
                        >

                    <?php else: ?>

                        No Photo

                    <?php endif; ?>

                </td>

                <!-- ADMISSION NUMBER -->
                <td>
                    <?php echo htmlspecialchars($student['admission_no']); ?>
                </td>

                <!-- NAME -->
                <td>

                    <?php
                    echo htmlspecialchars(
                        $student['first_name'] . ' ' . $student['last_name']
                    );
                    ?>

                </td>

                <!-- GENDER -->
                <td>
                    <?php echo htmlspecialchars($student['gender']); ?>
                </td>

                <!-- CLASS -->
                <td>

                    <?php
                    echo htmlspecialchars(
                        $student['class_name'] ?? 'No Class'
                    );
                    ?>

                </td>

                <!-- DOB -->
                <td>
                    <?php echo htmlspecialchars($student['date_of_birth']); ?>
                </td>

                <!-- ACTIONS -->
                <td>

                    <a
                        href="edit_student.php?id=<?php echo $student['student_id']; ?>"
                        class="action-btn edit"
                    >
                        Edit
                    </a>

                    <a
                        href="delete_student.php?id=<?php echo $student['student_id']; ?>"
                        class="action-btn delete"
                        onclick="return confirm('Delete this student?')"
                    >
                        Delete
                    </a>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="8" class="empty">

                No students found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>