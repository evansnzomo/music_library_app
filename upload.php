<?php
include('db.php');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $album = mysqli_real_escape_string($conn, $_POST['album']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $video = $_FILES['video'];

    // Check if video file is valid
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($video["name"]);
    $videoFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_extensions = array("mp4", "avi", "mov", "wmv");

    if (!in_array($videoFileType, $allowed_extensions)) {
        $error = "Only MP4, AVI, MOV, and WMV files are allowed.";
    } elseif ($video["size"] > 50000000) { // 50MB limit
        $error = "Sorry, your file is too large. Max file size is 50MB.";
    } elseif (move_uploaded_file($video["tmp_name"], $target_file)) {
        // Insert video details into database
        $insertVideo = "INSERT INTO audio1 (album, name, video) VALUES ('$album', '$name', '$target_file')";

        if ($conn->query($insertVideo) === TRUE) {
            $success = "Video uploaded successfully.";
        } else {
            $error = "Error: " . $insertVideo . "<br>" . $conn->error;
        }
    } else {
        $error = "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Video</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px #0000001a;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <h3 class="card-title text-center">Upload Video</h3>
                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success" role="alert">
                            <?= $success ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="album">Song Album</label>
                            <input type="text" class="form-control" id="album" name="album" required>
                        </div>
                        <div class="form-group">
                            <label for="song_name">Song Name</label>
                            <input type="text" class="form-control" id="song_name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="video">Video File</label>
                            <input type="file" class="form-control" id="video" name="video" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>