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

// SEARCH
$search = $_GET['search'] ?? "";

// FETCH FEES RECORDS
try {

    $query = "

    SELECT

        fees.*,
        students.first_name,
        students.last_name,
        students.admission_no

    FROM fees

    JOIN students
    ON fees.student_id = students.student_id

    WHERE

        students.first_name LIKE :search
        OR students.last_name LIKE :search
        OR students.admission_no LIKE :search

    ORDER BY fees.payment_date DESC

    ";

    $stmt = $pdo->prepare($query);

    $searchTerm = "%$search%";

    $stmt->execute([
        'search' => $searchTerm
    ]);

    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // TOTAL COLLECTIONS
    $totalQuery = $pdo->query(
        "SELECT SUM(amount_paid) AS total FROM fees"
    );

    $total = $totalQuery->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Fee Payment Records</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

    <div class="top-bar">

        <h2>Fee Payment Records</h2>

        <!-- SEARCH -->

        <form method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Search student..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <button
                type="submit"
                class="btn search-btn"
            >
                Search
            </button>

        </form>

        <!-- RECORD PAYMENT -->

        <a
            href="fees.php"
            class="btn add-btn"
        >
            + Record Payment
        </a>

    </div>

    <!-- TOTAL COLLECTION -->

    <div class="summary">

        <strong>Total Fees Collected:</strong>

        KES
        <?php
        echo number_format(
            $total['total'] ?? 0,
            2
        );
        ?>

    </div>

    <!-- TABLE -->

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>#</th>

                    <th>Student</th>

                    <th>Admission No</th>

                    <th>Amount</th>

                    <th>Payment Method</th>

                    <th>Date</th>

                    <th>Receipt</th>

                </tr>

            </thead>

            <tbody>

            <?php if(count($payments) > 0){ ?>

                <?php foreach($payments as $payment){ ?>

                    <tr>

                        <td>

                            <?php
                            echo $payment['fee_id'];
                            ?>

                        </td>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $payment['first_name']
                                . " "
                                . $payment['last_name']
                            );

                            ?>

                        </td>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $payment['admission_no']
                            );

                            ?>

                        </td>

                        <td class="amount">

                            KES
                            <?php

                            echo number_format(
                                $payment['amount_paid'],
                                2
                            );

                            ?>

                        </td>

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $payment['payment_method']
                            );

                            ?>

                        </td>

                        <td>

                            <?php

                            echo date(
                                "d M Y H:i",
                                strtotime(
                                    $payment['payment_date']
                                )
                            );

                            ?>

                        </td>

                        <td>

                            <a
                                href="receipt.php?id=<?php echo $payment['fee_id']; ?>"
                                target="_blank"
                                class="btn receipt-btn"
                            >
                                Print Receipt
                            </a>
                            
                                 <a href="receipt_pdf.php?payment_id=<?php echo $row['payment_id']; ?>"
                                class="receipt-btn">

                                Download Receipt

                            </a>

                             <a href="export_fees_excel.php" class="btn btn-success">

                                Export To Excel

                            </a>




                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="7" class="empty">

                        No payment records found.

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>