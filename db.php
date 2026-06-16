<?php
// Check if running on Render by looking for an environment variable
if (getenv('DATABASE_URL')) {
    // Online Render Configuration
    // If you are using a MySQL service on Aiven/Railway, parse its URL components here
    $host = getenv('DB_HOST');
    $user = getenv('DB_USER');
    $pass = getenv('DB_PASSWORD');
    $dbname = getenv('DB_NAME');
    $port = getenv('DB_PORT') ? getenv('DB_PORT') : '3306'; // Default MySQL port
} else {
    // Your local XAMPP Configuration
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'school_system'; // or whatever your local DB is named
    $port = '3306';
}

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Core Error: Unable to establish a secure database connection. Please try again later.");
}


// Database configuration parameters
$host     = 'localhost';
$dbname   = 'school_db';
$username = 'root';      // Default XAMPP MySQL user
$password = '';          // Default XAMPP MySQL password is blank

try {
    /*
      Set up the Data Source Name (DSN) string.
      We explicitly set the charset to utf8mb4 for complete unicode support.
    */
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    /*
      Configure strict security and error handling configurations inside an options array:
      1. ATTR_ERRMODE => Throws PDOExceptions on errors so we can catch them cleanly.
      2. ATTR_DEFAULT_FETCH_MODE => Fetches data as associative arrays (keys match column names).
      3. ATTR_EMULATE_PREPARES => Disables emulation so MySQL runs true native prepared statements.
    */
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // Instantiate the PDO instance (Create the connection)
    $pdo = new PDO($dsn, $username, $password, $options);

    /* 
      The connection was successful! 
      For security, we don't output anything here so hackers can't see our database status.
    */

} catch (PDOException $e) {
    /*
      CRITICAL SECURITY PRACTICE: 
      Never echo $e->getMessage() directly on a live site. It can expose your folder structure,
      database names, or credentials. Instead, log the error silently and show a friendly message.
    */
    error_log($e->getMessage()); 
    die("Core Error: Unable to establish a secure database connection. Please try again later.");
}
?>