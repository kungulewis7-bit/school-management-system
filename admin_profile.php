<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT a.*, u.username
    FROM admins a
    JOIN users u ON a.user_id = u.user_id
    WHERE a.user_id = ?
");

$stmt->execute([$user_id]);
$admin = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Profile</title>

<style>
.profile-card{
    width:500px;
    margin:30px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px #ccc;
}

.profile-card img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
}

.btn{
    display:inline-block;
    padding:10px 15px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin-top:10px;
}
</style>

</head>
<body>

<div class="profile-card">

<?php if(!empty($admin['photo'])): ?>
<img src="uploads/<?php echo $admin['photo']; ?>">
<?php endif; ?>

<h2><?php echo htmlspecialchars($admin['full_name']); ?></h2>

<p><strong>Username:</strong>
<?php echo htmlspecialchars($admin['username']); ?>
</p>

<p><strong>Email:</strong>
<?php echo htmlspecialchars($admin['email']); ?>
</p>

<p><strong>Phone:</strong>
<?php echo htmlspecialchars($admin['phone']); ?>
</p>

<a href="edit_admin_profile.php" class="btn">
Edit Profile
</a>

<a href="change_admin_password.php" class="btn">
Change Password
</a>

</div>

</body>
</html>