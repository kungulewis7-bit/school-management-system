<?php
include 'auth.php';
include 'db.php';

/* TOTAL INCOME */
$stmt = $pdo->query("
    SELECT SUM(amount_paid) 
    FROM student_fees
");
$total_income = $stmt->fetchColumn();
$total_income = $total_income ? $total_income : 0;
/* TOTAL EXPECTED FEES */
$stmt = $pdo->query("
    SELECT SUM(amount) 
    FROM fee_structure
");
$total_expected = $stmt->fetchColumn();
$total_expected = $total_expected ? $total_expected : 0;
$total_outstanding = $total_expected - $total_income;
if ($total_outstanding < 0) {
    $total_outstanding = 0;
}
/* PAID STUDENTS */
$paid_students = $pdo->query("
    SELECT COUNT(*) FROM students s
    WHERE (
        SELECT SUM(sf.amount_paid)
        FROM student_fees sf
        WHERE sf.student_id = s.student_id
    ) >= (
        SELECT COALESCE(amount,0)
        FROM fee_structure fs
        WHERE fs.class_id = s.class_id
    )
")->fetchColumn();

/* UNPAID / PARTIAL STUDENTS */
$unpaid_students = $pdo->query("
    SELECT COUNT(*) FROM students s
    WHERE (
        SELECT COALESCE(SUM(sf.amount_paid),0)
        FROM student_fees sf
        WHERE sf.student_id = s.student_id
    ) < (
        SELECT COALESCE(amount,0)
        FROM fee_structure fs
        WHERE fs.class_id = s.class_id
    )
")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<title>Finance Dashboard</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<h2>Finance Dashboard</h2>

<div class="grid">

    <div class="card blue">
        <h3>Total Income</h3>
        <p><?php echo $total_income; ?></p>
    </div>

    <div class="card red">
        <h3>Total Expected</h3>
        <p><?php echo $total_expected; ?></p>
    </div>

    <div class="card orange">
        <h3>Outstanding</h3>
        <p><?php echo $total_outstanding; ?></p>
    </div>

    <div class="card green">
        <h3>Paid Students</h3>
        <p><?php echo $paid_students; ?></p>
    </div>

    <div class="card purple">
        <h3>Unpaid / Partial</h3>
        <p><?php echo $unpaid_students; ?></p>
    </div>

</div>

</div>
<button class="theme-toggle" onclick="toggleTheme()">
    🌙 Dark Mode
</button>

<script>

function toggleTheme(){

    document.body.classList.toggle("dark-mode");

    const button =
    document.querySelector(".theme-toggle");

    if(
        document.body.classList.contains("dark-mode")
    ){

        button.innerHTML = "☀️ Light Mode";

    }else{

        button.innerHTML = "🌙 Dark Mode";
    }
}

</script>

</body>
</html>