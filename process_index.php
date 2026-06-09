<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // GET FORM DATA
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // CHECK EMPTY FIELDS
    if(empty($username) || empty($password)){

        die("Please fill all fields.");
    }

    try{

        // FIND USER
        $stmt = $pdo->prepare("
            SELECT * FROM users
            WHERE username = :username
            LIMIT 1
        ");

        $stmt->execute([
            'username' => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // USER NOT FOUND
        if(!$user){

            die("User not found.");
        }

        // VERIFY PASSWORD
        if(!password_verify($password, $user['password_hash'])){

            die("Wrong password.");
        }

        // SAVE SESSION
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // REDIRECT BASED ON ROLE
        if($user['role'] == 'admin'){

            header("Location: admin_dashboard.php");
            exit();
        }

        elseif($user['role'] == 'teacher'){

            header("Location: teacher_dashboard.php");
            exit();
        }

        elseif($user['role'] == 'student'){

            header("Location: student_dashboard.php");
            exit();
        }

        else{

            die("Invalid role.");
        }

    } catch(PDOException $e){

        die("Database Error: " . $e->getMessage());
    }

} else {

    header("Location: index.php");
    exit();
}

?>