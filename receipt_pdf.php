
<?php

require_once 'dompdf/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include 'config.php';

$payment_id = $_GET['payment_id'];

/* =========================
   GET PAYMENT DETAILS
========================= */

$query = $pdo->prepare("
SELECT
fee_payments.*,
students.first_name,
students.last_name,
students.admission_no,
classes.class_name

FROM fee_payments

LEFT JOIN students
ON fee_payments.student_id = students.student_id

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE fee_payments.payment_id = ?
");

$query->execute([$payment_id]);

$payment = $query->fetch();

/* =========================
   HTML RECEIPT
========================= */

$html = '

<style>

body{
    font-family:Arial;
    padding:20px;
}

.receipt{
    border:2px solid #1e293b;
    padding:25px;
    border-radius:10px;
}

.header{
    text-align:center;
    margin-bottom:20px;
}

.school-name{
    font-size:28px;
    font-weight:bold;
    color:#1e293b;
}

.title{
    font-size:20px;
    margin-top:5px;
}

.info{
    margin:12px 0;
    font-size:16px;
}

.label{
    font-weight:bold;
}

.amount{
    color:green;
    font-size:24px;
    font-weight:bold;
    margin-top:20px;
}

.footer{
    margin-top:40px;
    text-align:center;
    font-size:14px;
    color:#666;
}

</style>

<div class="receipt">

<div class="header">

<div class="school-name">
EduManage School
</div>

<div class="title">
OFFICIAL FEE RECEIPT
</div>

</div>

<div class="info">
<span class="label">Receipt No:</span>
REC-'.$payment['payment_id'].'
</div>

<div class="info">
<span class="label">Student Name:</span>
'.$payment['first_name'].' '.$payment['last_name'].'
</div>

<div class="info">
<span class="label">Admission No:</span>
'.$payment['admission_no'].'
</div>

<div class="info">
<span class="label">Class:</span>
'.$payment['class_name'].'
</div>

<div class="info">
<span class="label">Payment Date:</span>
'.$payment['payment_date'].'
</div>

<div class="info">
<span class="label">Payment Method:</span>
'.$payment['payment_method'].'
</div>

<div class="amount">
KES '.number_format($payment['amount_paid']).'
</div>

<div class="footer">
Thank you for your payment.
</div>

</div>

';

/* =========================
   GENERATE PDF
========================= */

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

$dompdf->stream(
    "receipt.pdf",
    ["Attachment" => true]
);

?>
