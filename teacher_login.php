<?php

session_start();
include 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password))
    {
        $error = "All fields are required.";
    }
    else
    {
        try
        {
            $stmt = $pdo->prepare("
                SELECT *
                FROM users
                WHERE username = ?
                AND role = 'teacher'
                LIMIT 1
            ");

            $stmt->execute([$username]);

            $teacher = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($teacher)
            {
                if (password_verify($password, $teacher['password_hash']))
                {
                    
                    $_SESSION['user_id'] = $teacher['user_id'];
                    $_SESSION['username'] = $teacher['username'];
                    $_SESSION['role'] = $teacher['role'];

                    header("Location: teacher_dashboard.php");
                    exit();
                }
                else
                {
                    $error = "Incorrect password.";
                }
            }
            else
            {
                $error = "Teacher account not found.";
            }
        }
        catch (PDOException $e)
        {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Teacher Login</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="login-box">

    <h2>Teacher Login</h2>

    <?php if(!empty($error)): ?>

        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Enter Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>