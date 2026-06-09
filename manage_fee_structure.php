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

$message = "";

// UPDATE FEES
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $fee_structure_id = $_POST['fee_structure_id'];
    $total_fee = $_POST['total_fee'];
    $academic_year = $_POST['academic_year'];

    try{

        $stmt = $pdo->prepare(
            "UPDATE fee_structure

             SET
                total_fee = :fee,
                academic_year = :year

             WHERE fee_structure_id = :id"
        );

        $stmt->execute([

            'fee' => $total_fee,
            'year' => $academic_year,
            'id' => $fee_structure_id

        ]);

        $message = "Fee structure updated successfully!";

    } catch(PDOException $e){

        $message = "Error: " . $e->getMessage();
    }
}

// FETCH FEE STRUCTURES
try{

    $query = "

    SELECT

        fee_structure.*,
        classes.class_name

    FROM fee_structure

    JOIN classes
    ON fee_structure.class_id = classes.class_id

    ORDER BY classes.class_name ASC

    ";

    $stmt = $pdo->query($query);

    $fees = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

    <title>Manage Fee Structure</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container">

    <h2>Manage School Fee Structure</h2>

    <?php if($message != ""){ ?>

        <div class="message">

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php } ?>

    <table>

        <thead>

            <tr>

                <th>Class</th>

                <th>Total Fee (KES)</th>

                <th>Academic Year</th>

                <th>Action</th>

            </tr>

        </thead>

        <tbody>

        <?php foreach($fees as $fee){ ?>

            <tr>

                <form method="POST">

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $fee['class_name']
                        );
                        ?>

                    </td>

                    <td>

                        <input
                            type="number"
                            step="0.01"
                            name="total_fee"

                            value="<?php
                            echo $fee['total_fee'];
                            ?>"

                            required
                        >

                    </td>

                    <td>

                        <input
                            type="text"
                            name="academic_year"

                            value="<?php
                            echo htmlspecialchars(
                                $fee['academic_year']
                            );
                            ?>"

                            required
                        >

                    </td>

                    <td>

                        <input
                            type="hidden"
                            name="fee_structure_id"

                            value="<?php
                            echo $fee['fee_structure_id'];
                            ?>"
                        >

                        <button type="submit">

                            Update

                        </button>

                    </td>

                </form>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>

</html>