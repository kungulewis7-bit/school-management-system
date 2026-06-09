<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================
   NOT LOGGED IN
========================= */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

/* =========================
   ROLE CHECK FUNCTION
========================= */

function requireRole($roles = []) {

    if (!isset($_SESSION['role'])) {

        die("Access denied.");
    }

    if (!in_array($_SESSION['role'], $roles)) {

        die("
            <h2 style='color:red;text-align:center;margin-top:50px;'>
                Access Denied
            </h2>

            <p style='text-align:center;'>
                You do not have permission to access this page.
            </p>
        ");
    }
}
?>