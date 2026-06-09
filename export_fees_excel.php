<?php

include 'config.php';

/* =========================
   FILE NAME
========================= */

$file_name = "fees_report_" . date("Y-m-d") . ".xls";

/* =========================
   HEADERS
========================= */

header("Content-Type: application/vnd.ms-excel");

header("Content-Disposition: attachment; filename=$file_name");

/* =========================
   GET FEES DATA
========================= */

$query = $pdo->query("
SELECT
fee_payments.payment_id,
students.admission_no,
students.first_name,
students.last_name,
classes.class_name,
fee_payments.amount_paid,
fee_payments.payment_method,
fee_payments.payment_date

FROM fee_payments

LEFT JOIN students
ON fee_payments.student_id = students.student_id

LEFT JOIN classes
ON students.class_id = classes.class_id

ORDER BY fee_payments.payment_date DESC
");

/* =========================
   TABLE
========================= */

echo "

<table border='1'>

<tr>

<th>Receipt No</th>

<th>Admission No</th>

<th>Student Name</th>

<th>Class</th>

<th>Amount Paid</th>

<th>Payment Method</th>

<th>Payment Date</th>

</tr>

";

while($row = $query->fetch()){

echo "

<tr>

<td>REC-".$row['payment_id']."</td>

<td>".$row['admission_no']."</td>

<td>".$row['first_name']." ".$row['last_name']."</td>

<td>".$row['class_name']."</td>

<td>".$row['amount_paid']."</td>

<td>".$row['payment_method']."</td>

<td>".$row['payment_date']."</td>

</tr>

";
}

echo "</table>";

?>
