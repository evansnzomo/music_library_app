<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $song_name = $_POST['song_name'];
    $album = $_POST['album'];
    $target_dir = "uploads/";

    $soprano = $target_dir . basename($_FILES["soprano"]["name"]);
    $alto = $target_dir . basename($_FILES["alto"]["name"]);
    $tenor = $target_dir . basename($_FILES["tenor"]["name"]);
    $bass = $target_dir . basename($_FILES["bass"]["name"]);
    $solo1 = $target_dir . basename($_FILES["solo1"]["name"]);
    $solo2 = $target_dir . basename($_FILES["solo2"]["name"]);

    $uploadOk = 1;

    // Check file size (max 100MB)
    if ($_FILES["soprano"]["size"] > 100000000 || $_FILES["alto"]["size"] > 100000000 || $_FILES["tenor"]["size"] > 100000000 || $_FILES["bass"]["size"] > 100000000 || $_FILES["solo1"]["size"] > 100000000 || $_FILES["solo2"]["size"] > 100000000 ) {
        echo "Sorry, your files are too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    $audioFileType = strtolower(pathinfo($soprano, PATHINFO_EXTENSION));
    if($audioFileType != "mp3" && $audioFileType != "wav" && $audioFileType != "ogg") {
        echo "Sorry, only MP3, WAV, & OGG files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["soprano"]["tmp_name"], $soprano) &&
            move_uploaded_file($_FILES["alto"]["tmp_name"], $alto) &&
            move_uploaded_file($_FILES["solo1"]["tmp_name"], $solo1) &&
            move_uploaded_file($_FILES["solo2"]["tmp_name"], $solo2) &&
            move_uploaded_file($_FILES["tenor"]["tmp_name"], $tenor) &&
            move_uploaded_file($_FILES["bass"]["tmp_name"], $bass)) {
            
            $sql = "INSERT INTO harmony (song_name, album, soprano, alto, tenor, bass, solo1, solo2)
                    VALUES ('$song_name', '$album', '$soprano', '$alto', '$tenor', '$bass', '$solo1', '$solo2')";

            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Sorry, there was an error uploading your files.";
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
    <title>Upload Harmony</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Upload Harmony</h2>
        <form action="upload_harmony.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="song_name">Song Name</label>
                <input type="text" class="form-control" id="song_name" name="song_name" required>
            </div>
            <div class="form-group">
                <label for="album">Album</label>
                <input type="text" class="form-control" id="album" name="album" required>
            </div>
            <div class="form-group">
                <label for="soprano">Soprano</label>
                <input type="file" class="form-control-file" id="soprano" name="soprano" accept=".mp3,.wav,.ogg" required>
            </div>
            <div class="form-group">
                <label for="alto">Alto</label>
                <input type="file" class="form-control-file" id="alto" name="alto" accept=".mp3,.wav,.ogg" required>
            </div>
            <div class="form-group">
                <label for="tenor">Tenor</label>
                <input type="file" class="form-control-file" id="tenor" name="tenor" accept=".mp3,.wav,.ogg" required>
            </div>
            <div class="form-group">
                <label for="bass">Bass</label>
                <input type="file" class="form-control-file" id="bass" name="bass" accept=".mp3,.wav,.ogg" required>
            </div>
            <div class="form-group">
                <label for="solo1">solo 1</label>
                <input type="file" class="form-control-file" id="solo1" name="solo1" accept=".mp3,.wav,.ogg" required>
            </div>
            <div class="form-group">
                <label for="solo2">solo 2</label>
                <input type="file" class="form-control-file" id="solo2" name="solo2" accept=".mp3,.wav,.ogg" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Upload Harmony</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>