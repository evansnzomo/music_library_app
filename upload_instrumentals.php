<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $song_name = $_POST['song_name'];
    $album_name = $_POST['album_name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["instrumental_audio"]["name"]);
    $uploadOk = 1;
    $audioFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if file is an actual audio file
    $check = mime_content_type($_FILES["instrumental_audio"]["tmp_name"]);
    if(strpos($check, "audio") === false) {
        echo "File is not an audio file.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["instrumental_audio"]["size"] > 100000000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($audioFileType != "mp3" && $audioFileType != "wav" && $audioFileType != "ogg") {
        echo "Sorry, only MP3, WAV, and OGG files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["instrumental_audio"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO instrumentals (song_name, album_name, instrumental_audio) VALUES ('$song_name', '$album_name', '$target_file')";

            if ($conn->query($sql) === TRUE) {
                echo "The file ". basename( $_FILES["instrumental_audio"]["name"]). " has been uploaded.";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Instrumental</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Upload Instrumental</h2>
        <form action="upload_instrumentals.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="song_name">Song Name</label>
                <input type="text" class="form-control" id="song_name" name="song_name" required>
            </div>
            <div class="form-group">
                <label for="album_name">Album Name</label>
                <input type="text" class="form-control" id="album_name" name="album_name" required>
            </div>
            <div class="form-group">
                <label for="instrumental_audio">Instrumental Audio</label>
                <input type="file" class="form-control-file" id="instrumental_audio" name="instrumental_audio" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Upload Instrumental</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>