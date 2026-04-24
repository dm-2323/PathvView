<?php
/**
 * Database Connection configuration
 */

$host = '127.0.0.1';
$db   = 'career_counseling';
$user = 'root';
$pass = 'root'; // Default MAMP password
$port = '3306'; // MAMP default is usually 8889 for MySQL, but 3306 is standard. 
                // Using 127.0.0.1 and port 8889 if standard fails.

try {
     $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
     $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If standard fails, try MAMP specific port 8889
    try {
        $port = '8889';
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e2) {
        die("Connection failed: " . $e2->getMessage());
    }
}
?>
