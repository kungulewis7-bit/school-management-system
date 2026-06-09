<?php

session_start();
include_once 'db.php';

/* =========================
   LOGIN CHECK
========================= */

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'student'
) {

    header("Location: index.php");
    exit();
}

/* =========================
   GET USER
========================= */

$user_id = $_SESSION['user_id'];

/* =========================
   FETCH STUDENT
========================= */

$stmt = $pdo->prepare("

SELECT
    students.*,
    classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE students.user_id = :uid

LIMIT 1

");

$stmt->execute([
    ':uid' => $user_id
]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {

    die("Student not found.");
}

$student_id = $student['student_id'];

/* =========================
   FETCH FEES SUMMARY
========================= */

$stmt = $pdo->prepare("

SELECT
    SUM(amount_paid) AS total_paid,
    MAX(total_fee) AS total_fee,
    MAX(balance) AS balance

FROM fees

WHERE student_id = :sid

");

$stmt->execute([
    ':sid' => $student_id
]);

$fees = $stmt->fetch(PDO::FETCH_ASSOC);

/* =========================
   SET VALUES
========================= */

$totalRequired = $fees['total_fee'] ?? 0;

$totalPaid = $fees['total_paid'] ?? 0;

$balance = $fees['balance'] ?? 0;

/* =========================
   PAYMENT HISTORY
========================= */

$stmt = $pdo->prepare("

SELECT *

FROM fees

WHERE student_id = :sid

ORDER BY payment_date DESC

");

$stmt->execute([
    ':sid' => $student_id
]);

$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Student Fees</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>My Fees Statement</h2>

    <!-- STUDENT INFO -->

    <div class="info">

        <p>

            <strong>Name:</strong>

            <?php
            echo htmlspecialchars(
                $student['first_name']
                . ' ' .
                $student['last_name']
            );
            ?>

        </p>

        <p>

            <strong>Admission No:</strong>

            <?php
            echo htmlspecialchars(
                $student['admission_no']
            );
            ?>

        </p>

        <p>

            <strong>Class:</strong>

            <?php
            echo htmlspecialchars(
                $student['class_name']
            );
            ?>

        </p>

    </div>

    <!-- SUMMARY -->

    <div class="summary">

        <div class="card">

            <h3>Total Fees</h3>

            <p>

                KES
                <?php echo number_format($totalRequired); ?>

            </p>

        </div>

        <div class="card">

            <h3>Total Paid</h3>

            <p class="paid">

                KES
                <?php echo number_format($totalPaid); ?>

            </p>

        </div>

        <div class="card">

            <h3>Balance</h3>

            <p class="balance">

                KES
                <?php echo number_format($balance); ?>

            </p>

        </div>

    </div>

    <!-- PAYMENT HISTORY -->

    <h3>Payment History</h3>

    <table>

        <tr>

            <th>Date</th>
            <th>Amount Paid</th>
            <th>Method</th>

        </tr>

        <?php if($payments): ?>

            <?php foreach($payments as $p): ?>

            <tr>

                <td>

                    <?php echo $p['payment_date']; ?>

                </td>

                <td>

                    KES
                    <?php echo number_format($p['amount_paid']); ?>

                </td>

                <td>

                    <?php echo htmlspecialchars($p['payment_method']); ?>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

        <tr>

            <td colspan="3">

                No payments found.

            </td>

        </tr>

        <?php endif; ?>

    </table>

    <!-- BACK BUTTON -->

    <a
        href="student_dashboard.php"
        class="btn"
    >

        Back To Dashboard

    </a>

</div>

</body>
</html>