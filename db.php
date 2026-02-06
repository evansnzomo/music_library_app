<?php
$servername = "localhost";
$username = "evans";
$password = "YES";
$dbname = "music_player";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>