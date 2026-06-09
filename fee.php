<?php  
  
session_start();  
include_once 'db.php';  
include_once 'sms.php';  
  
/* =========================  
   ADMIN ONLY  
========================= */  
  
if(  
    !isset($_SESSION['user_id']) ||  
    $_SESSION['role'] !== 'admin'  
){  
  
    header("Location: index.php");  
    exit();  
}  
  
/* =========================  
   FETCH STUDENTS  
========================= */  
  
$studentsQuery = $pdo->query("  
  
SELECT *  
FROM students  
ORDER BY first_name ASC  
  
");  
  
$students =  
$studentsQuery->fetchAll(PDO::FETCH_ASSOC);  
  
/* =========================  
   SAVE PAYMENT  
========================= */  
  
$message = "";  
  
if($_SERVER['REQUEST_METHOD'] === 'POST'){  
  
    $student_id =  
        $_POST['student_id'];  
  
    $amount_paid =  
        $_POST['amount_paid'];  
  
    $payment_method =  
        $_POST['payment_method'];  
  
    $total_fee =  
        $_POST['total_fee'];  
  
    $admin_id =  
        $_SESSION['user_id'];  
  
    /* =========================  
       CALCULATE BALANCE  
    ========================= */  
  
    $balance =  
        $total_fee - $amount_paid;  
  
    try{  
  
        $stmt = $pdo->prepare("  
  
        INSERT INTO fees  
        (  
            student_id,  
            amount_paid,  
            payment_method,  
            recorded_by,  
            total_fee,  
            balance  
        )  
  
        VALUES  
        (  
            :student,  
            :amount,  
            :method,  
            :admin,  
            :total_fee,  
            :balance  
        )  
  
        ");  
  
        $stmt->execute([  
  
            'student' =>  
                $student_id,  
  
            'amount' =>  
                $amount_paid,  
  
            'method' =>  
                $payment_method,  
  
            'admin' =>  
                $admin_id,  
  
            'total_fee' =>  
                $total_fee,  
  
            'balance' =>  
                $balance  
  
        ]);  
  
        /* =========================  
           SMS NOTIFICATION  
        ========================= */  
  
        sendSMS(  
  
            "2547XXXXXXXX",  
  
            "Your school fees payment of KES "  
  
            . number_format($amount_paid)  
  
            . " has been received successfully."  
  
        );  
  
        $message =  
            "Fee payment recorded successfully!";  
  
    } catch(PDOException $e){  
  
        $message =  
            "Error: " .  
            $e->getMessage();  
    }  
}  
  
/* =========================  
   FETCH PAYMENT RECORDS  
========================= */  
  
$feesQuery = $pdo->query("  
  
SELECT  
  
    fees.*,  
    students.first_name,  
    students.last_name,  
    students.admission_no  
  
FROM fees  
  
LEFT JOIN students  
ON fees.student_id = students.student_id  
  
ORDER BY fees.payment_date DESC  
  
");  
  
$payments =  
$feesQuery->fetchAll(PDO::FETCH_ASSOC);  
  
?>  <!DOCTYPE html>  <html lang="en">  <head>  <meta charset="UTF-8">  <meta
name="viewport"
content="width=device-width, initial-scale=1.0"

> 

<title>Fees Management</title>  
<link rel="stylesheet" href="assets/css/style.css">  </head>  <body>  <div class="container">  <h2>Fees Management</h2>  

<!-- SUCCESS MESSAGE -->  

<?php if($message != ""){ ?>  

    <div class="message">  

        <?php echo htmlspecialchars($message); ?>  

    </div>  

<?php } ?>  

<!-- PAYMENT FORM -->  

<form method="POST">  

    <div class="form-grid">  

        <!-- STUDENT -->  

        <div class="form-group">  

            <label>Select Student</label>  

            <select  
                name="student_id"  
                required  
            >  

                <option value="">  
                    Choose Student  
                </option>  

                <?php  
                foreach($students as $student){  
                ?>  

                <option  
                    value="<?php  
                    echo $student['student_id'];  
                    ?>"  
                >  

                    <?php  

                    echo htmlspecialchars(  

                        $student['first_name']  
                        . " " .  

                        $student['last_name']  
                        . " (" .  

                        $student['admission_no']  
                        . ")"  

                    );  

                    ?>  

                </option>  

                <?php } ?>  

            </select>  

        </div>  

        <!-- TOTAL FEE -->  

        <div class="form-group">  

            <label>Total School Fees</label>  

            <input  
                type="number"  
                step="0.01"  
                name="total_fee"  
                required  
            >  

        </div>  

        <!-- AMOUNT PAID -->  

        <div class="form-group">  

            <label>Amount Paid</label>  

            <input  
                type="number"  
                step="0.01"  
                name="amount_paid"  
                required  
            >  

        </div>  

        <!-- PAYMENT METHOD -->  

        <div class="form-group">  

            <label>Payment Method</label>  

            <select  
                name="payment_method"  
                required  
            >  

                <option value="">  
                    Select Method  
                </option>  

                <option value="Cash">  
                    Cash  
                </option>  

                <option value="M-Pesa">  
                    M-Pesa  
                </option>  

                <option value="Bank">  
                    Bank  
                </option>  

            </select>  

        </div>  

    </div>  

    <button type="submit">  

        Save Payment  

    </button>  

</form>  

<!-- PAYMENT RECORDS -->  

<h2 style="margin-top:40px;">  

    Payment Records  

</h2>  

<table>  

    <tr>  

        <th>Student</th>  
        <th>Admission No</th>  
        <th>Total Fees</th>  
        <th>Amount Paid</th>  
        <th>Balance</th>  
        <th>Method</th>  
        <th>Date</th>  

    </tr>  

    <?php foreach($payments as $p){ ?>  

    <tr>  

        <td>  

            <?php  

            echo htmlspecialchars(  

                $p['first_name']  
                . " " .  
                $p['last_name']  

            );  

            ?>  

        </td>  

        <td>  

            <?php  
            echo htmlspecialchars(  
                $p['admission_no']  
            );  
            ?>  

        </td>  

        <td>  

            KES  
            <?php  
            echo number_format(  
                $p['total_fee']  
            );  
            ?>  

        </td>  

        <td class="paid">  

            KES  
            <?php  
            echo number_format(  
                $p['amount_paid']  
            );  
            ?>  

        </td>  

        <td class="balance">  

            KES  
            <?php  
            echo number_format(  
                $p['balance']  
            );  
            ?>  

        </td>  

        <td>  

            <?php  
            echo htmlspecialchars(  
                $p['payment_method']  
            );  
            ?>  

        </td>  

        <td>  

            <?php  
            echo $p['payment_date'];  
            ?>  

        </td>  

    </tr>  

    <?php } ?>  

</table>

</div>  </body>  
</html>