<?php
include 'db.php';

/*
=========================================
EXAM ANALYTICS DASHBOARD
=========================================
FEATURES:
1. Total Students
2. Overall Mean Score
3. Mean Grade
4. Highest Score
5. Lowest Score
6. Subject Performance
7. Grade Distribution
8. Top 10 Students
=========================================
*/

/* =========================
TOTAL STUDENTS WITH RESULTS
========================= */
$total_students_query = "
SELECT COUNT(DISTINCT student_id) AS total_students
FROM results
";

$total_students_stmt = $conn->prepare($total_students_query);
$total_students_stmt->execute();

$total_students =
$total_students_stmt->fetch(PDO::FETCH_ASSOC)['total_students'];


/* =========================
OVERALL MEAN SCORE
========================= */
$mean_query = "
SELECT AVG(marks) AS overall_mean
FROM results
";

$mean_stmt = $conn->prepare($mean_query);
$mean_stmt->execute();

$overall_mean =
round(
    $mean_stmt->fetch(PDO::FETCH_ASSOC)['overall_mean'],
    2
);


/* =========================
HIGHEST SCORE
========================= */
$highest_query = "
SELECT MAX(marks) AS highest_score
FROM results
";

$highest_stmt = $conn->prepare($highest_query);
$highest_stmt->execute();

$highest_score =
$highest_stmt->fetch(PDO::FETCH_ASSOC)['highest_score'];


/* =========================
LOWEST SCORE
========================= */
$lowest_query = "
SELECT MIN(marks) AS lowest_score
FROM results
";

$lowest_stmt = $conn->prepare($lowest_query);
$lowest_stmt->execute();

$lowest_score =
$lowest_stmt->fetch(PDO::FETCH_ASSOC)['lowest_score'];


/* =========================
MEAN GRADE
========================= */

if($overall_mean >= 80){
    $mean_grade = "A";
}
elseif($overall_mean >= 70){
    $mean_grade = "B";
}
elseif($overall_mean >= 60){
    $mean_grade = "C";
}
elseif($overall_mean >= 50){
    $mean_grade = "D";
}
else{
    $mean_grade = "E";
}


/* =========================
SUBJECT PERFORMANCE
========================= */
$subject_query = "
SELECT
subjects.subject_name,
ROUND(AVG(results.marks),2) AS average_marks

FROM results

JOIN subjects
ON results.subject_id = subjects.subject_id

GROUP BY results.subject_id

ORDER BY average_marks DESC
";

$subject_stmt = $conn->prepare($subject_query);
$subject_stmt->execute();

$subjects = $subject_stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================
GRADE DISTRIBUTION
========================= */

$grade_distribution = [
    "A" => 0,
    "B" => 0,
    "C" => 0,
    "D" => 0,
    "E" => 0
];

$grades_query = "
SELECT marks
FROM results
";

$grades_stmt = $conn->prepare($grades_query);
$grades_stmt->execute();

$all_marks = $grades_stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($all_marks as $row){

    $marks = $row['marks'];

    if($marks >= 80){
        $grade_distribution['A']++;
    }
    elseif($marks >= 70){
        $grade_distribution['B']++;
    }
    elseif($marks >= 60){
        $grade_distribution['C']++;
    }
    elseif($marks >= 50){
        $grade_distribution['D']++;
    }
    else{
        $grade_distribution['E']++;
    }
}


/* =========================
TOP 10 STUDENTS
========================= */

$top_students_query = "
SELECT
students.first_name,
students.last_name,
ROUND(AVG(results.marks),2) AS average_marks

FROM results

JOIN students
ON results.student_id = students.student_id

GROUP BY results.student_id

ORDER BY average_marks DESC

LIMIT 10
";

$top_students_stmt = $conn->prepare($top_students_query);
$top_students_stmt->execute();

$top_students =
$top_students_stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Analytics</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f4f6f9;
            padding:20px;
        }

        .container{
            max-width:1200px;
            margin:auto;
        }

        h1{
            margin-bottom:20px;
            color:#1e293b;
        }

        /* =======================
        CARDS
        ======================= */

        .cards{
            display:grid;

            grid-template-columns:
            repeat(auto-fit, minmax(220px,1fr));

            gap:20px;

            margin-bottom:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        .card h3{
            margin-bottom:10px;
            color:#555;
        }

        .card p{
            font-size:30px;
            font-weight:bold;
        }

        .blue{
            border-left:5px solid #2563eb;
        }

        .green{
            border-left:5px solid #16a34a;
        }

        .orange{
            border-left:5px solid #ea580c;
        }

        .purple{
            border-left:5px solid #7c3aed;
        }

        .red{
            border-left:5px solid #dc2626;
        }

        /* =======================
        TABLES
        ======================= */

        .table-box{
            background:white;
            padding:20px;
            border-radius:10px;
            margin-bottom:30px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        th{
            background:#1e293b;
            color:white;
            padding:12px;
            text-align:left;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f9fafb;
        }

        /* =======================
        GRADE BOXES
        ======================= */

        .grades{
            display:grid;

            grid-template-columns:
            repeat(auto-fit, minmax(150px,1fr));

            gap:15px;
        }

        .grade-card{
            background:white;
            padding:20px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        .grade-card h2{
            margin-bottom:10px;
        }

        .grade-card p{
            font-size:28px;
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>📊 Exam Analytics Dashboard</h1>

    <!-- ======================
    SUMMARY CARDS
    ======================= -->

    <div class="cards">

        <div class="card blue">
            <h3>Total Students</h3>
            <p><?= $total_students ?></p>
        </div>

        <div class="card green">
            <h3>Overall Mean</h3>
            <p><?= $overall_mean ?></p>
        </div>

        <div class="card orange">
            <h3>Mean Grade</h3>
            <p><?= $mean_grade ?></p>
        </div>

        <div class="card purple">
            <h3>Highest Score</h3>
            <p><?= $highest_score ?></p>
        </div>

        <div class="card red">
            <h3>Lowest Score</h3>
            <p><?= $lowest_score ?></p>
        </div>

    </div>

    <!-- ======================
    SUBJECT PERFORMANCE
    ======================= -->

    <div class="table-box">

        <h2>📚 Subject Performance</h2>

        <table>

            <tr>
                <th>Subject</th>
                <th>Average Marks</th>
            </tr>

            <?php foreach($subjects as $subject): ?>

            <tr>
                <td><?= $subject['subject_name'] ?></td>
                <td><?= $subject['average_marks'] ?></td>
            </tr>

            <?php endforeach; ?>

        </table>

    </div>

    <!-- ======================
    GRADE DISTRIBUTION
    ======================= -->

    <div class="table-box">

        <h2>🏆 Grade Distribution</h2>

        <div class="grades">

            <?php foreach($grade_distribution as $grade => $count): ?>

            <div class="grade-card">
                <h2><?= $grade ?></h2>
                <p><?= $count ?></p>
            </div>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- ======================
    TOP STUDENTS
    ======================= -->

    <div class="table-box">

        <h2>🥇 Top 10 Students</h2>

        <table>

            <tr>
                <th>Position</th>
                <th>Student Name</th>
                <th>Average Marks</th>
            </tr>

            <?php
            $position = 1;

            foreach($top_students as $student):
            ?>

            <tr>

                <td><?= $position++ ?></td>

                <td>
                    <?= $student['first_name'] ?>
                    <?= $student['last_name'] ?>
                </td>

                <td><?= $student['average_marks'] ?></td>

            </tr>

            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>