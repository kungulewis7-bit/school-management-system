<?php
session_start();
session_destroy(); // Clears all session data
header("Location: index.php"); // Send back to index page
exit();
?>