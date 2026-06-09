<?php
include 'auth.php';
include 'db.php';

$payment_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT sf.*, s.first_name, s.last_name, s.admission_no
    FROM student_fees sf
    JOIN students s ON sf.student_id = s.student_id
    WHERE sf.id = :id
");

$stmt->execute([':id' => $payment_id]);
$receipt = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$receipt) {
    die("Receipt not found");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>

  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="receipt">

<h2>School Fee Receipt</h2>

<p><b>Name:</b> <?php echo $receipt['first_name'].' '.$receipt['last_name']; ?></p>
<p><b>Admission No:</b> <?php echo $receipt['admission_no']; ?></p>

<hr>

<p><b>Amount Paid:</b> <?php echo $receipt['amount_paid']; ?></p>
<p><b>Payment Method:</b> <?php echo $receipt['method']; ?></p>
<p><b>Date:</b> <?php echo $receipt['payment_date']; ?></p>

<button onclick="window.print()">Print Receipt</button>

</div>

</body>
</html>