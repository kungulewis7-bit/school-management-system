<?php

session_start();
include_once 'db.php';

// 🔐 ADMIN ONLY
if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin'
){
    header("Location: login.php");
    exit();
}

try{

    $query = "

    SELECT

        students.student_id,
        students.first_name,
        students.last_name,
        students.admission_no,

        classes.class_name,

        fee_structure.total_fee,

        IFNULL(SUM(fees.amount_paid), 0)
        AS total_paid,

        (
            fee_structure.total_fee
            -
            IFNULL(SUM(fees.amount_paid), 0)
        ) AS balance

    FROM students

    JOIN classes
    ON students.class_id = classes.class_id

    JOIN fee_structure
    ON students.class_id = fee_structure.class_id

    LEFT JOIN fees
    ON students.student_id = fees.student_id

    GROUP BY students.student_id

    ORDER BY students.first_name ASC

    ";

    $stmt = $pdo->query($query);

    $balances = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e){

    die("Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Balances</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <h2>Student Fee Balances</h2>

    <table>

        <thead>

            <tr>

                <th>Student</th>

                <th>Admission No</th>

                <th>Class</th>

                <th>Total Fee</th>

                <th>Total Paid</th>

                <th>Balance</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($balances as $row){ ?>

            <tr>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $row['first_name']
                        . " "
                        . $row['last_name']
                    );
                    ?>

                </td>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $row['admission_no']
                    );
                    ?>

                </td>

                <td>

                    <?php
                    echo htmlspecialchars(
                        $row['class_name']
                    );
                    ?>

                </td>

                <td>

                    KES
                    <?php
                    echo number_format(
                        $row['total_fee'],
                        2
                    );
                    ?>

                </td>

                <td class="paid">

                    KES
                    <?php
                    echo number_format(
                        $row['total_paid'],
                        2
                    );
                    ?>

                </td>

                <td class="balance">

                    KES
                    <?php
                    echo number_format(
                        $row['balance'],
                        2
                    );
                    ?>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>

</html>