<?php
$password = "my_super_secret_password";

// Generate the secure hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Display the result
echo "Original Password: " . $password . "<br>";
echo "Secure Hash: " . $hashed_password;
?>