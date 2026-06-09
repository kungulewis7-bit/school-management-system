<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

   $stmt = $pdo->prepare("
    SELECT s.*,
     u.username,
     u.password_hash,
     u.role
    FROM students s
    INNER JOIN users u
        ON s.user_id = u.user_id
    WHERE u.username = ?
    AND u.role = 'student'
");

    $stmt->execute([$username]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($student && password_verify($password, $student['password_hash']))
    {
        $_SESSION['user_id'] = $student['user_id'];
        $_SESSION['username'] = $student['username'];
        $_SESSION['role'] =  $student['role'];
        
        header("Location: student_dashboard.php");
        exit;
    }
    else
    {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <h2>Student Login</h2>

    <?php if($error): ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <input type="text"
                   name="username"
                   required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password"
                   name="password"
                   required>
        </div>

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>