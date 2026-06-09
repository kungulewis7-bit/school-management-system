<?php
session_start();

include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent')
{
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET PARENT RECORD
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM parents
    WHERE user_id = ?
");

$stmt->execute([$user_id]);

$parent = $stmt->fetch();

if (!$parent)
{
    die("Parent profile not found.");
}

$parent_id = $parent['id'];

/*
|--------------------------------------------------------------------------
| GET CHILDREN
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT s.*, c.class_name
    FROM students s
    LEFT JOIN classes c
        ON s.class_id = c.class_id
    WHERE s.parent_id = ?
    ORDER BY s.first_name ASC
");

$stmt->execute([$parent_id]);

$children = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Children</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f6f9;
            margin:0;
            padding:20px;
        }

        .container{
            width:95%;
            margin:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th, td{
            padding:12px;
            border:1px solid #ddd;
            text-align:left;
        }

        th{
            background:#007bff;
            color:white;
        }

        h2{
            margin-bottom:20px;
        }

        .back{
            display:inline-block;
            margin-bottom:15px;
            text-decoration:none;
        }

        img{
            width:60px;
            height:60px;
            border-radius:50%;
            object-fit:cover;
        }
    </style>
</head>
<body>

<div class="container">

<a href="parent_dashboard.php" class="back">
    ← Back to Dashboard
</a>

<h2>My Children</h2>

<table>

<tr>
    <th>Photo</th>
    <th>Admission No</th>
    <th>Name</th>
    <th>Gender</th>
    <th>Class</th>
</tr>

<?php foreach($children as $child): ?>

<tr>

<td>
<?php if(!empty($child['photo'])): ?>
<img src="uploads/<?php echo htmlspecialchars($child['photo']); ?>">
<?php endif; ?>
</td>

<td>
<?php echo htmlspecialchars($child['admission_no']); ?>
</td>

<td>
<?php echo htmlspecialchars($child['first_name'] . ' ' . $child['last_name']); ?>
</td>

<td>
<?php echo htmlspecialchars($child['gender']); ?>
</td>

<td>
<?php echo htmlspecialchars($child['class_name'] ?? 'N/A'); ?>
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>