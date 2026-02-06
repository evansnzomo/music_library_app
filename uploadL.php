<?php
// Database connection settings
include 'db.php';

// Get the form data
$album = $_POST['album'];
$name = $_POST['name'];
$lyrics = $_POST['lyrics'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO lyric (album, name, lyrics) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $album, $name, $lyrics);

// Execute the statement
if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>