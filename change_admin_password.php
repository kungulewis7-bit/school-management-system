<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";

if(isset($_POST['change_password']))
{
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Get current password from database
    $stmt = $pdo->prepare("
        SELECT password_hash
        FROM users
        WHERE user_id = ?
    ");

    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user)
    {
        $error = "User not found.";
    }
    elseif(!password_verify($current_password, $user['password_hash']))
    {
        $error = "Current password is incorrect.";
    }
    elseif($new_password !== $confirm_password)
    {
        $error = "New passwords do not match.";
    }
    elseif(strlen($new_password) < 6)
    {
        $error = "Password must be at least 6 characters.";
    }
    else
    {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $pdo->prepare("
            UPDATE users
            SET password_hash = ?
            WHERE user_id = ?
        ");

        $update->execute([$new_hash, $user_id]);

        $message = "Password changed successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
        }

        .container{
            width:450px;
            margin:40px auto;
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
        }

        input{
            width:100%;
            padding:10px;
            margin-bottom:12px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:10px;
            background:#007bff;
            color:white;
            border:none;
            cursor:pointer;
        }

        .success{
            color:green;
            margin-bottom:10px;
        }

        .error{
            color:red;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Change Password</h2>

    <?php if($message): ?>
        <div class="success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="change_password">
            Change Password
        </button>

    </form>

</div>

</body>
</html>