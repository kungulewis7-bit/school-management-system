<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

/* GET ADMIN DATA */
$stmt = $pdo->prepare("
    SELECT *
    FROM admins
    WHERE user_id = ?
");
$stmt->execute([$user_id]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("Admin profile not found.");
}

/* UPDATE PROFILE */
if(isset($_POST['update']))
{
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    /* PHOTO UPLOAD */
    if(!empty($_FILES['photo']['name']))
    {
        $photo = time() . "_" . $_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "uploads/" . $photo
        );

        $sql = "
            UPDATE admins
            SET full_name=?,
                email=?,
                phone=?,
                photo=?
            WHERE user_id=?
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $full_name,
            $email,
            $phone,
            $photo,
            $user_id
        ]);
    }
    else
    {
        $sql = "
            UPDATE admins
            SET full_name=?,
                email=?,
                phone=?
            WHERE user_id=?
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $full_name,
            $email,
            $phone,
            $user_id
        ]);
    }

    header("Location: admin_profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Admin Profile</title>

<style>
body{
    font-family:Arial;
    background:#f5f5f5;
}

.container{
    width:500px;
    margin:30px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px #ccc;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
}

button{
    background:#007bff;
    color:white;
    border:none;
    padding:10px 20px;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="container">

<h2>Edit Admin Profile</h2>

<form method="POST" enctype="multipart/form-data">

<label>Full Name</label>
<input type="text"
       name="full_name"
       value="<?php echo htmlspecialchars($admin['full_name']); ?>"
       required>

<label>Email</label>
<input type="email"
       name="email"
       value="<?php echo htmlspecialchars($admin['email']); ?>">

<label>Phone</label>
<input type="text"
       name="phone"
       value="<?php echo htmlspecialchars($admin['phone']); ?>">

<label>Profile Photo</label>
<input type="file" name="photo">

<button type="submit" name="update">
    Update Profile
</button>

</form>

</div>

</body>
</html>