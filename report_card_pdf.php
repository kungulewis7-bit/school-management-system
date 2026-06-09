
<?php

require 'vendor/autoload.php';

use Dompdf\Dompdf;

include 'config.php';

$student_id = $_GET['student_id'];

/* =========================
   GET STUDENT DETAILS
========================= */

$stmt = $pdo->prepare("
SELECT students.*, classes.class_name
FROM students
LEFT JOIN classes
ON students.class_id = classes.class_id
WHERE students.student_id = ?
");

$stmt->execute([$student_id]);

$student = $stmt->fetch();

/* =========================
   GET RESULTS
========================= */

$result_query = $pdo->prepare("
SELECT
subjects.subject_name,
results.marks
FROM results
LEFT JOIN subjects
ON results.subject_id = subjects.subject_id
WHERE results.student_id = ?
");

$result_query->execute([$student_id]);

$results = $result_query->fetchAll();

/* =========================
   CALCULATE TOTAL
========================= */

$total = 0;

$count = count($results);

foreach($results as $row){

    $total += $row['marks'];
}

$average = $count > 0
? round($total / $count)
: 0;

/* =========================
   GRADE
========================= */

if($average >= 80){

    $grade = "A";

}elseif($average >= 70){

    $grade = "B";

}elseif($average >= 60){

    $grade = "C";

}elseif($average >= 50){

    $grade = "D";

}else{

    $grade = "E";
}

/* =========================
   HTML
========================= */

$html = '

<style>

body{
    font-family:Arial;
}

.header{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:left;
}

th{
    background:#1e293b;
    color:white;
}

.summary{
    margin-top:20px;
}

</style>

<div class=\"header\">

<h1>EduManage School</h1>

<h2>Student Report Card</h2>

</div>

<p><strong>Name:</strong>
'.$student['first_name'].' '.$student['last_name'].'</p>

<p><strong>Admission No:</strong>
'.$student['admission_no'].'</p>

<p><strong>Class:</strong>
'.$student['class_name'].'</p>

<table>

<tr>
<th>Subject</th>
<th>Marks</th>
</tr>

';

foreach($results as $row){

$html .= '

<tr>

<td>'.$row['subject_name'].'</td>

<td>'.$row['marks'].'</td>

</tr>

';
}

$html .= '

</table>

<div class=\"summary\">

<h3>Total: '.$total.'</h3>

<h3>Average: '.$average.'%</h3>

<h3>Grade: '.$grade.'</h3>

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
    "report_card.pdf",
    ["Attachment" => false]
);

?>
