
<?php
include 'db.php';

$sql = "
SELECT 
    students.student_id,
    students.first_name,
    students.last_name,
    SUM(results.marks) AS total_marks,
    AVG(results.marks) AS average_marks

FROM results

JOIN students 
ON results.student_id = students.student_id

GROUP BY students.student_id

ORDER BY total_marks DESC
";

$stmt = $pdo->query($sql);

$rankings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Rankings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Class Rankings</h2>

    <table>

        <tr>
            <th>Position</th>
            <th>Student</th>
            <th>Total Marks</th>
            <th>Average</th>
            <th>Grade</th>
        </tr>

        <?php
        $position = 1;

        foreach($rankings as $row){

            $average = round($row['average_marks']);

            // Grade system
            if($average >= 80){
                $grade = "A";
            }
            elseif($average >= 70){
                $grade = "B";
            }
            elseif($average >= 60){
                $grade = "C";
            }
            elseif($average >= 50){
                $grade = "D";
            }
            else{
                $grade = "E";
            }

            echo "
            <tr>
                <td>$position</td>
                <td>
                    {$row['first_name']} 
                    {$row['last_name']}
                </td>
                <td>{$row['total_marks']}</td>
                <td>$average%</td>
                <td>$grade</td>
            </tr>
            ";

            $position++;
        }
        ?>

    </table>

</div>

</body>
</html>
