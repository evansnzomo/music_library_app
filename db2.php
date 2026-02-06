<?php
$dsn = 'mysql:host=localhost;dbname=music_player;charset=utf8';
$username = 'evans';
$password = 'YES';

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Output a message to indicate connection success (for debugging)
    // echo "Database connection established successfully!";
} catch (PDOException $e) {
    // Handle connection errors
    echo 'Connection failed: ' . $e->getMessage();
    exit; // Ensure script execution stops on connection error
}
?>
