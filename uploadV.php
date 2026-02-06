<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['album_name']) && isset($_FILES['videos'])) {
    $album_name = $_POST['album_name'];

    // Insert album into database
    $stmt = $conn->prepare("INSERT INTO albums (name) VALUES (?)");
    if ($stmt) {
        $stmt->bind_param("s", $album_name);
        $stmt->execute();
        $album_id = $stmt->insert_id;
        $stmt->close();
    } else {
        die("Error preparing statement for albums: " . $conn->error);
    }

    // Directory for uploads
    $targetDir = "uploads/";

    // Loop through each file
    foreach ($_FILES['videos']['name'] as $key => $val) {
        $targetFilePath = $targetDir . basename($_FILES['videos']['name'][$key]);
        $videoName = $_FILES['videos']['name'][$key];

        // Move file to the upload directory
        if (move_uploaded_file($_FILES['videos']['tmp_name'][$key], $targetFilePath)) {
            // Insert video details into the database
            $stmt = $conn->prepare("INSERT INTO videos (album_id, video_name, video_path) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("iss", $album_id, $videoName, $targetFilePath);
                $stmt->execute();
                $stmt->close();
            } else {
                echo "Error preparing statement for videos: " . $conn->error . "<br>";
            }
        } else {
            echo "Error moving file: " . $_FILES['videos']['name'][$key] . "<br>";
        }
    }
} else {
    echo "Invalid request method or missing album_name/videos data.";
}

$conn->close();
?>