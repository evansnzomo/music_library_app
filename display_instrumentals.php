<?php
include('db.php');

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    if ($delete_id > 0) {
        $stmt = $conn->prepare("DELETE FROM instrumentals WHERE id = ?");
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            $success_message = "Record deleted successfully!";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Handle edit request
if (isset($_POST['edit_id'])) {
    $edit_id = intval($_POST['edit_id']);
    $song_name = $_POST['song_name'];
    $album_name = $_POST['album_name'];
    $instrumental_audio = $_FILES['instrumental_audio']['name'];
    
    if ($instrumental_audio) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($instrumental_audio);
        $upload_ok = 1;
        $audioFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if file is an audio file
        $check = getimagesize($_FILES['instrumental_audio']['tmp_name']);
        if ($check === false) {
            $error_message = "File is not an audio.";
            $upload_ok = 0;
        }

        // Check file size
        if ($_FILES['instrumental_audio']['size'] > 5000000) {
            $error_message = "Sorry, your file is too large.";
            $upload_ok = 0;
        }

        // Allow certain file formats
        if ($audioFileType != "mp3" && $audioFileType != "wav" && $audioFileType != "ogg") {
            $error_message = "Sorry, only MP3, WAV & OGG files are allowed.";
            $upload_ok = 0;
        }

        // Check if $upload_ok is set to 0 by an error
        if ($upload_ok == 0) {
            $error_message = "Sorry, your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES['instrumental_audio']['tmp_name'], $target_file)) {
                // File upload successful
                $stmt = $conn->prepare("UPDATE instrumentals SET song_name = ?, album_name = ?, instrumental_audio = ? WHERE id = ?");
                $stmt->bind_param("sssi", $song_name, $album_name, $instrumental_audio, $edit_id);

                if ($stmt->execute()) {
                    $success_message = "Record updated successfully!";
                } else {
                    $error_message = "Error: " . $stmt->error;
                }

                $stmt->close();
            } else {
                $error_message = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        // If no file is uploaded, update without changing the file
        $stmt = $conn->prepare("UPDATE instrumentals SET song_name = ?, album_name = ? WHERE id = ?");
        $stmt->bind_param("ssi", $song_name, $album_name, $edit_id);

        if ($stmt->execute()) {
            $success_message = "Record updated successfully!";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Fetch records
$result = $conn->query("SELECT id, song_name, album_name, instrumental_audio FROM instrumentals");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Instrumentals Records</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">

    <div class="container">
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['song_name']); ?></h5>
                            <p class="card-text">
                                <strong>Album Name:</strong> <?php echo htmlspecialchars($row['album_name']); ?><br>
                                <strong>Audio File:</strong> 
                                <audio controls>
                                    <source src="uploads/<?php echo htmlspecialchars($row['instrumental_audio']); ?>" type="audio/<?php echo pathinfo($row['instrumental_audio'], PATHINFO_EXTENSION); ?>">
                                    Your browser does not support the audio element.
                                </audio>
                            </p>
                            <form action="display_instrumentals.php" method="GET" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?php echo htmlspecialchars($row['id']); ?>">Edit</button>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo htmlspecialchars($row['id']); ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel">Edit Record</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="display_instrumentals.php" method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                                <div class="form-group">
                                                    <label for="song_name">Song Name</label>
                                                    <input type="text" class="form-control" id="song_name" name="song_name" value="<?php echo htmlspecialchars($row['song_name']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="album_name">Album Name</label>
                                                    <input type="text" class="form-control" id="album_name" name="album_name" value="<?php echo htmlspecialchars($row['album_name']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="instrumental_audio">Instrumental Audio</label>
                                                    <input type="file" class="form-control-file" id="instrumental_audio" name="instrumental_audio">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
