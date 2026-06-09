<?php

session_start();

include 'db.php';
include 'role_auth.php';

requireRole(['teacher']);

$user_id = $_SESSION['user_id'];

$message = "";

/*
=========================
GET TEACHER PROFILE
=========================
*/

$stmt = $pdo->prepare("
    SELECT
        t.*,
        u.username,
        u.email
    FROM teachers t
    INNER JOIN users u
        ON t.user_id = u.user_id
    WHERE t.user_id = ?
");

$stmt->execute([$user_id]);

$teacher = $stmt->fetch();

if (!$teacher)
{
    die("Teacher profile not found.");
}

/*
=========================
UPDATE PROFILE
=========================
*/

if (isset($_POST['update_profile']))
{
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $staff_number = trim($_POST['staff_number']);
    $subject_specialization = trim($_POST['subject_specialization']);

    $stmt = $pdo->prepare("
        UPDATE teachers
        SET
            first_name = ?,
            last_name = ?,
            staff_number = ?,
            subject_specialization = ?
        WHERE user_id = ?
    ");

    $stmt->execute([
        $first_name,
        $last_name,
        $staff_number,
        $subject_specialization,
        $user_id
    ]);

    $message = "Profile updated successfully.";

    $stmt->execute([
        $first_name,
        $last_name,
        $staff_number,
        $subject_specialization,
        $user_id
    ]);

    header("Location: teacher_profile.php");
    exit;
}

/*
=========================
CHANGE PASSWORD
=========================
*/

if (isset($_POST['change_password']))
{
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $stmt = $pdo->prepare("
        SELECT password_hash
        FROM users
        WHERE user_id = ?
    ");

    $stmt->execute([$user_id]);

    $user = $stmt->fetch();

    if (!password_verify($current_password, $user['password_hash']))
    {
        $message = "Current password is incorrect.";
    }
    elseif (strlen($new_password) < 8)
    {
        $message = "Password must be at least 8 characters.";
    }
    elseif ($new_password !== $confirm_password)
    {
        $message = "New passwords do not match.";
    }
    else
    {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            UPDATE users
            SET password_hash = ?
            WHERE user_id = ?
        ");

        $stmt->execute([
            $new_hash,
            $user_id
        ]);

        $message = "Password changed successfully.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Teacher Profile</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:800px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2,h3{
    color:#333;
}

label{
    display:block;
    margin-top:10px;
    margin-bottom:5px;
}

input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    margin-top:15px;
    padding:10px 20px;
    border:none;
    background:#007bff;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

.success{
    color:green;
    margin-bottom:15px;
}

.profile-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #ddd;
    margin-bottom:15px;
}

.section{
    margin-top:30px;
}

</style>

</head>
<body>

<div class="container">

<h2>My Profile</h2>

<?php if(!empty($message)): ?>
<p class="success"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if(!empty($teacher['PHOTO'])): ?>
<img src="uploads/<?= htmlspecialchars($teacher['PHOTO']) ?>" class="profile-photo">
<?php endif; ?>

<form method="POST">

<label>Username</label>
<input
type="text"
value="<?= htmlspecialchars($teacher['username']) ?>"
readonly
>

<label>Email</label>
<input
type="email"
value="<?= htmlspecialchars($teacher['email']) ?>"
readonly
>

<label>First Name</label>
<input
type="text"
name="first_name"
value="<?= htmlspecialchars($teacher['first_name']) ?>"
required
>

<label>Last Name</label>
<input
type="text"
name="last_name"
value="<?= htmlspecialchars($teacher['last_name']) ?>"
required
>

<label>Staff Number</label>
<input
type="text"
name="staff_number"
value="<?= htmlspecialchars($teacher['staff_number']) ?>"
required
>

<label>Subject Specialization</label>
<input
type="text"
name="subject_specialization"
value="<?= htmlspecialchars($teacher['subject_specialization']) ?>"
>

<button type="submit" name="update_profile">
Update Profile
</button>

</form>

<div class="section">

<h3>Change Password</h3>

<form method="POST">

<label>Current Password</label>
<input
type="password"
name="current_password"
required
>

<label>New Password</label>
<input
type="password"
name="new_password"
required
>

<label>Confirm New Password</label>
<input
type="password"
name="confirm_password"
required
>

<button type="submit" name="change_password">
Change Password
</button>

</form>

</div>

</div>

</body>
</html>