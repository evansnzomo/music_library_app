<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $album = $_POST['album'];
    $name = $_POST['name'];
    $audio = $_FILES['audio'];

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($audio["name"]);
    $audioFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is a actual audio file
   

    // Allow certain file formats
    $allowedFormats = array("mp3", "wav", "ogg");
    if (!in_array($audioFileType, $allowedFormats)) {
        echo "Sorry, only MP3, WAV & OGG files are allowed.";
        exit;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.";
        exit;
    }

    // Move the uploaded file to the target directory
    if (move_uploaded_file($audio["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO audio (album, name, audio) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $album, $name, $target_file);

        if ($stmt->execute()) {
            echo "The file " . htmlspecialchars(basename($audio["name"])) . " has been uploaded.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
        $stmt->close();
    } else {
        echo "Sorry, there was an error moving your file.";
    }
}

$conn->close();
?>