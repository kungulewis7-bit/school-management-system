<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM parents
    WHERE user_id = ?
");

$stmt->execute([$user_id]);
$parent = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parent Profile</title>

    <style>
        body{
            font-family: Arial;
            background:#f5f5f5;
            padding:20px;
        }

        .card{
            background:white;
            max-width:700px;
            margin:auto;
            padding:20px;
            border-radius:10px;
        }

        img{
            width:150px;
            height:150px;
            border-radius:50%;
            object-fit:cover;
        }
    </style>
</head>
<body>

<div class="card">

<h2>Parent Profile</h2>

<?php if(!empty($parent['photo'])): ?>
<img src="uploads/<?php echo $parent['photo']; ?>">
<?php endif; ?>

<p><strong>Name:</strong> <?php echo $parent['full_name']; ?></p>

<p><strong>Email:</strong> <?php echo $parent['email']; ?></p>

<p><strong>Phone:</strong> <?php echo $parent['phone']; ?></p>

<p><strong>Address:</strong> <?php echo $parent['address']; ?></p>

<a href="edit_parent_profile.php">
    Edit Profile
</a>

</div>

</body>
</html>